<?php
require_once "db.php";

class HorariosModel {
    private $db;

    public function __construct() {
        $this->db = Conectar::conexion();
    }

    public function guardarHorario($d) {
        $sql = "INSERT INTO horarios (anio, hora_inicio, hora_fin, dia_semana, id_curso, id_sede) 
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $d['anio'], $d['hora_inicio'], $d['hora_fin'], 
            $d['dia'], $d['id_curso'], $d['id_sede']
        ]);
    }

    public function modificarHorario($id, $d) {
        $sql = "UPDATE horarios SET anio=?, hora_inicio=?, hora_fin=?, dia_semana=?, id_curso=?, id_sede=? 
                WHERE id_horario=?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $d['anio'], $d['hora_inicio'], $d['hora_fin'], 
            $d['dia'], $d['id_curso'], $d['id_sede'], $id
        ]);
    }

    public function eliminarHorario($id) {
        $sql = "DELETE FROM horarios WHERE id_horario = ?";
        return $this->db->prepare($sql)->execute([$id]);
    }
}
?>