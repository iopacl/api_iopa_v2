<?php
use App\Controllers\TestController;
use Slim\App;

return function (App $app) {
    $app->get('/api/v1/test', function ($request, $response) {
        $controller = new TestController();
        return $controller->index($request, $response);
    });
};