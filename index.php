<?php

require_once './vendor/autoload.php';

use App\Core\Connection;
use Dotenv\Dotenv;
use CoffeeCode\Router\Router;

try {
    $dotenv = Dotenv::createImmutable(__DIR__ . '/');
    $dotenv->load();

    $router = new Router($_ENV['APP_URL'], "@");
    $router->namespace('App\Controllers');

    $router->group(null);
    $router->get('/', 'WebController@home');

    $router->get('/error/{errcode}', 'WebController@error');

    $router->get('/entrar', 'WebController@login');

    $router->dispatch();

    if ($router->error()) {
        $router->redirect("/error/{$router->error()}");
    }

} catch (Exception $exception) {

    $code = $exception->getCode();

    if (!$code) {
        $code = 500;
    }

    $router->redirect("/error/{$code}");

}
