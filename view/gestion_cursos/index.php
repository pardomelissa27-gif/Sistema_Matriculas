<?php 
require_once "../../config/config.php"; 
// Aquí podrías cargar la lista de IDs para el select
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Cursos - Mañana Será Más Bonito</title>
    <link rel="stylesheet" href="../../CSS/style.css">
</head>
<body>
    <header>
        <div class="logo-container">
            <img src="../../img/escudo.png" alt="Escudo" class="logo">
            <h1>Institución Educativa<br><span>Mañana Será Más Bonito</span></h1>
        </div>
    </header>

    <div class="container">
        <h2>Gestión Cursos</h2>
        <main>
            <form action="../../controller/CursoController.php" method="POST" class="management-form">
                <div class="form-row">
                    <div class="form-group-half">
                        <label for="id-curso">ID Curso</label>
                        <select id="id-curso" name="id-curso">
                            <option value="">Seleccione...</option>
                            <!-- Carga dinámica desde la DB -->
                        </select>
                    </div>
                    <div class="form-group-half">
                        <label for="nombre-id-curso">Nombre ID Curso</label>
                        <input type="text" id="nombre-id-curso" name="nombre-id-curso" readonly>
                    </div>
                </div>
                <div class="form-group">
                    <label for="nombre-curso">Nombre del Curso:</label>
                    <input type="text" id="nombre-curso" name="nombre-curso" required>
                </div>
                <div class="form-group">
                    <label for="descripcion">Descripción:</label>
                    <textarea id="descripcion" name="descripcion" rows="3"></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group-half">
                        <label for="credito">Crédito:</label>
                        <input type="number" id="credito" name="credito">
                    </div>
                    <div class="form-group-half">
                        <label for="duracion">Duración:</label>
                        <input type="text" id="duracion" name="duracion" placeholder="Ej: 8 semanas">
                    </div>
                </div>

                <div class="action-buttons">
                    <button type="submit" name="accion" value="crear" class="btn btn-action">Crear</button>
                    <button type="submit" name="accion" value="editar" class="btn btn-action">Editar</button>
                    <button type="submit" name="accion" value="eliminar" class="btn btn-action">Eliminar</button>
                    <button type="submit" name="accion" value="consultar" class="btn btn-action">Consultar</button>
                </div>
                <a href="oferta_academica.php" class="btn btn-secondary">Atrás</a>
            </form>
        </main>
    </div>
</body>
</html>