<?php
namespace App\Models;

use App\Config\Database;
use PDO;

class PacienteModel {
    private PDO $db;

    public function __construct(string $sucursal) {
        $this->db = Database::getConnection($sucursal);
    }

    public function buscarPaciente(string $rut): array {
        $stmt = $this->db->prepare("SELECT
                                        pn.rut_pnatural as rut,
                                        pn.nombre_pnatural as nombre,
                                        pn.apellido_paterno as apellido_paterno,
                                        pn.apellido_materno as apellido_materno,
                                        CONCAT(UPPER(pn.nombre_pnatural), ' ', UPPER(pn.apellido_paterno), ' ', UPPER(pn.apellido_materno)) AS nombre_completo,
                                        UPPER(pn.sexo) as genero,
                                        DATE_FORMAT(pn.fecha_nacimiento, '%Y-%m-%d') AS fecha_nacimiento
                                        -- dv_paciente,
                                        -- codigo_nacionalidad,
                                        -- direccion,
                                        -- region,
                                        -- comuna,
                                        -- mail,
                                        -- telefono_fijo,
                                        -- telefono_celular,
                                        -- telefono_oficina
                                    FROM PACIENTE p
                                    LEFT JOIN PNATURAL pn on pn.rut_pnatural = p.rut_paciente
                                    WHERE p.rut_paciente = :rut
                                    LIMIT 1;");
        $stmt->execute([':rut' => $rut]);

        $result = $stmt->fetch();
        return $result !== false ? $result : [];
    }
}