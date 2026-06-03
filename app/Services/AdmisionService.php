<?php
namespace App\Services;

use App\Models\AdmisionModel;

class AdmisionService {
    private AdmisionModel $model;

    public function __construct(string $sucursal) {
        $this->model = new AdmisionModel($sucursal);
    }

    public function listar(): array {
        return $this->model->getAll();
    }

    public function obtener(int $id): array {
        $admision = $this->model->getById($id);

        if (!$admision) {
            throw new \Exception("Admisión no encontrada", 404);
        }

        return $admision;
    }

    public function crear(array $body): array {
        // Validación básica
        if (empty($body['nombre']) || empty($body['apellido'])) {
            throw new \InvalidArgumentException("Nombre y apellido son requeridos", 400);
        }

        $body['fecha_admision'] = date('Y-m-d H:i:s');
        $id = $this->model->create($body);

        return $this->model->getById($id);
    }
}