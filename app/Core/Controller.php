<?php

namespace App\Core;

use Exception;

class Controller
{
    protected string $viewPath = "";
    protected string $layout = "";

    public function __construct()
    {
        $this->viewPath = __DIR__ . "/../Views/SigetiWeb/";
        $this->layout = __DIR__ . "/../Views/SigetiWeb/app.php";
    }

    protected function render(string $view, array $data = []): void
    {
        $viewFile = $this->viewPath . $view . ".php";

        if (!file_exists($viewFile)) {
            throw new \RuntimeException("View {$view} não encontrada.");
        }

        extract($data);

        require $this->layout;
    }
}