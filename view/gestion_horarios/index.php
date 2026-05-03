<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Horarios</title>
    <link rel="stylesheet" href="../../CSS/style.css">
</head>
<body>
    <div class="container">
        <h2>Gestión Horarios</h2>
        <main>
            <form action="../../controller/HorarioController.php" method="POST" class="management-form">
                <div class="form-row">
                    <div class="form-group-half">
                        <label for="id_horario">ID HORARIO</label>
                        <select id="id_horario" name="id_horario">
                            <option value="">Seleccionar</option>
                        </select> 
                    </div>
                    <div class="form-group-half">
                        <label for="anio">Año:</label>
                        <input type="number" id="anio" name="anio" placeholder="Ej: 2025"> 
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group-half">
                        <label for="hora_inicio">Hora Inicio:</label>
                        <input type="time" id="hora_inicio" name="hora_inicio"> 
                    </div>
                    <div class="form-group-half">
                        <label for="hora_fin">Hora Fin:</label>
                        <input type="time" id="hora_fin" name="hora_fin"> 
                    </div>
                </div>
                <div class="form-group">
                    <label for="dia_semana">Día de la Semana:</label>
                    <input type="text" id="dia_semana" name="dia_semana" placeholder="Lunes, Martes..."> 
                </div>
                <div class="form-group">
                    <label for="CURSOS_id_curso">Curso (Asignatura):</label>
                    <select id="CURSOS_id_curso" name="CURSOS_id_curso">
                        <!-- Aquí se listan los cursos de la DB -->
                    </select> 
                </div>
                <div class="form-group">
                    <label for="SEDES_id_sede">Sede (Dependencia):</label>
                    <select id="SEDES_id_sede" name="SEDES_id_sede">
                        <!-- Aquí se listan las sedes -->
                    </select> 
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