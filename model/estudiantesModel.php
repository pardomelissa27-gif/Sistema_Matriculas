<?php
class EstudiantesModel {
    private $db;

    public function __construct() {
        // Asumiendo que config.php define la conexión $conn
        global $conn;
        $this->db = $conn;
    }

    public function crearEstudiante($d) {
        $sql = "INSERT INTO estudiantes (id_estudiante, TIPO_DOCUMENTO_id_tipo_documento, numero_documento, nombres, apellidos, fecha_nacimiento, genero, correo, CIUDADES_id_ciudad, SEDES_id_sede) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$d['id_estudiante'], $d['tipo_doc'], $d['num_doc'], $d['nombres'], $d['apellidos'], $d['fecha_nac'], $d['genero'], $d['email'], $d['ciudad'], $d['sede']]);
    }

    public function editarEstudiante($d) {
        $sql = "UPDATE estudiantes SET TIPO_DOCUMENTO_id_tipo_documento=?, numero_documento=?, nombres=?, apellidos=?, fecha_nacimiento=?, genero=?, correo=?, CIUDADES_id_ciudad=?, SEDES_id_sede=? 
                WHERE id_estudiante=?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$d['tipo_doc'], $d['num_doc'], $d['nombres'], $d['apellidos'], $d['fecha_nac'], $d['genero'], $d['email'], $d['ciudad'], $d['sede'], $d['id_estudiante']]);
    }

    public function eliminarEstudiante($id) {
        $sql = "DELETE FROM estudiantes WHERE id_estudiante = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }

    public function consultarEstudiantes() {
        $sql = "SELECT * FROM estudiantes";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}