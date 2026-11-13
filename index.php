<?php

require_once __DIR__ . '/vendor/autoload.php';
require_once 'config/config.php';
require_once 'app/core/Request.php';
require_once 'app/core/Router.php';
require_once 'app/middleware/HttpLogMiddleware.php';


//$router->resolve();


$request = new Request();


$router = new Router($request);


require_once __DIR__ . '/app/routes/web.php';


HttpLogMiddleware::handle(function () use ($router) {

  
    return $router->resolve();

});