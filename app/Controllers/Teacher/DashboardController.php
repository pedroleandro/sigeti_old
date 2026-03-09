<?php

namespace App\Controllers\Teacher;

use App\Core\Controller;

class DashboardController extends Controller
{
    public function index(): void
    {
        echo "<h1>Dashboard Professor</h1>";
    }
}