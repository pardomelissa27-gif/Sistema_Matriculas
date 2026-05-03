<main class="content">
    <h2>Oferta Académica</h2>
    <p>Consulta los cursos disponibles actualmente en la institución.</p>

    <table class="courses-table">
        <thead>
            <tr>
                <th>Nombre del Curso</th>
                <th>Descripción</th>
                <th>Duración</th>
                <th>Cupos</th>
                <th>Categoría</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($cursos)): ?>
                <?php foreach($cursos as $c): ?>
                <tr>
                    <td><?php echo $c['nombre_curso']; ?></td>
                    <td><?php echo $c['descripcion']; ?></td>
                    <td><?php echo $c['duracion']; ?></td>
                    <td><?php echo $c['cupos']; ?></td>
                    <td><?php echo $c['categoria']; ?></td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="5">No hay cursos disponibles actualmente.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="submenu-container" style="margin-top: 30px;">
        <a href="gestion_horarios.php" class="btn">Gestión Horarios</a>
        <a href="gestion_cursos.php" class="btn">Gestión de Cursos</a>
        <a href="../gestion_estudiantes/index.php" class="btn">Gestión Estudiantes</a>
    </div>
</main>