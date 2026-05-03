<?php
require_once "../model/usuarioModel.php";

<?php
// En este caso podrías usar el mismo modelo de Usuarios que ya tengas
// pero aquí definimos la lógica de recepción
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);

    if (!empty($email)) {
        // Aquí iría la consulta SQL: SELECT * FROM usuarios WHERE correo = ?
        // Si existe, se genera un token y se envía por mail.
        
        echo "<script>
                alert('Se ha enviado un enlace de recuperación al correo: $email');
                window.location.href = '../view/login/login.php';
              </script>";
    } else {
        echo "<script>alert('Por favor ingrese un correo válido.'); window.history.back();</script>";
    }
}
?>