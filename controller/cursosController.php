<?php
require_once '../model/cursosModel.php';

class CursosController {
    private $model;

    public function __construct() {
        $this->model = new CursosModel();
    }

    public function procesar() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $accion = $_POST['accion'];
            
            // Captura de datos del formulario
            $id = $_POST['id-curso'] ?? null;
            $datos = [
                'nombre' => $_POST['nombre-curso'],
                'descripcion' => $_POST['descripcion'],
                'credito' => $_POST['credito'],
                'duracion' => $_POST['duracion']
            ];

            switch ($accion) {
                case 'crear':
                    $this->model->insertarCurso($datos);
                    break;
                case 'editar':
                    $this->model->actualizarCurso($id, $datos);
                    break;
                case 'eliminar':
                    $this->model->borrarCurso($id);
                    break;
            }
            // Redirigir al index de la vista
            header("Location: ../view/gestion_cursos/index.php");
        }
    }
}

$controller = new CursosController();
$controller->procesar();
?>