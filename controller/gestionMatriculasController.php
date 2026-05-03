<?php
require_once "../model/gestionMatriculasModel.php";

$model = new GestionMatriculasModel();

// Capturamos qué acción se envió (Registrar Periodo, Guardar Depto, etc.)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    if (isset($_POST['btn-periodo'])) {
        $model->insertarPeriodo($_POST['periodo'], $_POST['fecha-inicio'], $_POST['fecha-fin']);
    } 
    
    if (isset($_POST['btn-depto'])) {
        $model->insertarDepartamento($_POST['nombre-departamento'], $_POST['descripcion-departamento']);
    }

    if (isset($_POST['btn-plan'])) {
        $model->insertarPlan($_POST['nombre-plan'], $_POST['anio'], $_POST['descripcion-plan']);
    }

    // Redirigir para refrescar la tabla
    header("Location: index.php");
}

// Datos para las tablas
$periodos = $model->listarPeriodos();
$deptos = $model->listarDepartamentos();
$planes = $model->listarPlanes();