<?php

namespace App\Controllers\Teacher;

use App\Core\Controller;

class TicketController extends Controller
{
    public function __construct()
    {
        parent::__construct("SigetiApp");
    }

    public function index()
    {

    }

    public function create()
    {
        echo $this->view->render('/teacher/tickets/create', [
            'title' => 'Solicitar Chamado | SIGETI - Sistema de Chamados',
        ]);
    }

    public function store()
    {

    }
}