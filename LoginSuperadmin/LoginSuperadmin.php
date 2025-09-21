<?php
session_start();
require '../ConexionDB.php';

?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Iniciar sesión - Super Administrador</title>
  <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet"/>
  <link rel="stylesheet" href="LoginSuperadmin.css"/>
</head>
<body>
  <div class="container">

   <?php

    if (isset($_SESSION['error_message'])) {
    echo "<div class='alert alert-danger'>" . $_SESSION['error_message'] . "</div>";
    unset($_SESSION['error_message']);  
    }
    ?>

    <h1 id="nombre">Link 2 Shop</h1>
    <h2 class="text-center mb-4">Iniciar sesión [Super Administrador]</h2>

    <form id="adminLoginForm"  method="POST" action="Procesar_LoginSuperadmin.php" onsubmit="return validarAdminLogin()">
      <div class="form-group">
        <input type="text" class="form-control" id="adminUsername" name="adminUsername" placeholder="Correo electrónico o nombre de usuario"
        value="<?php echo isset($_COOKIE['adminUsername']) ? $_COOKIE['adminUsername'] : ''; ?>">
        <i class="bi bi-person-fill"></i>
      </div>

      <div class="form-group">
        <input type="password" class="form-control" id="adminPassword" name="adminPassword" placeholder="Contraseña"
        value="<?php echo isset($_COOKIE['adminPassword']) ? $_COOKIE['adminPassword'] : ''; ?>">
        <i class="bi bi-lock-fill"></i>
      </div>

      <div class="form-check">
        <input type="checkbox" class="form-check-input" id="adminRememberMe" name="adminRememberMe" value="admin">
        <label class="form-check-label" for="adminRememberMe">Recordar</label>
      </div>

      <button type="submit" class="btn-login">Ingresar</button>
    </form>
  </div>

  <footer>
    © 2025, Link 2 Shop
  </footer>

    <script>
        function validarAdminLogin(event) {
            const usuarioORemail = document.querySelector('input[name="adminUsername"]').value;
            const contrasena = document.querySelector('input[name="adminPassword"]').value;

            if(!usuarioORemail.trim()) {
                alert("Ingrese su nombre de usuario o correo electrónico.")
                event.preventDefault();
                return;
            }

            if(!contrasena.trim()) {
                alert("Ingrese su contraseña.");
                event.preventDefault();
                return;
            }
        }
    </script>
</body>
</html>