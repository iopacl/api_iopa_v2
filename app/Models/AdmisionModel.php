<?php
namespace App\Models;

use App\Config\Database;
use PDO;

class AdmisionModel {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function getAll(): array {
        $stmt = $this->db->prepare("
            SELECT id, nombre, apellido, fecha_admision, estado
            FROM admisiones
            ORDER BY fecha_admision DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(int $id): array|false {
        $stmt = $this->db->prepare("
            SELECT id, nombre, apellido, fecha_admision, estado
            FROM admisiones
            WHERE id = :id
        ");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function create(array $data): int {
        $stmt = $this->db->prepare("
            INSERT INTO admisiones (nombre, apellido, fecha_admision, estado)
            VALUES (:nombre, :apellido, :fecha_admision, :estado)
        ");
        $stmt->execute([
            ':nombre'          => $data['nombre'],
            ':apellido'        => $data['apellido'],
            ':fecha_admision'  => $data['fecha_admision'],
            ':estado'          => $data['estado'] ?? 'pendiente',
        ]);
        return (int) $this->db->lastInsertId();
    }
}