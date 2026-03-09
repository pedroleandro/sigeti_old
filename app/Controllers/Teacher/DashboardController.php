<?php

namespace App\Controllers\Teacher;

use App\Core\Controller;

class DashboardController extends Controller
{
    public function __construct()
    {
        parent::__construct("SigetiApp");
    }

    public function index(): void
    {
        echo $this->view->render('/teacher/dashboard', [
            'title' => 'Dashboard | SIGETI - Sistema de Chamados',
        ]);
    }
}