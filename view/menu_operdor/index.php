<?php
session_start();
// Seguridad: Si no hay sesión o el rol no es operador, redirigir al login
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'operador') {
    header("Location: ../index.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Menú Operador - Mañana Será Más Bonito</title>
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
      <h2>Panel del Operador: <?php echo $_SESSION['nombre_completo']; ?> 👩‍💻</h2>
      <p>Seleccione el módulo de gestión que desea administrar:</p>

      <div class="menu-buttons">
        <a href="oferta_academica.php" class="btn">Gestión Oferta Académica</a>
        <a href="gestion_horarios.php" class="btn">Gestión Horarios</a>
        <a href="gestion_cursos.php" class="btn">Gestión Cursos</a>
        <a href="gestion_estudiantes/index.php" class="btn">Gestión Estudiantes</a>
        <a href="gestion_matriculas.php" class="btn">Gestión Matrículas</a>
        <a href="reportes.php" class="btn">Generar Reportes</a>
        <a href="admin/gestion_usuarios.php" class="btn">Gestión de Usuarios</a>
      </div>
    </section>

    <div class="logout">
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