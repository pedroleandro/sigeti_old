<?php

require_once './vendor/autoload.php';

use Dotenv\Dotenv;
use CoffeeCode\Router\Router;


try {
    $dotenv = Dotenv::createImmutable(__DIR__ . '/');
    $dotenv->load();

    $router = new Router("http://localhost:8080", "@");
    $router->namespace('App\Controllers');

    $router->group(null);
    $router->get('/', 'WebController@home');

    $router->dispatch();

    if ($router->error()) {
        throw new Exception($router->error());
    }

} catch (Exception $exception) {

    if ($_ENV['APP_ENV'] === 'local') {
        echo "<h1>Erro na aplicação</h1>";
        echo "<pre>" . $exception->getMessage() . "</pre>";
    } else {
        echo "Erro interno. Contate o administrador.";
    }
}
