<?php
session_start();
// Seguridad: Solo operarios pueden gestionar otros usuarios
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'operador') {
    header("Location: ../../index.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión Usuarios Operarios - Mañana Será Más Bonito</title>
    <link rel="stylesheet" href="../../CSS/style.css">
</head>
<body>
    <header>
        <div class="logo-container">
            <img src="../../IMG/escudo.png" alt="Escudo Institucional" class="logo">
            <h1>Institución Educativa<br><span>Mañana Será Más Bonito</span></h1>
        </div>
    </header>

    <main>
        <section class="menu-container">
            <h2>Gestión Usuarios Operarios 👩‍💻</h2>
            
            <form action="../../controller/usuariosController.php" method="POST" class="form-gestion">
                
                <div class="form-row">
                    <div class="col">
                        <label>ID de Operario</label>
                        <select name="id-operario">
                            <option value="">Seleccione ID</option>
                            <!-- Se carga dinámicamente -->
                        </select>
                    </div>
                    <div class="col">
                        <label>Nombre ID Operario</label>
                        <input type="text" name="nombre-id" readonly>
                    </div>
                </div>

                <div class="form-row">
                    <div class="col">
                        <label>Tipo de documento</label>
                        <select name="tipo-documento">
                            <option value="CC">Cédula de Ciudadanía</option>
                            <option value="CE">Cédula de Extranjería</option>
                        </select>
                    </div>
                    <div class="col">
                        <label>Número de documento:</label>
                        <input type="text" name="numero-documento" required>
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
                        <label>Correo electrónico:</label>
                        <input type="email" name="correo" required>
                    </div>
                    <div class="col">
                        <label>Teléfono / Celular:</label>
                        <input type="tel" name="telefono">
                    </div>
                </div>

                <div class="form-group">
                    <label>Dirección:</label>
                    <input type="text" name="direccion">
                </div>

                <div class="form-group">
                    <label>Ciudad / Sede:</label>
                    <input type="text" name="ciudad">
                </div>

                <div class="form-group">
                    <label>Usuario/E-mail*</label>
                    <input type="text" name="usuario-email" placeholder="operario.academico" required>
                </div>

                <div class="form-row">
                    <div class="col">
                        <label>Contraseña*</label>
                        <input type="password" name="contrasena" required>
                    </div>
                    <div class="col">
                        <label>Confirmar Contraseña*</label>
                        <input type="password" name="confirmar-contrasena" required>
                    </div>
                </div>

                <div class="menu-buttons" style="margin-top: 20px;">
                    <button type="submit" name="accion" value="registrar" class="btn">Registrar</button>
                    <button type="submit" name="accion" value="editar" class="btn">Editar</button>
                    <button type="submit" name="accion" value="eliminar" class="btn btn-danger">Eliminar</button>
                    <button type="submit" name="accion" value="consultar" class="btn btn-info">Consultar</button>
                </div>
            </form>
        </section>

        <div class="logout">
            <a href="../menu_operador.php" class="btn btn-secondary">IR AL MENÚ PRINCIPAL</a>
        </div>
    </main>

    <footer>
        <p>
            Evidencia GA6-220501096-AA4-EV03 <br>
            Institución Educativa <strong>Mañana Será Más Bonito</strong>
        </p>
    </footer>
</body>
</html>