<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Recuperar Contraseña - Mañana Será Más Bonito</title>
  <link rel="stylesheet" href="../CSS/style.css">
</head>
<body>
  <header>
    <div class="logo-container">
      <img src="../IMG/escudo.png" alt="Escudo Institucional" class="logo">
      <h1>Institución Educativa<br><span>Mañana Será Más Bonito</span></h1>
    </div>
  </header>

  <main>
    <section class="form-container">
      <h2>Recuperar Contraseña 🔒</h2>
      <p>Ingresa tu dirección de correo electrónico registrada.</p>

      <form action="../../controller/recuperarController.php" method="POST">
        <div class="form-group">
          <label for="email">Correo Electrónico *</label>
          <input type="email" id="email" name="email" placeholder="tu@correo.com" required>
        </div>

        <div class="form-actions">
          <button type="submit" class="btn">Enviar Enlace</button>
        </div>
      </form>

      <div class="links-bottom">
        <a href="login.php" class="link-muted">Volver al Inicio de Sesión</a>
      </div>
    </section>
  </main>
  <footer>
    <p>
      Evidencia GA6-220501096-AA4-EV03 <br>
      Institución Educativa <strong>Mañana Será Más Bonito</strong>
    </p>

  </footer>

  <script>
    document.getElementById("recuperarForm").addEventListener("submit", function(e) {
      e.preventDefault();
      const email = document.getElementById("email").value.trim();

      if (!email) {
        alert("Por favor, ingresa tu correo electrónico.");
        return;
      }

      // Simulación del proceso de recuperación
      alert(`Se ha enviado un enlace de recuperación al correo: ${email}`);
      window.location.href = "login.html";
    });
  </script>
</body>
</html>

