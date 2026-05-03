<?php
require_once "db.php";

class ReportesModel {
    private $db;

    public function __construct() {
        $this->db = Conectar::conexion();
    }

    public function obtenerDatosReporte($f) {
        $sql = "SELECT e.nombre as estudiante, c.nombre_curso as curso, m.fecha_matricula as fecha, m.estado 
                FROM matriculas m
                JOIN estudiantes e ON m.id_estudiante = e.id_estudiante
                JOIN cursos c ON m.id_curso = c.id_curso
                WHERE 1=1";
        
        $params = [];

        if (!empty($f['curso'])) {
            $sql .= " AND m.id_curso = ?";
            $params[] = $f['curso'];
        }
        if (!empty($f['desde']) && !empty($f['hasta'])) {
            $sql .= " AND m.fecha_matricula BETWEEN ? AND ?";
            $params[] = $f['desde'];
            $params[] = $f['hasta'];
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>