<?php
require __DIR__ . '/../vendor/autoload.php';

use Slim\Factory\AppFactory;
use Dotenv\Dotenv;

// Cargar variables de entorno
$dotenv = Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

$app = AppFactory::create();
$app->setBasePath($_ENV['APP_BASE_PATH']);

// Importante: detecta el base path automáticamente
//$app->setBasePath('/api_iopa_v2/public');

$app->addRoutingMiddleware();
$app->addErrorMiddleware(
    (bool) $_ENV['APP_DEBUG'],
    true,
    true
);

// Cargar rutas
$routes = require __DIR__ . '/../routes/routes.php';
$routes($app);

$app->run();