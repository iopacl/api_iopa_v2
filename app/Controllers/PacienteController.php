<?php
namespace App\Controllers;

use App\Services\PacienteService;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class PacienteController extends BaseController {

    public function buscarPaciente(Request $request, Response $response, array $args): Response {
        try {
            $sucursal = $this->getSucursal($request);
            $service  = new PacienteService($sucursal);
            $data     = $service->buscarPaciente($args['rut']);
            return $this->success($response, $data);
        } catch (\InvalidArgumentException $e) {
            return $this->error($response, $e->getMessage(), 400);
        } catch (\Exception $e) {
            $code = (int) $e->getCode();
            $httpCode = ($code >= 100 && $code <= 599) ? $code : 500;
            return $this->error($response, $e->getMessage(), $httpCode);
        }
    }
}