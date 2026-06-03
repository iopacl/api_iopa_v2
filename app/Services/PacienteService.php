<?php
namespace App\Services;

use App\Models\PacienteModel;

class PacienteService {
    private PacienteModel $model;

    public function __construct(string $sucursal) {
        $this->model = new PacienteModel($sucursal);
    }

    public function buscarPaciente(string $rut): array {
        if (empty($rut)) {
            throw new \InvalidArgumentException("Debe indicar un RUT válido");
        }

        $data = $this->model->buscarPaciente($rut);

        if (empty($data)) {
            throw new \Exception("No se encontró paciente con RUT $rut", 404);
        }

        return $data;
    }
}