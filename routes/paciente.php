<?php
use App\Controllers\PacienteController;
use Slim\App;

return function (App $app) {
    $app->get('/api/paciente/buscarPaciente/{rut}',     [PacienteController::class, 'buscarPaciente']);
};