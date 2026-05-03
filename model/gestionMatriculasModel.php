<?php
require_once "db.php";

class GestionMatriculasModel {
    private $db;

    public function __construct() {
        $this->db = Conectar::conexion();
    }

    // --- MÉTODOS PARA PERIODOS ---
    public function listarPeriodos() {
        return $this->db->query("SELECT * FROM periodos")->fetchAll();
    }

    public function insertarPeriodo($p, $fi, $ff) {
        $sql = "INSERT INTO periodos (periodo, fecha_inicio, fecha_fin) VALUES (?, ?, ?)";
        return $this->db->prepare($sql)->execute([$p, $fi, $ff]);
    }

    // --- MÉTODOS PARA DEPARTAMENTOS ---
    public function listarDepartamentos() {
        return $this->db->query("SELECT * FROM departamentos")->fetchAll();
    }

    public function insertarDepartamento($nom, $desc) {
        $sql = "INSERT INTO departamentos (nombre, descripcion) VALUES (?, ?)";
        return $this->db->prepare($sql)->execute([$nom, $desc]);
    }

    // --- MÉTODOS PARA PLANES DE ESTUDIO ---
    public function listarPlanes() {
        return $this->db->query("SELECT * FROM planes_estudio")->fetchAll();
    }

    public function insertarPlan($nom, $anio, $desc) {
        $sql = "INSERT INTO planes_estudio (nombre_plan, anio, descripcion) VALUES (?, ?, ?)";
        return $this->db->prepare($sql)->execute([$nom, $anio, $desc]);
    }
}