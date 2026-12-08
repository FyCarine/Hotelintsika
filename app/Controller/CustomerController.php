<?php

declare(strict_types=1);

namespace App\Controller;

use App\Service\CustomerService;
use flight\Engine;

class CustomerController
{
    private Engine $app;
    private CustomerService $customerService;

    public function __construct(
        Engine $app,
        CustomerService $customerService
    ) {
        $this->app = $app;
        $this->customerService = $customerService;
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

    public function confirmDelete(string $id): void
    {
        $customer = $this->customerService->getCustomerDetails((int) $id);

        if ($customer === null) {
            $this->app->halt(404, 'Client introuvable');
            return;
        }

        $this->app->render('customers/delete.twig', [
            'customer' => $customer,
        ]);
    }

    public function destroy(string $id): void
    {
        $success = $this->customerService->deleteCustomer((int) $id);

        if (!$success) {
            $this->app->halt(404, 'Client introuvable');
            return;
        }

        $this->app->redirect('/customers');
    }

}
