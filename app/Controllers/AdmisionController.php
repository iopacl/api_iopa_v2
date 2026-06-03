<?php
namespace App\Controllers;

use App\Services\AdmisionService;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class AdmisionController extends BaseController {

    public function index(Request $request, Response $response): Response {
        try {
            $sucursal = $this->getSucursal($request);
            $service  = new AdmisionService($sucursal);
            $data     = $service->listar();
            return $this->success($response, $data);
        } catch (\InvalidArgumentException $e) {
            return $this->error($response, $e->getMessage(), 400);
        } catch (\Exception $e) {
            return $this->error($response, $e->getMessage(), 500);
        }
    }

    public function show(Request $request, Response $response, array $args): Response {
        try {
            $sucursal = $this->getSucursal($request);
            $service  = new AdmisionService($sucursal);
            $data     = $service->obtener((int) $args['id']);
            return $this->success($response, $data);
        } catch (\InvalidArgumentException $e) {
            return $this->error($response, $e->getMessage(), 400);
        } catch (\Exception $e) {
            return $this->error($response, $e->getMessage(), (int) $e->getCode() ?: 404);
        }
    }

    public function store(Request $request, Response $response): Response {
        try {
            $sucursal = $this->getSucursal($request);
            $service  = new AdmisionService($sucursal);
            $body     = $request->getParsedBody() ?? [];
            $data     = $service->crear($body);
            return $this->success($response, $data, 201);
        } catch (\InvalidArgumentException $e) {
            return $this->error($response, $e->getMessage(), 400);
        } catch (\Exception $e) {
            return $this->error($response, $e->getMessage(), 500);
        }
    }
}