<?php
class UsuariosModel {
    private $db;

    public function __construct() {
        global $conn;
        $this->db = $conn;
    }

    public function registrarOperario($d) {
        $sql = "INSERT INTO usuarios (id_usuario, tipo_documento, numero_documento, nombres, apellidos, correo_contacto, telefono, direccion, ciudad_sede, usuario_login, contrasena, rol) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'operador')";
        $stmt = $this->db->prepare($sql);
        // Es recomendable usar password_hash para la contraseña en un entorno real
        return $stmt->execute([$d['id_operario'], $d['tipo_doc'], $d['num_doc'], $d['nombres'], $d['apellidos'], $d['email_contacto'], $d['telefono'], $d['direccion'], $d['ciudad_sede'], $d['usuario_login'], $d['pass']]);
    }

    public function editarOperario($d) {
        $sql = "UPDATE usuarios SET tipo_documento=?, numero_documento=?, nombres=?, apellidos=?, correo_contacto=?, telefono=?, direccion=?, ciudad_sede=?, usuario_login=?, contrasena=? 
                WHERE id_usuario=?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$d['tipo_doc'], $d['num_doc'], $d['nombres'], $d['apellidos'], $d['email_contacto'], $d['telefono'], $d['direccion'], $d['ciudad_sede'], $d['usuario_login'], $d['pass'], $d['id_operario']]);
    }

    public function eliminarOperario($id) {
        $sql = "DELETE FROM usuarios WHERE id_usuario = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }
}