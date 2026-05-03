<?php require_once "../../controller/gestionMatriculasController.php"; ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestión Académica - Institución Educativa Mañana Será Más Bonito</title>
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
            <li><a href="gestion_matriculas.html"class="active">Gestión de Matrículas</a></li>
            <li><a href="matriculas.html"> Registro de Matrículas</a></li>
             </ul>
          </li>

        <li><a href="reportes.html">Reportes</a></li>
      </ul>
    </nav>
  </header>

  <main>
   <!-- SECCIÓN PERIODOS -->
    <section class="content form-section">
      <h2>Gestión de Matrículas (Periodos Académicos)</h2>
      <form class="form" method="POST">
        <div class="form-group">
          <label>Periodo:</label>
          <input type="text" name="periodo" placeholder="Ej. 2025-I" required>
        </div>
        <div class="form-group">
          <label>Fecha de inicio:</label>
          <input type="date" name="fecha-inicio" required>
        </div>
        <div class="form-group">
          <label>Fecha de finalización:</label>
          <input type="date" name="fecha-fin" required>
        </div>

        <table class="report-table">
          <thead>
            <tr><th>ID</th><th>Periodo</th><th>Inicio</th><th>Fin</th></tr>
          </thead>
          <tbody>
            <?php foreach($periodos as $p): ?>
              <tr>
                <td><?= $p['id'] ?></td>
                <td><?= $p['periodo'] ?></td>
                <td><?= $p['fecha_inicio'] ?></td>
                <td><?= $p['fecha_fin'] ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>

        <div class="action-buttons spaced">
          <button type="submit" name="btn-periodo" class="btn btn-action">Registrar Periodo</button>
          <button type="button" class="btn btn-action">Consultar</button>
        </div>
      </form>
    </section>

    <!-- SECCIÓN DEPARTAMENTOS -->
    <section class="content form-section">
      <h2>Departamentos Académicos</h2>
      <form class="form" method="POST">
        <div class="form-group">
          <label>Nombre del Departamento:</label>
          <input type="text" name="nombre-departamento" required>
        </div>
        <div class="form-group">
          <label>Descripción:</label>
          <textarea name="descripcion-departamento" rows="3" required></textarea>
        </div>

        <table class="report-table">
          <thead>
            <tr><th>ID</th><th>Nombre</th><th>Descripción</th></tr>
          </thead>
          <tbody>
            <?php foreach($deptos as $d): ?>
              <tr>
                <td><?= $d['id'] ?></td>
                <td><?= $d['nombre'] ?></td>
                <td><?= $d['descripcion'] ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>

        <div class="action-buttons spaced">
          <button type="submit" name="btn-depto" class="btn btn-action">Guardar</button>
          <button type="button" class="btn btn-action">Consultar</button>
        </div>
      </form>
    </section>

    <!-- SECCIÓN PLANES -->
    <section class="content form-section">
      <h2>Planes de Estudio</h2>
      <form class="form" method="POST">
        <div class="form-group">
          <label>Nombre del Plan:</label>
          <input type="text" name="nombre-plan" required>
        </div>
        <div class="form-group">
          <label>Año de vigencia:</label>
          <input type="number" name="anio" required>
        </div>
        <div class="form-group">
          <label>Descripción:</label>
          <textarea name="descripcion-plan" rows="3" required></textarea>
        </div>

        <table class="report-table">
          <thead>
            <tr><th>ID</th><th>Nombre</th><th>Año</th><th>Descripción</th></tr>
          </thead>
          <tbody>
            <?php foreach($planes as $pl): ?>
              <tr>
                <td><?= $pl['id'] ?></td>
                <td><?= $pl['nombre_plan'] ?></td>
                <td><?= $pl['anio'] ?></td>
                <td><?= $pl['descripcion'] ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>

        <div class="action-buttons spaced">
          <button type="submit" name="btn-plan" class="btn btn-action">Registrar Plan</button>
          <button type="button" class="btn btn-action">Consultar</button>
        </div>
      </form>
    </section>

    <a href="../index.html" class="btn btn-secondary">IR AL MENÚ PRINCIPAL</a>
  </main>
  <footer>
    <p>
      Evidencia GA6-220501096-AA4-EV03<br>
      Institución Educativa <strong>Mañana Será Más Bonito</strong>
    </p>
  </footer>

</body>
</html>
