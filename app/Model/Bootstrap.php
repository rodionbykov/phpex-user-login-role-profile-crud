<?php

namespace PHPEX\Model;

use Symfony\Component\Dotenv\Dotenv;

use PHPEX\Model\Http\Router;

final class Bootstrap {

    private $router;

    public function __construct() {
        $dotenv = new Dotenv();
        $this->loadEnv($dotenv);

        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        $this->router = new Router();
        $this->init();
    }

    public function init() {
        // print_r($_ENV);
        // print_r($_SERVER);
    }

    public function run() {
        $this->router->dispatch();
    }

    private function loadEnv(Dotenv $dotenv):void {
        $dotenv->load(__DIR__ . "/.env");
    }

}
