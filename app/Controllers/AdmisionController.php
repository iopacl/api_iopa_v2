<?php
namespace App\Controllers;

use App\Services\AdmisionService;
use App\Helpers\ResponseHelper;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class AdmisionController {
    private AdmisionService $service;

    public function __construct() {
        $this->service = new AdmisionService();
    }

    public function index(Request $request, Response $response): Response {
        try {
            $data = $this->service->listar();
            return ResponseHelper::success($response, $data);
        } catch (\Exception $e) {
            return ResponseHelper::error($response, $e->getMessage(), 500);
        }
    }

    public function show(Request $request, Response $response, array $args): Response {
        try {
            $data = $this->service->obtener((int) $args['id']);
            return ResponseHelper::success($response, $data);
        } catch (\Exception $e) {
            return ResponseHelper::error($response, $e->getMessage(), (int) $e->getCode() ?: 404);
        }
    }

    public function store(Request $request, Response $response): Response {
        try {
            $body = $request->getParsedBody() ?? [];
            $data = $this->service->crear($body);
            return ResponseHelper::success($response, $data, 201);
        } catch (\InvalidArgumentException $e) {
            return ResponseHelper::error($response, $e->getMessage(), 400);
        } catch (\Exception $e) {
            return ResponseHelper::error($response, $e->getMessage(), 500);
        }
    }
}