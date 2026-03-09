<?php

namespace App\Controllers\Admin;

use App\Core\Controller;

class DashboardController extends Controller
{

    public function __construct()
    {
        parent::__construct("SigetiApp");
    }

    public function index(): void
    {
        echo $this->view->render('/admin/dashboard', [
            'title' => 'Dashboard | SIGETI - Sistema de Chamados',
        ]);
    }
}