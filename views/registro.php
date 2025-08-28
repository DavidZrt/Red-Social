<?php
$mensaje = $_SESSION['error'] ?? '';
unset($_SESSION['error']);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registro</title>
  <!-- Materialize CSS -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
  <style>
    .container-form {
      margin-top: 50px;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0px 0px 10px #ccc;
    }
  </style>
</head>
<body class="grey lighten-4">

  <div class="container">
    <div class="row">
      <div class="col s12 m8 offset-m2 l6 offset-l3">
        <div class="card container-form white">
          <h5 class="center-align">Registro de Usuario</h5>

          <?php if ($mensaje): ?>
            <div class="card-panel red lighten-2 white-text">
              <?= htmlspecialchars($mensaje) ?>
            </div>
          <?php endif; ?>

          <form action="index.php?controlador=usuario&accion=registrar" method="POST">
            <div class="input-field">
              <input type="text" id="nombre" name="nombre" required>
              <label for="nombre">Nombre</label>
            </div>

            <div class="input-field">
              <input type="email" id="correo" name="correo" required>
              <label for="correo">Correo electrónico</label>
            </div>

            <div class="input-field">
              <input type="password" id="contrasena" name="contrasena" required>
              <label for="contrasena">Contraseña</label>
            </div>

            <div class="input-field center-align">
              <button type="submit" name="registro" class="btn green">Registrarse</button>
            </div>
          </form>

          <div class="center-align">
            <a href="index.php?controlador=usuario&accion=login">¿Ya tienes cuenta? Inicia sesión</a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Materialize JS -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
</body>
</html>