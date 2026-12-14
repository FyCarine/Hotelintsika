<?php

declare(strict_types=1);

namespace App\Service;

use App\Model\Auth\User;
use App\Model\PasswordReset;
use App\Model\EmailVerification;




class AuthService
{
    private User $userModel;
    private PasswordReset $passwordResetModel;
    private EmailVerification $emailVerifModel;

    public function __construct(User $userModel, PasswordReset $passwordResetModel, EmailVerification $emailVerifModel)
    {
        $this->userModel = $userModel;
        $this->passwordResetModel = $passwordResetModel;
        $this->emailVerifModel = $emailVerifModel;
    }


    /**
     * Tente la connexion. Retourne les données utilisateur si OK, null sinon.
     *
     * @return array{id:int, name:string, role:string}|null
     */
    public function attempt(string $email, string $password): ?array
{
    $user = $this->userModel->findByEmail($email);
    var_dump($user);

    if ($user === null || !password_verify($password, $user['password'])) {
        return null;
    }

    return [
        'id'                => (int) $user['id'],
        'name'              => $user['name'],
        'role'              => $user['role_name'] ?? 'utilisateur',
        'email_verified_at' => $user['email_verified_at'] ?? null,
    ];
}

    /**
     * Inscrit un nouvel utilisateur (rôle par défaut = utilisateur).
     * Retourne null si OK, ou un message d'erreur.
     */
    public function register(string $name, string $email, string $password, string $confirm): ?string
    {
        if ($name === '') {
            return 'Nom requis.';
        }
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return 'Email invalide.';
        }
        if (strlen($password) < 8) {
            return 'Mot de passe : 8 caractères minimum.';
        }
        if ($password !== $confirm) {
            return 'Les mots de passe ne correspondent pas.';
        }
        if ($this->userModel->findByEmail($email) !== null) {
            return 'Cet email est déjà utilisé.';
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        if (!$this->userModel->create($name, $email, $hash, 1)) {
            return 'Erreur lors de la création du compte.';
        }

        return null;
    }

    /**
     * Demande de réinitialisation : génère un jeton, l'envoie (ou simule).
     * Retourne null si OK (même si email inconnu, pour ne pas révéler l'existence).
     */
    public function requestPasswordReset(string $email): ?string
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return 'Email invalide.';
        }

        $user = $this->userModel->findByEmail($email);
        if ($user === null) {
            // On ne révèle pas si l'email existe ou non
            return null;
        }

        $this->passwordResetModel->invalidateOldTokens((int) $user['id']);

        $rawToken = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $rawToken);
        $expiresAt = time() + 3600; // 1 heure

        $this->passwordResetModel->create((int) $user['id'], $tokenHash, $expiresAt);

        // Simulation d'envoi : écrire dans un fichier de log
        $resetLink = 'http://localhost:8000/reset-password?token=' . $rawToken;
        file_put_contents(
            __DIR__ . '/../../app/log/mail.log',
            date('Y-m-d H:i:s') . " | Reset pour {$email} : {$resetLink}\n",
            FILE_APPEND
        );

        return null;
    }

    /**
     * Réinitialise le mot de passe avec un jeton.
     */
    public function resetPassword(string $rawToken, string $newPassword, string $confirm): ?string
    {
        if (strlen($newPassword) < 8) {
            return 'Mot de passe : 8 caractères minimum.';
        }
        if ($newPassword !== $confirm) {
            return 'Les mots de passe ne correspondent pas.';
        }

        $tokenHash = hash('sha256', $rawToken);
        $reset = $this->passwordResetModel->findValidByHash($tokenHash);

        if ($reset === null) {
            return 'Lien invalide ou expiré.';
        }

        // Vérification constant-time (anti-timing)
        if (!hash_equals($reset['token_hash'], $tokenHash)) {
            return 'Lien invalide.';
        }

        // Consommer le jeton AVANT de changer le mot de passe (usage unique)
        if (!$this->passwordResetModel->consume((int) $reset['id'])) {
            return 'Lien déjà utilisé.';
        }

        $this->userModel->updatePassword((int) $reset['user_id'], password_hash($newPassword, PASSWORD_DEFAULT));

        return null;
    }

    public function sendVerificationEmail(int $userId, string $email): void
{
    $this->emailVerifModel->invalidateOldTokens($userId);

    $rawToken = bin2hex(random_bytes(32));
    $tokenHash = hash('sha256', $rawToken);
    $expiresAt = time() + 86400; // 24h

    $this->emailVerifModel->create($userId, $tokenHash, $expiresAt);

    $link = 'http://localhost:8000/verify-email?token=' . $rawToken;
    file_put_contents(
        __DIR__ . '/../../app/log/mail.log',
        date('Y-m-d H:i:s') . " | Vérification pour {$email} : {$link}\n",
        FILE_APPEND
    );
}

public function verifyEmail(string $rawToken): ?string
{
    $tokenHash = hash('sha256', $rawToken);
    $verif = $this->emailVerifModel->findValidByHash($tokenHash);

    if ($verif === null) {
        return 'Lien invalide ou expiré.';
    }

    if (!$this->emailVerifModel->consume((int) $verif['id'])) {
        return 'Lien déjà utilisé.';
    }

    // Marquer l'email comme vérifié
    $this->userModel->markEmailVerified((int) $verif['user_id']);

    return null;
}
}