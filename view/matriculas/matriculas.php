<?php
// 1. IMPORTAR EL MODELO PARA ACCEDER A LAS FUNCIONES DE DATOS
require_once "../../config.php"; 
require_once "../../model/matriculasModel.php";

// 2. PREPARAR LOS DATOS PARA LOS SELECTS DEL FORMULARIO
$res_periodos = obtenerPeriodos();
$res_estudiantes = obtenerEstudiantes();
$res_cursos = obtenerCursos();
$res_operarios = obtenerOperarios();

// 3. PREPARAR LOS DATOS PARA LA TABLA (CON BÚSQUEDA)
$busqueda = $_GET['busqueda'] ?? "";
$resultado_tabla = obtenerMatriculas($busqueda);
?>


<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Matrículas - Institución Educativa Mañana Será Más Bonito</title>
  <link rel="stylesheet" href="../../css/style.css">
</head>
<body>

  <header>
    <div class="logo-container">
      <img src="../../img/escudo.png" alt="Escudo Institucional" class="logo">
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
            <li><a href="matriculas.php" class="active"> Registro de Matrículas</a></li>
           </ul>
        </li>
        <li><a href="reportes.html">Reportes</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <section class="content form-section">
      <h2>Registro de Matrículas</h2>
      <p>Permite realizar la matrícula de estudiantes en los cursos activos del periodo vigente.</p>
<?php if (isset($_GET['msg'])): ?>
    <div style="padding: 15px; margin-bottom: 20px; border: 1px solid transparent; border-radius: 4px; 
                color: #155724; background-color: #d4edda; border-color: #c3e6cb;">
        <?php 
            if ($_GET['msg'] == 'success') echo "¡Matrícula registrada con éxito!";
            if ($_GET['msg'] == 'updated') echo "¡Matrícula actualizada correctamente!";
            if ($_GET['msg'] == 'deleted') echo "¡Matrícula eliminada satisfactoriamente!";
        ?>
    </div>
<?php endif; ?>
      <form class="form" method="POST" action="../../controller/matriculasController.php?accion=guardar">
        <div class="form-group">
          <label for="periodo">Periodo Académico:</label>
          <select id="periodo" name="periodo" required>
            <option value="">Seleccione...</option>
            <?php while($p = mysqli_fetch_assoc($res_periodos)): ?>
                <option value="<?php echo $p['id_gestion_matriculas']; ?>"><?php echo $p['periodo']; ?></option>
            <?php endwhile; ?>
          </select>
        </div>

        <div class="form-group">
          <label for="estudiante">Estudiante:</label>
          <select id="estudiante" name="estudiante" required>
            <option value="">Seleccione...</option>
            <?php while($e = mysqli_fetch_assoc($res_estudiantes)): ?>
                <option value="<?php echo $e['id_estudiante']; ?>"><?php echo $e['nombres'] . " " . $e['apellidos']; ?></option>
            <?php endwhile; ?>
          </select>
        </div>

        <div class="form-group">
          <label for="curso">Curso:</label>
          <select id="curso" name="curso" required>
            <option value="">Seleccione un curso...</option>
            <?php while($c = mysqli_fetch_assoc($res_cursos)): ?>
                <option value="<?php echo $c['id_curso']; ?>"><?php echo $c['nombre']; ?></option>
            <?php endwhile; ?>
          </select>
        </div>

        <div class="form-group">
          <label for="operario">Operario Académico:</label>
          <select id="operario" name="operario" required>
            <option value="">Seleccione...</option>
            <?php while($o = mysqli_fetch_assoc($res_operarios)): ?>
                <option value="<?php echo $o['id_operario_academico']; ?>"><?php echo $o['nombres'] . " " . $o['apellidos']; ?></option>
            <?php endwhile; ?>
          </select>
        </div>

        <div class="form-group">
          <label for="fecha">Fecha de Matrícula:</label>
          <input type="date" id="fecha" name="fecha" required>
        </div>

        <div class="form-group">
          <label for="estado">Estado de la Matrícula:</label>
          <select id="estado" name="estado" required>
            <option value="">Seleccione...</option>
            <option value="Activa">Activa</option>
            <option value="Cancelada">Cancelada</option>
          </select>
        </div>

        <div class="action-buttons spaced">
          <button type="submit" class="btn btn-action">Registrar Matrícula</button>
        </div>
      </form>

      <hr>

      <section class="search-section">
          <form method="GET" action="matriculas.php" class="form-inline">
              <input type="text" name="busqueda" placeholder="Buscar..." value="<?php echo $busqueda; ?>" class="form-control">
              <button type="submit" class="btn btn-action">🔍 Consultar</button>
          </form>
      </section>

      <table class="report-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Estudiante</th>
                <th>Curso</th>
                <th>Periodo</th>
                <th>Operario</th>
                <th>Fecha</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if($resultado_tabla && mysqli_num_rows($resultado_tabla) > 0): ?>
                <?php while($fila = mysqli_fetch_assoc($resultado_tabla)): ?>
                <tr>
                    <td><?php echo $fila['id_matricula']; ?></td>
                    <td><?php echo $fila['nombre_estudiante']; ?></td>
                    <td><?php echo $fila['nombre_curso']; ?></td>
                    <td><?php echo $fila['periodo']; ?></td>
                    <td><?php echo $fila['nombre_operario']; ?></td>
                    <td><?php echo $fila['fecha_matricula']; ?></td>
                    <td><?php echo $fila['estado_matricula']; ?></td>
                    <td>
                        <a href="editar.php?id=<?php echo $fila['id_matricula']; ?>" title="Editar">📝</a>
                        <a href="../../controller/matriculasController.php?accion=eliminar&id=<?php echo $fila['id_matricula']; ?>" 
                           onclick="return confirm('¿Eliminar matrícula?')" title="Eliminar">🗑️</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="8" style="text-align:center;">No hay registros.</td></tr>
            <?php endif; ?>
        </tbody>
      </table>

      <div style="margin-top: 20px;">
          <a href="../index.php" class="btn btn-secondary">IR AL MENÚ PRINCIPAL</a>
      </div>
    </section>  
  </main>

  <footer>
    <p>Evidencia GA6-220501096-AA4-EV03 <br> Institución Educativa <strong>Mañana Será Más Bonito</strong></p>
  </footer>

</body>
</html>