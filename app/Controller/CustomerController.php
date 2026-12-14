<?php

declare(strict_types=1);

namespace App\Controller;

use App\Service\CustomerService;
use App\Service\AuditLogService;
use flight\Engine;

class CustomerController
{
    private Engine $app;
    private CustomerService $customerService;
    private AuditLogService $auditLogService;

    public function __construct(
        Engine $app,
        CustomerService $customerService,
        AuditLogService $auditLogService
    ) {
        $this->app = $app;
        $this->customerService = $customerService;
        $this->auditLogService = $auditLogService;
    }

    /**
     * Affiche la liste des clients.
     */
    public function index(): void
    {
        $page = max(1, (int) ($_GET['page'] ?? 1));

        $data = $this->customerService->getCustomers($page);

        $this->app->render('customers/index', $data);
    }

    /**
     * Affiche les détails d'un client.
     */
    public function show(string $id): void
    {
        $customer = $this->customerService->getCustomerDetails((int) $id);

        if ($customer === null) {
            $this->app->halt(404, 'Client introuvable');
            return;
        }

        $this->app->render('customers/show', [
            'customer' => $customer,
        ]);
    }

    /**
     * Affiche le formulaire de création.
     */
    public function create(): void
    {
        $this->app->render('customers/create', [
            'errors' => [],
            'old' => [],
        ]);
    }

    /**
     * Traite le formulaire de création.
     */
    public function store(): void
    {
        $data = [
            'first_name' => $_POST['first_name'] ?? '',
            'last_name' => $_POST['last_name'] ?? '',
            'phone' => $_POST['phone'] ?? '',
            'email' => $_POST['email'] ?? '',
        ];

        $result = $this->customerService->createCustomer($data);

        if (!$result['success']) {
            $this->app->render('customers/create', [
                'errors' => $result['errors'],
                'old' => $data,
            ]);

            return;
        }

        $this->app->redirect('/customers');
    }

    /**
     * Affiche le formulaire de modification.
     */
    public function edit(string $id): void
    {
        $customer = $this->customerService->getCustomerDetails((int) $id);

        if ($customer === null) {
            $this->app->halt(404, 'Client introuvable');
            return;
        }

        $this->app->render('customers/edit', [
            'customer' => $customer,
            'errors' => [],
            'old' => $customer,
        ]);
    }

    /**
     * Traite la modification d'un client.
     */
    public function update(string $id): void
    {
        $data = [
            'first_name' => $_POST['first_name'] ?? '',
            'last_name' => $_POST['last_name'] ?? '',
            'phone' => $_POST['phone'] ?? '',
            'email' => $_POST['email'] ?? '',
        ];

        $result = $this->customerService->updateCustomer((int) $id, $data);

        if ($result['notFound']) {
            $this->app->halt(404, 'Client introuvable');
            return;
        }

        if (!$result['success']) {
            $this->app->render('customers/edit', [
                'customer' => array_merge(['id' => (int) $id], $data),
                'errors' => $result['errors'],
                'old' => $data,
            ]);

            return;
        }

        $this->app->redirect('/customers/' . (int) $id);
    }

    /**
     * Affiche la confirmation de suppression.
     */
    public function confirmDelete(string $id): void
    {
        $customer = $this->customerService->getCustomerDetails((int) $id);

        if ($customer === null) {
            $this->app->halt(404, 'Client introuvable');
            return;
        }

        $this->app->render('customers/delete', [
            'customer' => $customer,
        ]);
    }

    /**
     * Supprime un client et enregistre l'action.
     */
    public function destroy(string $id): void
    {
        $customerId = (int) $id;

        // Récupération du client avant suppression
        $customer = $this->customerService->getCustomerDetails($customerId);

        if ($customer === null) {
            $this->app->halt(404, 'Client introuvable');
            return;
        }

        // Suppression du client
        $success = $this->customerService->deleteCustomer($customerId);

        if (!$success) {
            $this->app->halt(404, 'Impossible de supprimer ce client.');
            return;
        }

        // Enregistrement dans le journal d'activité
        $userId = $_SESSION['user']['id'] ?? null;

        $this->auditLogService->log(
            $userId !== null ? (int) $userId : null,
            'delete',
            'customer',
            $customerId,
            'Suppression du client : '
                . ($customer['first_name'] ?? '')
                . ' '
                . ($customer['last_name'] ?? '')
                . ' (ID : ' . $customerId . ')'
        );

        // Redirection après suppression
        $this->app->redirect('/customers');
    }
}
