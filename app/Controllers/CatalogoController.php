<?php
namespace App\Controllers;

use App\Services\CatalogoService;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class CatalogoController extends BaseController {

    public function getComunas(Request $request, Response $response, array $args): Response {
        try {
            $sucursal = $this->getSucursal($request);
            $service  = new CatalogoService($sucursal);
            $data     = $service->listarComunas((int) $args['region']);
            return $this->success($response, $data);
        } catch (\InvalidArgumentException $e) {
            return $this->error($response, $e->getMessage(), 400);
        } catch (\Exception $e) {
            return $this->error($response, $e->getMessage(), (int) $e->getCode() ?: 500);
        }
    }

    public function getNacionalidades(Request $request, Response $response): Response {
        try {
            $sucursal = $this->getSucursal($request);
            $service  = new CatalogoService($sucursal);
            $data     = $service->listarNacionalidades();
            return $this->success($response, $data);
        } catch (\InvalidArgumentException $e) {
            return $this->error($response, $e->getMessage(), 400);
        } catch (\Exception $e) {
            return $this->error($response, $e->getMessage(), (int) $e->getCode() ?: 500);
        }
    }

    public function getRegiones(Request $request, Response $response): Response {
        try {
            $sucursal = $this->getSucursal($request);
            $service  = new CatalogoService($sucursal);
            $data     = $service->listarRegiones();
            return $this->success($response, $data);
        } catch (\InvalidArgumentException $e) {
            return $this->error($response, $e->getMessage(), 400);
        } catch (\Exception $e) {
            return $this->error($response, $e->getMessage(), (int) $e->getCode() ?: 500);
        }
    }
}