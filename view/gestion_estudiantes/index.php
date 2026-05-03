<?php
session_start();
// Validación de sesión para seguridad
if (!isset($_SESSION['id_usuario'])) {
    header("Location: ../../index.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Estudiantes - Mañana Será Más Bonito</title>
    <link rel="stylesheet" href="../../CSS/style.css">
</head>
<body>
    <header>
        <h1>Gestión de Estudiantes</h1>
    </header>

    <main>
        <section class="form-container">
            <!-- El formulario envía los datos al controlador que creamos antes -->
            <form action="../../controller/estudiantesController.php" method="POST">
                
                <div class="form-group">
                    <label>Seleccionar Estudiante (Para Editar/Eliminar):</label>
                    <select name="id_estudiante">
                        <option value="">-- Seleccione un estudiante --</option>
                        <!-- Aquí se cargarían los IDs desde el Modelo más adelante -->
                    </select>
                </div>

                <div class="form-row">
                    <div class="col">
                        <label>Tipo de Documento:</label>
                        <select name="TIPO_DOCUMENTO_id_tipo_documento" required>
                            <option value="1">Cédula de Ciudadanía</option>
                            <option value="2">Tarjeta de Identidad</option>
                        </select>
                    </div>
                    <div class="col">
                        <label>Número de Documento:</label>
                        <input type="text" name="numero_documento" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="col">
                        <label>Nombres:</label>
                        <input type="text" name="nombres" required>
                    </div>
                    <div class="col">
                        <label>Apellidos:</label>
                        <input type="text" name="apellidos" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="col">
                        <label>Fecha de Nacimiento:</label>
                        <input type="date" name="fecha_nacimiento" required>
                    </div>
                    <div class="col">
                        <label>Género:</label>
                        <select name="genero" required>
                            <option value="M">Masculino</option>
                            <option value="F">Femenino</option>
                            <option value="O">Otro</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label>Correo Electrónico:</label>
                    <input type="email" name="correo" required>
                </div>

                <div class="form-row">
                    <div class="col">
                        <label>Ciudad:</label>
                        <select name="CIUDADES_id_ciudad" required>
                            <option value="1">Valledupar</option>
                            <!-- Más ciudades -->
                        </select>
                    </div>
                    <div class="col">
                        <label>Sede:</label>
                        <select name="SEDES_id_sede" required>
                            <option value="1">Sede Principal</option>
                        </select>
                    </div>
                </div>

                <div class="form-group" style="background: #f4f4f4; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
                    <label><strong>Búsqueda por Documento:</strong></label>
                    <input type="text" name="doc_consulta" placeholder="Ingrese el número para buscar...">
                </div>

                <div class="button-group">
                    <button type="submit" name="accion" value="crear" class="btn">Crear</button>
                    <button type="submit" name="accion" value="editar" class="btn">Editar</button>
                    <button type="submit" name="accion" value="eliminar" class="btn btn-danger" onclick="return confirm('¿Está seguro de eliminar este registro?')">Eliminar</button>
                    <button type="submit" name="accion" value="consultar" class="btn btn-info">Consultar</button>
                </div>
            </form>
        </section>

        <div class="back-link">
            <a href="../menu_operador.php" class="btn-secondary">Volver al Menú</a>
        </div>
    </main>
</body>
</html>