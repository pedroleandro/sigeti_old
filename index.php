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

$router->get('/error/{errcode}', 'WebController@error');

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