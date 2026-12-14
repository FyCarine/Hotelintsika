<?php

declare(strict_types=1);

namespace App\Controller;

use App\Middleware\AuthMiddleware;
use App\Model\Auth\User;
use App\Service\AuthService;
use flight\Engine;
use App\Service\AuditLogService;

class AuthController
{
    /** @var Engine<object> */
    private $app;
    private AuthService $authService;
    private User $userModel;

    private AuditLogService $auditLogService;

    public function __construct(Engine $app, AuthService $authService, User $userModel,  AuditLogService $auditLogService)
    {
        $this->app = $app;
        $this->authService = $authService;
        $this->userModel = $userModel;
        $this->auditLogService = $auditLogService;
    }

    public function showLogin(): void
    {
        $this->app->render('auth/login', [
            'title'         => 'Connexion',
            'errors'        => [],
            'email'         => '',
            'flash_error'   => $_SESSION['flash_error']   ?? null,
            'flash_success' => $_SESSION['flash_success'] ?? null,
        ]);
        unset($_SESSION['flash_error'], $_SESSION['flash_success']);
    }

    
    
    public function login(): void
    {
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $errors = [];

        // Validation de l'email
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Email invalide.';
        }

        // Validation du mot de passe
        if ($password === '') {
            $errors[] = 'Mot de passe requis.';
        }

        if (empty($errors)) {
            $user = $this->authService->attempt($email, $password);

            if ($user !== null) {
                // Régénération de l'identifiant de session
                session_regenerate_id(true);

                // Enregistrement de l'utilisateur en session
                $_SESSION['user'] = $user;
                $_SESSION['flash_success'] = 'Bienvenue ' . $user['name'] . ' !';

                // Journalisation de la connexion réussie
                $this->auditLogService->log(
                    (int) $user['id'],
                    'login_success',
                    'auth',
                    (int) $user['id'],
                    'Connexion réussie.'
                );

                $this->app->redirect('/');
                return;
            }

            // Identifiants incorrects
            $errors[] = 'Email ou mot de passe incorrect.';

            // Journalisation de l'échec
            $this->auditLogService->log(
                null,
                'login_failed',
                'auth',
                null,
                'Échec de connexion pour l’adresse : ' . $email
            );
        }

        // Réaffichage du formulaire avec les erreurs
        $this->app->render('auth/login', [
            'title'         => 'Connexion',
            'errors'        => $errors,
            'email'         => $email,
            'flash_error'   => null,
            'flash_success' => null,
        ]);
    }



    public function showRegister(): void
    {
        $this->app->render('auth/register', [
            'title'         => 'Inscription',
            'errors'        => [],
            'name'          => '',
            'email'         => '',
            'flash_error'   => $_SESSION['flash_error']   ?? null,
            'flash_success' => $_SESSION['flash_success'] ?? null,
        ]);
        unset($_SESSION['flash_error'], $_SESSION['flash_success']);
    }

    public function register(): void
    {
        $name     = trim((string) ($_POST['name'] ?? ''));
        $email    = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $confirm  = (string) ($_POST['password_confirm'] ?? '');

        $error = $this->authService->register($name, $email, $password, $confirm);

        if ($error === null) {
            $user = $this->userModel->findByEmail($email);
        if ($user !== null) {
            $this->authService->sendVerificationEmail((int) $user['id'], $email);
        }
        $_SESSION['flash_success'] = 'Compte créé. Vérifiez votre email (voir app/log/mail.log en dev).';
        $this->app->redirect('/login');
        return;
        }

        $this->app->render('auth/register', [
            'title'         => 'Inscription',
            'errors'        => [$error],
            'name'          => $name,
            'email'         => $email,
            'flash_error'   => null,
            'flash_success' => null,
        ]);
    }

    
    public function logout(): void
    {
        // 1. Récupérer l'identifiant avant de vider la session
        $userId = $_SESSION['user']['id'] ?? null;

        // 2. Enregistrer la déconnexion dans le journal
        if ($userId !== null) {
            $this->auditLogService->log(
                (int) $userId,
                'logout',
                'auth',
                (int) $userId,
                'Déconnexion.'
            );
        }

        // 3. Vider les données de session
        $_SESSION = [];

        // 4. Supprimer le cookie de session
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        // 5. Détruire la session
        session_destroy();

        // 6. Rediriger vers la page de connexion
        $this->app->redirect('/login');
    }


    public function showProfile(): void
    {
        AuthMiddleware::requireLogin($this->app);

        $user = $this->userModel->findById((int) $_SESSION['user']['id']);

        if ($user === null) {
            $_SESSION = [];
            session_destroy();
            $this->app->redirect('/login');
            return;
        }

        $this->app->render('auth/profile', [
            'title'         => 'Mon profil',
            'user'          => $user,
            'flash_success' => $_SESSION['flash_success'] ?? null,
            'flash_error'   => $_SESSION['flash_error']   ?? null,
        ]);
        unset($_SESSION['flash_error'], $_SESSION['flash_success']);
    }

    public function updateProfile(): void
    {
        AuthMiddleware::requireLogin($this->app);

        $id     = (int) $_SESSION['user']['id'];
        $name   = trim((string) ($_POST['name'] ?? ''));
        $email  = trim((string) ($_POST['email'] ?? ''));
        $errors = [];

        if ($name === '') {
            $errors[] = 'Nom requis.';
        }
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Email invalide.';
        }

        if (empty($errors)) {
            $existing = $this->userModel->findByEmail($email);
            if ($existing !== null && (int) $existing['id'] !== $id) {
                $errors[] = 'Cet email est déjà utilisé.';
            }
        }

        if (!empty($errors)) {
            $_SESSION['flash_error'] = implode(' ', $errors);
            $this->app->redirect('/profile');
            return;
        }

        $this->userModel->updateProfile($id, $name, $email);
        $_SESSION['user']['name'] = $name;
        $_SESSION['flash_success'] = 'Profil mis à jour.';
        $this->app->redirect('/profile');
    }

    public function updatePassword(): void
    {
        AuthMiddleware::requireLogin($this->app);

        $id      = (int) $_SESSION['user']['id'];
        $current = (string) ($_POST['current_password'] ?? '');
        $new     = (string) ($_POST['new_password'] ?? '');
        $confirm = (string) ($_POST['new_password_confirm'] ?? '');
        $errors  = [];

        $user = $this->userModel->findById($id);
        if ($user === null || !password_verify($current, $user['password'])) {
            $errors[] = 'Mot de passe actuel incorrect.';
        }
        if (strlen($new) < 8) {
            $errors[] = 'Nouveau mot de passe : 8 caractères minimum.';
        }
        if ($new !== $confirm) {
            $errors[] = 'La confirmation ne correspond pas.';
        }

        if (!empty($errors)) {
            $_SESSION['flash_error'] = implode(' ', $errors);
            $this->app->redirect('/profile');
            return;
        }

        $this->userModel->updatePassword($id, password_hash($new, PASSWORD_DEFAULT));
        $_SESSION['flash_success'] = 'Mot de passe modifié.';
        $this->app->redirect('/profile');
    }

    public function showForgot(): void
{
    $this->app->render('auth/forgot', [
        'title' => 'Mot de passe oublié',
        'errors' => [],
        'flash_success' => $_SESSION['flash_success'] ?? null,
    ]);
    unset($_SESSION['flash_success']);
}

