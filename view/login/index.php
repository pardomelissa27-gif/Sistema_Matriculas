<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Estudiantes - IE Mañana Será Más Bonito</title>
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
        <section class="form login-form">
            <h2>Portal del Estudiante</h2>
            <?php if(isset($_GET['error'])): ?>
                <p style="color: red; text-align: center;">Credenciales de estudiante inválidas.</p>
            <?php endif; ?>

            <form action="../../controller/authController.php?rol=estudiante" method="post">
                <div class="form-group">
                    <label for="usuario">Número de Documento / E-mail *</label>
                    <input type="text" id="usuario" name="usuario" required>
                </div>
                <div class="form-group">
                    <label for="password">Contraseña *</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn">Ingresar</button>
                </div>
                <div class="links-bottom">
                    <a href="../gestion_estudiantes/index.php" class="link-muted">¿No tienes cuenta? Regístrate aquí</a>
                </div>
            </form>
        </section>
    </main>
</body>
</html>