<?php
require_once "../model/matriculasModel.php";

$accion = $_GET['accion'] ?? 'index';

switch ($accion) {
    case 'guardar':
        insertarMatricula(
            $_POST['periodo'],
            $_POST['estudiante'],
            $_POST['curso'],
            $_POST['operario'],
            $_POST['fecha'],
            $_POST['estado']
        );
        header("Location: ../view/matriculas/matriculas.php?msg=success");
        break;
        
    case 'actualizar':
        // AGREGAMOS EL CASO ACTUALIZAR PARA EL CRUD COMPLETO
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            actualizarMatricula(
                $_POST['id'],
                $_POST['periodo'],
                $_POST['estudiante'],
                $_POST['curso'],
                $_POST['operario'],
                $_POST['fecha'],
                $_POST['estado']
            );
            header("Location: ../view/matriculas/matriculas.php?msg=updated");
        }
        break;

    case 'eliminar':
        if(isset($_GET['id'])) {
            eliminarMatricula($_GET['id']);
        }
        header("Location: ../view/matriculas/matriculas.php?msg=deleted");
        break;

    default:
        header("Location: ../view/matriculas/matriculas.php");
        break;
}
?>