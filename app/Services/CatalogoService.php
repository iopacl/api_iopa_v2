<?php
namespace App\Services;

use App\Models\CatalogoModel;

class CatalogoService {
    private CatalogoModel $model;

    public function __construct(string $sucursal) {
        $this->model = new CatalogoModel($sucursal);
    }

    public function listarComunas(int $region): array {
        if ($region <= 0) {
            throw new \InvalidArgumentException("Debe indicar un código de región válido");
        }

        $data = $this->model->getComunas($region);

        if (empty($data)) {
            throw new \Exception("No se encontraron comunas para la región $region", 404);
        }

        return $data;
    }

    public function listarNacionalidades(): array {
        $data = $this->model->getNacionalidades();

        if (empty($data)) {
            throw new \Exception("No se encontraron nacionalidades", 404);
        }

        return $data;
    }

    public function listarRegiones(): array {
        $data = $this->model->getRegiones();

        if (empty($data)) {
            throw new \Exception("No se encontraron regiones", 404);
        }

        return $data;
    }
}