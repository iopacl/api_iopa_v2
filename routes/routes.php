<?php
/* use Slim\App;

return function (App $app) {
    $test           = require __DIR__ . '/test.php';
    $admision       = require __DIR__ . '/admision.php';
    //$presupuesto    = require __DIR__ . '/presupuesto.php';
    $test($app);
}; */

use Slim\App;

return function (App $app) {
    $routeFiles = glob(__DIR__ . '/*.php');

    foreach ($routeFiles as $file) {
        // Evitar que se cargue a sí mismo
        if (basename($file) === 'routes.php') {
            continue;
        }

        $route = require $file;

        if (is_callable($route)) {
            $route($app);
        }
    }
};