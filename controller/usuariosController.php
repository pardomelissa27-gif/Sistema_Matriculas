<?php
require_once "../config.php";
require_once "../model/usuariosModel.php";

$model = new UsuariosModel();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $accion = $_POST['accion'];

    switch ($accion) {
        case 'registrar':
        case 'editar':
            $datos = [
                'id_operario' => $_POST['id-operario'],
                'tipo_doc' => $_POST['tipo-documento'],
                'num_doc' => $_POST['numero-documento'],
                'nombres' => $_POST['nombres'],
                'apellidos' => $_POST['apellidos'],
                'email_contacto' => $_POST['correo'],
                'telefono' => $_POST['telefono'],
                'direccion' => $_POST['direccion'],
                'ciudad_sede' => $_POST['ciudad'],
                'usuario_login' => $_POST['usuario-email'],
                'pass' => $_POST['contrasena']
                // Nota: 'confirmar-contrasena' se usa usualmente para validación en JS antes de enviar
            ];

            if ($accion == 'registrar') {
                $model->registrarOperario($datos);
            } else {
                $model->editarOperario($datos);
            }
            header("Location: ../view/admin/gestion_usuarios.php?res=ok");
            break;

        case 'eliminar':
            $model->eliminarOperario($_POST['id-operario']);
            header("Location: ../view/admin/gestion_usuarios.php?res=del");
            break;
    }
}