<?php
namespace App\Helpers;

use Psr\Http\Message\ResponseInterface as Response;

class ResponseHelper {
    public static function success(Response $response, $data, int $status = 200): Response {
        $payload = json_encode([
            'success' => true,
            'data'    => $data,
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        if ($payload === false) {
            $payload = json_encode([
                'success' => false,
                'message' => 'Error al codificar respuesta: ' . json_last_error_msg()
            ]);
        }

        $response->getBody()->write($payload);
        return $response->withHeader('Content-Type', 'application/json')->withStatus($status);
    }

    public static function error(Response $response, string $message, int $status = 400): Response {
        $payload = json_encode([
            'success' => false,
            'message' => $message,
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        $response->getBody()->write($payload);
        return $response->withHeader('Content-Type', 'application/json')->withStatus($status);
    }
}