<?php
// Iniciamos la sesión para poder guardar los datos del usuario logueado
session_start();

// Importamos la conexión y los modelos necesarios
require_once "../config.php";
require_once "../model/usuariosModel.php";
require_once "../model/estudiantesModel.php";

// Verificamos que los datos lleguen por el método POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Limpiamos las entradas básicas
    $usuario = trim($_POST['usuario']);
    $password = trim($_POST['password']);
    
    // El 'rol' lo definimos en el action del formulario HTML (?rol=...)
    $rol = isset($_GET['rol']) ? $_GET['rol'] : '';

    // LÓGICA PARA OPERARIOS ACADÉMICOS
    if ($rol == "operador") {
        $model = new UsuariosModel();
        $datosUsuario = $model->validarLoginOperador($usuario, $password);

        if ($datosUsuario) {
            // Guardamos info en la sesión
            $_SESSION['id_usuario'] = $datosUsuario['id_operario']; 
            $_SESSION['nombre_completo'] = $datosUsuario['nombres'] . " " . $datosUsuario['apellidos'];
            $_SESSION['rol'] = 'operador';

            // Redirigimos al menú de operario (ajusta la ruta si es necesario)
            header("Location: ../view/menu_operador.php");
            exit();
        } else {
            // Si falla, regresamos al login con un mensaje de error
            header("Location: ../view/admin/index.php?error=1");
            exit();
        }
    } 
    
    // LÓGICA PARA ESTUDIANTES
    else if ($rol == "estudiante") {
        $model = new EstudiantesModel();
        $datosEstudiante = $model->validarLoginEstudiante($usuario, $password);

        if ($datosEstudiante) {
            $_SESSION['id_usuario'] = $datosEstudiante['id_estudiante'];
            $_SESSION['nombre_completo'] = $datosEstudiante['nombres'];
            $_SESSION['rol'] = 'estudiante';

            // Redirigimos al menú de estudiante
            header("Location: ../view/menu_estudiante.php");
            exit();
        } else {
            header("Location: ../view/login/index.php?error=1");
            exit();
        }
    }
}
?>