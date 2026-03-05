<?php

require_once './vendor/autoload.php';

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

    $router->dispatch();

    if ($router->error()) {
        $router->redirect("/error/{$router->error()}");
    }

} catch (Exception $exception) {

    if ($_ENV['APP_ENV'] === 'local') {
        echo "<h1>Erro na aplicação</h1>";
        echo "<pre>" . $exception->getMessage() . "</pre>";
    }
}
