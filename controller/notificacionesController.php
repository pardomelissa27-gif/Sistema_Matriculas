<?php
require_once "../model/notificacionesModel.php";

// Simulamos que el correo viene de la sesión del usuario logueado
session_start();
$correo_sesion = $_SESSION['correo'] ?? 'estudiante@ejemplo.com'; 

$model = new NotificacionesModel();
$notificaciones = $model->listarPorUsuario($correo_sesion);
?>