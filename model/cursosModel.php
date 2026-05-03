<?php
require_once "db.php"; // Asumiendo que tienes tu conexión aquí

class CursosModel {
    private $db;

    public function __construct() {
        $this->db = Conectar::conexion();
    }

    public function consultarTodosLosCursos() {
        $sql = "SELECT * FROM cursos";
        $res = $this->db->query($sql);
        return $res->fetchAll(PDO::FETCH_ASSOC);
    }

    public function insertarCurso($datos) {
        $sql = "INSERT INTO cursos (nombre_curso, descripcion, credito, duracion) VALUES (?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $datos['nombre'], 
            $datos['descripcion'], 
            $datos['credito'], 
            $datos['duracion']
        ]);
    }

    public function actualizarCurso($id, $datos) {
        $sql = "UPDATE cursos SET nombre_curso=?, descripcion=?, credito=?, duracion=? WHERE id_curso=?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $datos['nombre'], 
            $datos['descripcion'], 
            $datos['credito'], 
            $datos['duracion'], 
            $id
        ]);
    }

    public function borrarCurso($id) {
        $sql = "DELETE FROM cursos WHERE id_curso = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }
}
?>