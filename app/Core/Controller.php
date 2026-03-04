<?php

namespace App\Core;

use Exception;
use League\Plates\Engine;

class Controller
{
    protected ?Engine $view = null;

    public function __construct()
    {
        $this->view = new Engine(__DIR__ . "/../Views/SigetiWeb", "php");
    }
}