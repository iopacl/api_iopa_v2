<?php
namespace App\Models;

use App\Config\Database;
use PDO;

class CatalogoModel {
    private PDO $db;

    public function __construct(string $sucursal) {
        $this->db = Database::getConnection($sucursal);
    }

    public function getComunas(int $region): array {
        $stmt = $this->db->prepare("SELECT
                                        codigo_comuna,
                                        nombre_comuna
                                    FROM COMUNA
                                    WHERE codigo_comuna = :region
                                    ORDER BY nombre_comuna");
        $stmt->execute([':region' => $region]);
        return $stmt->fetchAll();
    }

    public function getNacionalidades(): array {
        $stmt = $this->db->prepare("SELECT
                                        codigo_nacionalidad,
                                        nombre_nacionalidad
                                    FROM NACIONALIDAD
                                    ORDER BY ordenamiento");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getRegiones(): array {
        $stmt = $this->db->prepare("SELECT
                                        codigo_region,
                                        nombre_region
                                    FROM REGION
                                    ORDER BY nombre_region");
        $stmt->execute();
        return $stmt->fetchAll();
    }
}