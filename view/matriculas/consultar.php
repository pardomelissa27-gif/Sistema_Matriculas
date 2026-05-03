<?php 
require_once "../../model/matriculasModel.php"; 
$matriculas = obtenerMatriculas($_GET['busqueda'] ?? "");
?>
<table class="report-table">
    <?php while($fila = mysqli_fetch_assoc($matriculas)): ?>
    <tr>
        <td><?php echo $fila['nombre_estudiante']; ?></td>
        <td>
            <a href="editar.php?id=<?php echo $fila['id_matricula']; ?>">📝</a>
            <a href="../../controller/matriculasController.php?accion=eliminar&id=<?php echo $fila['id_matricula']; ?>">🗑️</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>