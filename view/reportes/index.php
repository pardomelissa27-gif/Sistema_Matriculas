<main class="container mt-4">
    <section class="reportes-container card p-4 mb-4">
        <h2 class="mb-4 text-center">Generación de Reportes</h2>

        <form action="../../controller/ReporteController.php" method="GET" class="form-reportes">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="curso" class="form-label">Curso:</label>
                    <select id="curso" name="curso" class="form-select">
                        <option value="">Todos</option>
                        <!-- Opciones dinámicas -->
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label for="desde" class="form-label">Desde:</label>
                    <input type="date" id="desde" name="desde" class="form-control">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="hasta" class="form-label">Hasta:</label>
                    <input type="date" id="hasta" name="hasta" class="form-control">
                </div>
            </div>

            <div class="form-actions d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                <button type="submit" name="accion" value="generar" class="btn btn-primary">Generar Reporte</button>
                <button type="submit" name="accion" value="pdf" class="btn btn-info">Exportar PDF</button>
                <button type="submit" name="accion" value="excel" class="btn btn-success">Exportar Excel</button>
                <button type="reset" class="btn btn-warning">Limpiar</button>
            </div>
        </form>
    </section>

    <!-- Tabla de resultados (se llena tras procesar el formulario) -->
    <section class="report-results card p-4">
        <h3>Resultados del Reporte</h3>
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>Estudiante</th>
                    <th>Curso</th>
                    <th>Fecha Inscripción</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                <!-- Foreach con los resultados del controlador de reportes -->
            </tbody>
        </table>
    </section>
</main>