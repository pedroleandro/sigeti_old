<?php

namespace App\Controllers;

use App\Core\Controller;

class SchoolController extends Controller
{
    public function __construct()
    {
        parent::__construct("SigetiApp");
    }

    public function index()
    {
        echo $this->view->render('schools/index', [
            'title' => 'Escolas | SIGETI - Sistemas de Chamados'
        ]);
    }

    public function create()
    {
        echo $this->view->render("schools/create", [
            'title' => "Nova Escola | Cadastrar",
        ]);
    }

    public function store()
    {

    }

    public function show()
    {

    }

    public function edit()
    {

    }

    public function update()
    {

    }

    public function delete()
    {

    }
}