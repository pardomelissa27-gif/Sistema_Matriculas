<?php 
require_once "../../controller/notificacionesController.php"; 
// El controlador llenaría la variable $alertas
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Notificaciones - Institución Educativa Mañana Será Más Bonito</title>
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
        <li><a href="../index.html" >Inicio</a></li>
        <li><a href="admin.html">Usuarios</a></li>
        <li><a href="oferta_academica.html"class="active">Oferta Académica</a></li>

        <li class="submenu">
          <a href="#">Matrículas ▾</a>
           <ul>
            <li><a href="gestion_matriculas.html">Gestión de Matrículas</a></li>
            <li><a href="matriculas.html"> Registro de Matrículas</a></li>
             </ul>
          </li>

        <li><a href="reportes.html">Reportes</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <section class="content">
      <h2>Centro de Notificaciones</h2>
      <p>Avisos personalizados para su cuenta académica.</p>

      <div class="notifications">
        <?php if(empty($notificaciones)): ?>
          <p>No tienes notificaciones nuevas.</p>
        <?php else: ?>
          <?php foreach($notificaciones as $n): ?>
            <article class="notification <?= htmlspecialchars($n['tipo']) ?>"> 
              <h3><?= htmlspecialchars($n['titulo']) ?></h3>
              <p><?= htmlspecialchars($n['mensaje']) ?></p>
              <span class="date"><?= date("d/m/Y", strtotime($n['fecha'])) ?></span>
            </article>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </section>
  </main>
  <footer>
    <p>
      Evidencia GA6-220501096-AA4-EV03 – Diseño Frontend<br>
      Institución Educativa <strong>Mañana Será Más Bonito</strong>
    </p>
  </footer>

</body>
</html>