<?php
$mensaje = $_SESSION['error'] ?? '';
unset($_SESSION['error']);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Iniciar Sesión</title>
  <!-- Materialize CSS -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
  <style>
    .container-form {
      margin-top: 100px;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0px 0px 10px #ccc;
    }
  </style>
</head>
<body class="grey lighten-4">

  <div class="container">
    <div class="row">
      <div class="col s12 m6 offset-m3">
        <div class="card container-form white">
          <h5 class="center-align">Iniciar Sesión</h5>

          <?php if ($mensaje): ?>
            <div class="card-panel red lighten-2 white-text">
              <?= htmlspecialchars($mensaje) ?>
            </div>
          <?php endif; ?>

          <form action="index.php?controlador=usuario&accion=login" method="POST">
            <div class="input-field">
              <input type="email" id="correo" name="correo" required>
              <label for="correo">Correo</label>
            </div>

            <div class="input-field">
              <input type="password" id="contrasena" name="contrasena" required>
              <label for="contrasena">Contraseña</label>
            </div>

            <div class="input-field center-align">
              <button type="submit" name="login" class="btn blue">Ingresar</button>
            </div>
          </form>

          <div class="center-align">
            <a href="index.php?view=registro">¿No tienes cuenta? Regístrate</a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Materialize JS -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
</body>
</html>
