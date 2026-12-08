<?php

declare(strict_types=1);

namespace App\Model;

use flight\ActiveRecord;
use flight\database\SimplePdo;

class Customer extends ActiveRecord
{
    private SimplePdo $db;

    public function __construct(SimplePdo $databaseConnection)
    {
        parent::__construct($databaseConnection, 'customers');

        $this->db = $databaseConnection;
    }

    /**
     * Vérifie les données d'un client.
     * Les règles et les messages d'erreur sont définis ici.
     */
    public function validate(array $data): array
    {
        $errors = [];

        $firstName = trim((string) ($data['first_name'] ?? ''));
        $lastName = trim((string) ($data['last_name'] ?? ''));
        $email = trim((string) ($data['email'] ?? ''));

        // Vérification du prénom
        if ($firstName === '') {
            $errors['first_name'] = 'Le prénom est obligatoire.';
        }

        // Vérification du nom
        if ($lastName === '') {
            $errors['last_name'] = 'Le nom est obligatoire.';
        }

        // Vérification de l'email (facultatif)
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Veuillez saisir une adresse email valide.';
        }

        return $errors;
    }

    /**
     * Compte les clients qui ne sont pas supprimés.
     */
    public function countActive(): int
    {
        $query = $this->db->query(
            "SELECT COUNT(*) AS total
             FROM customers
             WHERE deleted_at IS NULL"
        );

        return (int) $query->fetch()['total'];
    }

    /**
     * Récupère les clients d'une page.
     */
    public function getPaginated(int $page, int $perPage): array
    {
        $offset = ($page - 1) * $perPage;

        $query = $this->db->query(
            "SELECT *
             FROM customers
             WHERE deleted_at IS NULL
             ORDER BY id DESC
             LIMIT $perPage OFFSET $offset"
        );

        return $query->fetchAll();
    }

    /**
     * Récupère un client par son identifiant.
     * Ignore les clients supprimés.
     */
    public function findActiveById(int $id): ?array
    {
        $query = $this->db->prepare(
            "SELECT *
            FROM customers
            WHERE id = :id
            AND deleted_at IS NULL
            LIMIT 1"
        );

        $query->bindValue(':id', $id, \PDO::PARAM_INT);
        $query->execute();

        $customer = $query->fetch();

        return $customer ?: null;
    }


    
    /**
     * Enregistre un nouveau client dans la base de données.
     */
    public function create(array $data): bool
    {
        $query = $this->db->prepare(
            "INSERT INTO customers (first_name, last_name, phone, email)
            VALUES (:first_name, :last_name, :phone, :email)"
        );

        return $query->execute([
            ':first_name' => trim((string) $data['first_name']),
            ':last_name' => trim((string) $data['last_name']),
            ':phone' => trim((string) ($data['phone'] ?? '')) ?: null,
            ':email' => trim((string) ($data['email'] ?? '')) ?: null,
        ]);
    }

    public function updateCustomerData(int $id, array $data): bool
    {
        $query = $this->db->prepare(
            "UPDATE customers
            SET first_name = :first_name,
                last_name = :last_name,
                phone = :phone,
                email = :email,
                updated_at = CURRENT_TIMESTAMP
            WHERE id = :id AND deleted_at IS NULL"
        );

        return $query->execute([
            ':first_name' => trim((string) $data['first_name']),
            ':last_name' => trim((string) $data['last_name']),
            ':phone' => trim((string) ($data['phone'] ?? '')) ?: null,
            ':email' => trim((string) ($data['email'] ?? '')) ?: null,
            ':id' => $id,
        ]);
    }

    public function softDelete(int $id): bool
    {
        $query = $this->db->prepare(
            "UPDATE customers
            SET deleted_at = CURRENT_TIMESTAMP,
                updated_at = CURRENT_TIMESTAMP
            WHERE id = :id AND deleted_at IS NULL"
        );

        return $query->execute([
            ':id' => $id,
        ]);
    }


}