public function sendResetLink(): void
{
    $email = trim((string) ($_POST['email'] ?? ''));
    $error = $this->authService->requestPasswordReset($email);

    if ($error !== null) {
        $this->app->render('auth/forgot', [
            'title' => 'Mot de passe oublié',
            'errors' => [$error],
        ]);
        return;
    }

    // Message uniforme (ne révèle pas si l'email existe)
    $_SESSION['flash_success'] = 'Si cet email existe, un lien a été envoyé. Vérifiez vos mails (ou le fichier app/log/mail.log en dev).';
    $this->app->redirect('/forgot-password');
}

public function showReset(): void
{
    $token = $_GET['token'] ?? '';
    $this->app->render('auth/reset', [
        'title' => 'Nouveau mot de passe',
        'token' => $token,
        'errors' => [],
    ]);
}

public function resetPassword(): void
{
    $token = $_POST['token'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['password_confirm'] ?? '';

    $error = $this->authService->resetPassword($token, $password, $confirm);

    if ($error !== null) {
        $this->app->render('auth/reset', [
            'title' => 'Nouveau mot de passe',
            'token' => $token,
            'errors' => [$error],
        ]);
        return;
    }

    $_SESSION['flash_success'] = 'Mot de passe modifié. Vous pouvez vous connecter.';
    $this->app->redirect('/login');
}

public function verifyEmail(): void
{
    $token = $_GET['token'] ?? '';
    $error = $this->authService->verifyEmail($token);

    if ($error !== null) {
        $_SESSION['flash_error'] = $error;
    } else {
        $_SESSION['flash_success'] = 'Email vérifié. Vous pouvez vous connecter.';
    }
    $this->app->redirect('/login');
}

public function resendVerification(): void
{
    if (empty($_SESSION['user'])) {
        $this->app->redirect('/login');
        return;
    }

    $user = $this->userModel->findById((int) $_SESSION['user']['id']);
    if ($user !== null && $user['email_verified_at'] === null) {
        $this->authService->sendVerificationEmail((int) $user['id'], $user['email']);
        $_SESSION['flash_success'] = 'Lien de vérification renvoyé.';
    } else {
        $_SESSION['flash_error'] = 'Email déjà vérifié.';
    }
    $this->app->redirect('/profile');
}
}