<?php
use App\Controllers\AdmisionController;
use Slim\App;

return function (App $app) {
    $app->get('/api/v1/admisiones',          [AdmisionController::class, 'index']);
    $app->get('/api/v1/admisiones/{id}',     [AdmisionController::class, 'show']);
    $app->post('/api/v1/admisiones',         [AdmisionController::class, 'store']);
};