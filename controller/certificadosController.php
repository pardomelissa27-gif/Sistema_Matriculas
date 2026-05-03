<?php
require_once "../model/certificadosModel.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $model = new CertificadosModel();
    
    // Limpiamos las entradas
    $correo = filter_var($_POST['correo'], FILTER_SANITIZE_EMAIL);
    $id_curso = $_POST['curso'];

    if (empty($correo) || empty($id_curso)) {
        echo "<script>alert('Por favor complete todos los campos.'); window.history.back();</script>";
        exit;
    }

    $registro = $model->verificarCulminacion($correo, $id_curso);

    if ($registro) {
        // En un escenario real, aquí se llamaría a FPDF o DomPDF
        // Simulamos la descarga exitosa
        echo "<script>
                alert('¡Verificación exitosa! Generando certificado para " . $registro['nombre'] . "...');
                // Aquí podrías redirigir a un script que genere el PDF real
                window.location.href = '../view/reportes/certificados.php?status=success';
              </script>";
    } else {
        echo "<script>
                alert('No se encontró un registro de finalización para el correo: $correo');
                window.history.back();
              </script>";
    }
}
?>