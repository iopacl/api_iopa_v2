<?php

namespace App\Controllers;

use App\Services\TestService;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class TestController
{
    private TestService $service;

    public function __construct()
    {
        $this->service = new TestService();
    }

    public function index(Request $request, Response $response): Response
    {
        $data = $this->service->obtenerMensaje();

        $response->getBody()->write(
            json_encode($data)
        );

        return $response->withHeader('Content-Type', 'application/json');
    }
}