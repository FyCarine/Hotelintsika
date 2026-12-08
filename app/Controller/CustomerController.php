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

}
