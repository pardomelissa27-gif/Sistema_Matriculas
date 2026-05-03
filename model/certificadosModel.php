<?php
require_once "db.php";

class CertificadosModel {
    private $db;

    public function __construct() {
        $this->db = Conectar::conexion();
    }

    /**
     * Verifica si el estudiante terminó el curso con éxito
     */
    public function verificarCulminacion($correo, $id_curso) {
        // Ajustamos la consulta a una tabla de matrículas o logros
        $sql = "SELECT m.*, u.nombre, c.nombre_curso 
                FROM matriculas m
                INNER JOIN usuarios u ON m.correo_estudiante = u.correo
                INNER JOIN cursos c ON m.id_curso = c.id
                WHERE m.correo_estudiante = ? 
                AND m.id_curso = ? 
                AND m.estado = 'Completado'";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$correo, $id_curso]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>