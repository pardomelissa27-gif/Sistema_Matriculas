<?php
require_once '../model/horariosModel.php';

class HorariosController {
    private $model;

    public function __construct() {
        $this->model = new HorariosModel();
    }

    public function procesar() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $accion = $_POST['accion'];
            $id_horario = $_POST['id_horario'] ?? null;

            $datos = [
                'anio' => $_POST['anio'],
                'hora_inicio' => $_POST['hora_inicio'],
                'hora_fin' => $_POST['hora_fin'],
                'dia' => $_POST['dia_semana'],
                'id_curso' => $_POST['CURSOS_id_curso'],
                'id_sede' => $_POST['SEDES_id_sede']
            ];

            if ($accion == 'crear') {
                $this->model->guardarHorario($datos);
            } elseif ($accion == 'editar') {
                $this->model->modificarHorario($id_horario, $datos);
            } elseif ($accion == 'eliminar') {
                $this->model->eliminarHorario($id_horario);
            }

            header("Location: ../view/gestion_horarios/index.php");
        }
    }
}

$controller = new HorariosController();
$controller->procesar();
?>