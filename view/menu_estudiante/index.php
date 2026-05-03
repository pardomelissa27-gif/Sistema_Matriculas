<?php
session_start();
// Seguridad: Si no hay sesión o el rol no es estudiante, redirigir al login
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'estudiante') {
    header("Location: ../index.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Menú Estudiante - Mañana Será Más Bonito</title>
  <link rel="stylesheet" href="../CSS/style.css">
</head>
<body>
  <header>
    <div class="logo-container">
      <img src="../IMG/escudo.png" alt="Escudo Institucional" class="logo">
      <h1>Institución Educativa<br><span>Mañana Será Más Bonito</span></h1>
    </div>
  </header>

  <main>
    <section class="menu-container">
      <!-- Mostramos el nombre real del estudiante guardado en la sesión -->
      <h2>Bienvenido(a), <?php echo $_SESSION['nombre_completo']; ?> 🎓</h2>
      <p>Seleccione la opción que desea realizar:</p>

      <div class="menu-buttons">
        <a href="ofertaacademica.php" class="btn">Ver Oferta Académica</a>
        <a href="matriculas.php" class="btn">Registrar Matrícula</a>
        <a href="gestion_estudiantes/index.php" class="btn">Mi Perfil</a>
        <a href="certificados.php" class="btn">Descargar Certificados</a>
      </div>
    </section>

    <div class="logout">
      <!-- Apuntamos a un archivo de cierre de sesión seguro -->
      <a href="../controller/logout.php" class="btn btn-secondary">Cerrar Sesión</a>
    </div>
  </main>

  <footer>
    <p>
      Evidencia GA6-220501096-AA4-EV03 <br>
      Institución Educativa <strong>Mañana Será Más Bonito</strong>
    </p>
  </footer>
</body>
</html>