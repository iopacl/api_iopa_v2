<?php
namespace App\Controllers;

use App\Helpers\ResponseHelper;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

abstract class BaseController {

    protected function getSucursal(Request $request): string {
        $sucursal = $request->getHeaderLine('X-Sucursal');

        if (empty($sucursal)) {
            $params   = $request->getQueryParams();
            $sucursal = $params['sucursal'] ?? '';
        }

        if (empty($sucursal)) {
            throw new \InvalidArgumentException("Debe indicar la sucursal (header X-Sucursal o ?sucursal=)");
        }

        return strtoupper($sucursal);
    }

    protected function success(Response $response, $data, int $status = 200): Response {
        return ResponseHelper::success($response, $data, $status);
    }

    protected function error(Response $response, string $message, int $status = 400): Response {
        return ResponseHelper::error($response, $message, $status);
    }
}