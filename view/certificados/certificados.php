<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Certificados - Institución Educativa Mañana Será Más Bonito</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>

  <header>
    <div class="logo-container">
      <img src="../img/escudo.png" alt="Escudo Institucional" class="logo">
      <h1>Institución Educativa<br><span>Mañana Será Más Bonito</span></h1>
    </div>
    <nav>
       <ul>
        <li><a href="../index.html">Inicio</a></li>
        <li><a href="admin.html">Usuarios</a></li>
        <li><a href="oferta_academica.html">Oferta Académica</a></li>
        <li class="submenu">
          <a href="#">Matrículas ▾</a>
           <ul>
            <li><a href="gestion_matriculas.html">Gestión de Matrículas</a></li>
            <li><a href="matriculas.html"> Registro de Matrículas</a></li>
          </ul>
        </li>
        <li><a href="reportes.html" class="active">Reportes</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <section class="content form-section">
      <h2>Descarga de Certificados</h2>
      <p>Ingrese los datos solicitados para descargar su certificado de culminación en formato PDF.</p>

      <!-- El ACTION ahora apunta al controlador que creamos -->
      <form class="form" action="../../controller/certificadosController.php" method="POST">
        <div class="form-group">
          <label for="correo">Correo electrónico:</label>
          <input type="email" id="correo" name="correo" placeholder="correo@ejemplo.com" required>
        </div>

        <div class="form-group">
          <label for="curso">Curso completado:</label>
          <select id="curso" name="curso" required>
            <option value="">Seleccione un curso</option>
            <option value="1">Técnicas de Programación</option>
            <option value="2">Diseño de Interfaces Web</option>
            <option value="3">Bases de Datos</option>
            <option value="4">Administración de Redes</option>
          </select>
        </div>

        <div class="form-actions">
          <button type="submit" class="btn">Descargar Certificado</button>
          <button type="reset" class="btn-secondary">Limpiar</button>
        </div>
      </form>

      <p class="note">
        El sistema verificará que haya completado el curso antes de habilitar la descarga del certificado.
      </p>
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