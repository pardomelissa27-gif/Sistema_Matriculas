<?php
require_once "db.php";

class NotificacionesModel {
    private $db;

    public function __construct() {
        $this->db = Conectar::conexion();
    }

    // Trae las notificaciones de un usuario específico
    public function listarPorUsuario($correo_usuario) {
        $sql = "SELECT * FROM notificaciones WHERE correo_usuario = ? ORDER BY fecha DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$correo_usuario]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>