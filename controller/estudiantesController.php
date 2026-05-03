<?php
require_once "../config.php";
require_once "../model/estudiantesModel.php";

$model = new EstudiantesModel();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Capturamos la acción del botón presionado
    $accion = $_POST['accion'];
<?php
require_once "../config.php";
require_once "../model/estudiantesModel.php";

$model = new EstudiantesModel();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $accion = $_POST['accion'];

    switch ($accion) {
        case 'crear':
        case 'editar':
            $datos = [
                'id_estudiante' => $_POST['id_estudiante'], // Del Select superior
                'tipo_doc' => $_POST['TIPO_DOCUMENTO_id_tipo_documento'],
                'num_doc' => $_POST['numero_documento'],
                'nombres' => $_POST['nombres'],
                'apellidos' => $_POST['apellidos'],
                'fecha_nac' => $_POST['fecha_nacimiento'],
                'genero' => $_POST['genero'],
                'email' => $_POST['correo'],
                'ciudad' => $_POST['CIUDADES_id_ciudad'],
                'sede' => $_POST['SEDES_id_sede']
            ];

            if ($accion == 'crear') {
                $model->crearEstudiante($datos);
            } else {
                $model->editarEstudiante($datos);
            }
            header("Location: ../view/gestion_estudiantes/index.php?res=success");
            break;

        case 'eliminar':
            $model->eliminarEstudiante($_POST['id_estudiante']);
            header("Location: ../view/gestion_estudiantes/index.php?res=deleted");
            break;
    }
}
    switch ($accion) {
        case 'crear':
            // Recogemos todos los campos del formulario
            $datos = [
                'nombres' => $_POST['nombres'],
                'apellidos' => $_POST['apellidos'],
                'numero_documento' => $_POST['numero_documento'],
                'fecha_nacimiento' => $_POST['fecha_nacimiento'],
                'genero' => $_POST['genero'],
                'correo' => $_POST['correo'],
                'CIUDADES_id_ciudad' => $_POST['CIUDADES_id_ciudad'],
                'TIPO_DOCUMENTO_id_tipo_documento' => $_POST['TIPO_DOCUMENTO_id_tipo_documento'],
                'SEDES_id_sede' => $_POST['SEDES_id_sede']
            ];
            
            if ($model->crearEstudiante($datos)) {
                header("Location: ../view/gestion_estudiantes/index.php?msj=creado");
            }
            break;

        case 'eliminar':
            $id = $_POST['id_estudiante']; // Suponiendo que el select tiene el ID
            if ($model->eliminarEstudiante($id)) {
                header("Location: ../view/gestion_estudiantes/index.php?msj=eliminado");
            }
            break;

        case 'editar':
            // Lógica similar a crear pero llamando a un método editarEstudiante en el modelo
            break;

        case 'consultar':
            $id = $_POST['id_estudiante'];
            header("Location: ../view/gestion_estudiantes/index.php?consultar=$id");
            break;
    }
}