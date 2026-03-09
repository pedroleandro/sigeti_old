<?php

require_once __DIR__ . '/vendor/autoload.php';

use Dotenv\Dotenv;
use CoffeeCode\Router\Router;
use App\Core\Session;

/*
|--------------------------------------------------------------------------
| Start Session
|--------------------------------------------------------------------------
*/

$session = new Session();

/*
|--------------------------------------------------------------------------
| Load Environment
|--------------------------------------------------------------------------
*/

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

/*
|--------------------------------------------------------------------------
| Router
|--------------------------------------------------------------------------
*/

$router = new Router($_ENV['APP_URL'], "@");
$router->namespace('App\Controllers');

/*
|--------------------------------------------------------------------------
| Routes
|--------------------------------------------------------------------------
*/

$router->group(null);

$router->get('/', 'WebController@home');


$router->get('/login', 'AuthController@login');
$router->post('/login', 'AuthController@authenticate');
$router->get('/login/create', 'AuthController@createLogin');
$router->post('/login/store', 'AuthController@storeLogin');
$router->get('/forgot-password', 'AuthController@forgotPassword');
$router->post('/forgot-password', 'AuthController@sendResetLink');
$router->get('/reset-password', 'AuthController@resetPassword');
$router->post('/reset-password', 'AuthController@makeResetPassword');


$router->get('/error/{errcode}', 'WebController@error');

/** ADMIN PAINEL */
$router->group(null);
$router->group('/admin');
$router->get('/dashboard', 'Admin\\DashboardController@index');

/** TEACHER PAINEL */
$router->group(null);
$router->group('/teacher');
$router->get('/dashboard', 'Teacher\\DashboardController@index');
$router->get('/tickets/create', 'Teacher\\TicketController@create');
$router->post('/tickets/create', 'Teacher\\TicketController@store');

$router->group(null);
$router->group('/schools');
$router->get('/', 'SchoolController@index', 'schools.index');
$router->get('/create', 'SchoolController@create', 'schools.create');
$router->post('/create', 'SchoolController@store', 'schools.store');

/*
|--------------------------------------------------------------------------
| Dispatch
|--------------------------------------------------------------------------
*/

$router->dispatch();

/*
|--------------------------------------------------------------------------
| Router Error
|--------------------------------------------------------------------------
*/

if ($router->error()) {
    $router->redirect("/error/{$router->error()}");
}