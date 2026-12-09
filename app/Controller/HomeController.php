<?php

declare(strict_types=1);

namespace App\Controller;

use App\Utils\Config;
use flight\Engine;

class HomeController
{
    /** @var Engine<object> */
    private $app;
    private Config $config;

    public function __construct(Engine $app, Config $config)
    {
        $this->app = $app;
        $this->config = $config;
    }

    public function index(): void
    {
        $this->app->render('welcome', [
            'title'   => 'Accueil',
            'message' => 'Bienvenue sur Hotelintsika, votre gargote en ligne.',
            'env'     => $this->config->env(),
            'debug'   => $this->config->isDebug(),
        ]);
    }
}