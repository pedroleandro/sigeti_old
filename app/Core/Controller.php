<?php

namespace App\Core;

use CoffeeCode\Router\Router;
use Exception;
use League\Plates\Engine;

class Controller
{
    protected ?Engine $view = null;
    protected ?Router $router = null;

    public function __construct()
    {
        $this->router = new Router();
        $this->view = new Engine(__DIR__ . "/../Views/SigetiWeb", "php");
    }
}