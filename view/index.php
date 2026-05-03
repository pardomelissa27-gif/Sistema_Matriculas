<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inicio - Sistema de Matrículas | Institución Educativa Mañana Será Más Bonito</title>
  <!-- Eliminamos el ../ porque el index está en la raíz -->
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <header>
    <div class="logo-container">
      <!-- Ruta corregida a la carpeta img desde la raíz -->
      <img src="img/escudo.png" alt="Escudo Institucional" class="logo">
      <h1>Institución Educativa<br><span>Mañana Será Más Bonito</span></h1>
    </div>
    <nav>
      <ul>
        <!-- El enlace a sí mismo debe ser index.php -->
        <li><a href="index.php" class="active">Inicio</a></li>
        
        <!-- Sugerencia: Si ya convertiste admin a PHP, cámbialo aquí también -->
        <li><a href="view/admin/admin.php">Usuarios</a></li>
        <li><a href="view/oferta/oferta_academica.php">Oferta Académica</a></li>

        <li class="submenu">
          <a href="#">Matrículas ▾</a>
           <ul>
            <!-- Rutas actualizadas a la estructura de carpetas view/ -->
            <li><a href="view/gestion_matriculas/index.php">Gestión de Matrículas</a></li>
            <li><a href="view/matriculas/registro.php"> Registro de Matrículas</a></li>
          </ul>
        </li>

        <li><a href="view/reportes/certificados.php">Reportes</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <section class="hero">
      <h2>Sistema de Matrículas Académicas</h2>
      <p>
        Bienvenido al sistema de matrículas de la <strong>Institución Educativa Mañana Será Más Bonito</strong>.
        Este sistema permite la gestión integral de cursos, estudiantes, matrículas y reportes institucionales.
      </p>
      <!-- Ruta al login corregida -->
      <a href="view/login/login.php" class="btn">Acceder al Sistema</a>
    </section>

    <section class="features">
      <article>
        <h3>📘 Gestión Académica</h3>
        <p>Defina periodos, departamentos, planes de estudio y cursos activos.</p>
      </article>
      <article>
        <h3>👩‍🎓 Estudiantes</h3>
        <p>Administre los registros de los estudiantes y sus datos académicos.</p>
      </article>
      <article>
        <h3>🧾 Matrículas</h3>
        <p>Registre y gestione inscripciones, horarios y certificados de cursos.</p>
      </article>
    </section>
  </main>

  <footer>
    <p>
      Evidencia GA6-220501096-AA4-EV03 <br>
      Institución Educativa <strong>Mañana Será Más Bonito</strong>
    </p>
  </footer>

</body>
</html>