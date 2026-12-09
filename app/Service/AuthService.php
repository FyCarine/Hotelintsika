<?php

declare(strict_types=1);

namespace App\Service;

use App\Model\Auth\User;

class AuthService
{
    private User $userModel;

    public function __construct(User $userModel)
    {
        $this->userModel = $userModel;
    }

    /**
     * Tente la connexion. Retourne les données utilisateur si OK, null sinon.
     *
     * @return array{id:int, name:string, role:string}|null
     */
    public function attempt(string $email, string $password): ?array
    {
        $user = $this->userModel->findByEmail($email);

        if ($user === null || !password_verify($password, $user['password'])) {
            return null;
        }

        return [
            'id'   => (int) $user['id'],
            'name' => $user['name'],
            'role' => $user['role_name'],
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
}