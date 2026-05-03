<?php
require_once '../model/cursosModel.php';

class OfertaController {
    private $model;

    public function __construct() {
        $this->model = new CursosModel();
    }

    public function listarCursos() {
        // Llama al método del modelo que trae todos los cursos activos
        return $this->model->consultarTodosLosCursos();
    }
}
?>