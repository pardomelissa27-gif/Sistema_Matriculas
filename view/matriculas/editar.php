<?php
// 1. IMPORTAR CONFIGURACIÓN Y MODELO
require_once "../../config.php"; 
require_once "../../model/matriculasModel.php";

// 2. OBTENER DATOS USANDO EL MODELO
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $datos = obtenerMatriculaPorId($id);
  
// Si el ID no existe en la BD, regresamos
    if (!$datos) {
        header("Location: matriculas.php");
        exit();
    }
} else {
    header("Location: matriculas.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Matrícula</title>
    <link rel="stylesheet" href="../../css/style.css"> 
</head>
<body>
    <main class="content form-section">
        <h2>Editar Registro #<?php echo htmlspecialchars($id); ?></h2>
        
        <form method="POST" action="../../controller/matriculasController.php?accion=actualizar" class="form">
            
            <input type="hidden" name="id" value="<?php echo $id; ?>">

            <div class="form-group">
                <label>Fecha de Matrícula:</label>
                <input type="date" name="fecha" value="<?php echo $datos['fecha_matricula']; ?>" required>
            </div>

            <div class="form-group">
                <label>Estado de la Matrícula:</label>
                <select name="estado" required>
                    <option value="Activa" <?php if($datos['estado_matricula'] == "Activa") echo "selected"; ?>>Activa</option>
                    <option value="Cancelada" <?php if($datos['estado_matricula'] == "Cancelada") echo "selected"; ?>>Cancelada</option>
                </select>
            </div>

            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <input type="hidden" name="periodo" value="<?php echo $datos['GESTION_MATRICULAS_id_gestion_matriculas']; ?>">
            <input type="hidden" name="estudiante" value="<?php echo $datos['ESTUDIANTES_id_estudiante']; ?>">
            <input type="hidden" name="curso" value="<?php echo $datos['CURSOS_id_curso']; ?>">
            <input type="hidden" name="operario" value="<?php echo $datos['OPERARIO_ACADEMICO_id_operario_academico']; ?>">

            <div class="action-buttons">
                <button type="submit" class="btn btn-action">Guardar Cambios</button>
                <a href="matriculas.php" class="btn btn-secondary" style="text-decoration: none; margin-left: 10px;">Cancelar</a>
            </div>
        </form>
    </main>
</body>
</html>