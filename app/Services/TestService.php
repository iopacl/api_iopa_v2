<?php

namespace App\Services;

use App\Models\TestModel;

class TestService
{
    private TestModel $model;

    public function __construct()
    {
        $this->model = new TestModel();
    }

    public function obtenerMensaje(): array
    {
        return $this->model->getMensaje();
    }
}