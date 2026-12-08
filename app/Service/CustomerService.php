<?php

declare(strict_types=1);

namespace App\Service;

use App\Model\Customer;

class CustomerService
{
    private Customer $customer;

    private int $perPage = 5;

    public function __construct(Customer $customer)
    {
        $this->customer = $customer;
    }

    /**
     * Prépare les données nécessaires à la liste des clients.
     */
    public function getCustomers(int $page): array
    {
        $totalCustomers = $this->customer->countActive();

        $totalPages = max(
            1,
            (int) ceil($totalCustomers / $this->perPage)
        );

        // La page doit rester dans les limites disponibles.
        $page = max(1, min($page, $totalPages));

        return [
            'customers' => $this->customer->getPaginated(
                $page,
                $this->perPage
            ),
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalCustomers' => $totalCustomers,
        ];
    }


    /**
     * Récupère les informations d'un client.
     */
    public function getCustomerDetails(int $id): ?array
    {
        if ($id <= 0) {
            return null;
        }

        return $this->customer->findActiveById($id);
    }

    /**
     * Vérifie et enregistre un nouveau client.
     */
    public function createCustomer(array $data): array
    {
        $errors = $this->customer->validate($data);

        if (!empty($errors)) {
            return [
                'success' => false,
                'errors' => $errors,
            ];
        }

        $success = $this->customer->create($data);

        return [
            'success' => $success,
            'errors' => [],
        ];
    }

}
