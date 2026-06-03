<?php
use App\Controllers\CatalogoController;
use Slim\App;

return function (App $app) {
    $app->get('/api/catalogo/comunas/{region}',     [CatalogoController::class, 'getComunas']);
    $app->get('/api/catalogo/nacionalidades',       [CatalogoController::class, 'getNacionalidades']);
    $app->get('/api/catalogo/regiones',             [CatalogoController::class, 'getRegiones']);
};