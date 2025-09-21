<?php
session_start();
require '../ConexionDB.php';

if (isset($_SESSION['nombre_usuario'])) {
    header("Location: ../PaginaInicio/PaginaInicio.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usernameOrEmail = trim($_POST['usernameOrEmail']);
    $passwordEntrar = trim($_POST['password']);
    $remember = isset($_POST['remember']);

    if (empty($usernameOrEmail) || empty($passwordEntrar)) {
        echo "Por favor, complete todos los campos.";
        exit;
    }

    $query = "SELECT id, correo, nombre_usuario, contraseña, rol_id, nombre_completo, estado_admin
          FROM usuarios 
          WHERE (nombre_usuario = ? OR correo = ?) LIMIT 1";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $usernameOrEmail, $usernameOrEmail);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if ($passwordEntrar == $user['contraseña']) {
         if ($user['rol_id'] == 2) {
                if ($user['estado_admin'] == 0) {
                    $error_message = "Tu cuenta de administrador está en revisión para ser aprobada o rechazada.";
                } elseif ($user['estado_admin'] == 2) {
                    $error_message = "Tu cuenta de administrador fue rechazada.";
                } elseif ($user['estado_admin'] == 1) {
                    // ADMIN APROBADO
                    $_SESSION['id'] = $user['id'];
                    $_SESSION['nombre_usuario'] = $user['nombre_usuario'];

                    if ($remember) {
                        setcookie("usernameOrEmail", $usernameOrEmail, time() + (86400 * 30), "/"); 
                        setcookie("password", $passwordEntrar, time() + (86400 * 30), "/");
                    } else {
                        setcookie("usernameOrEmail", "", time() - 3600, "/"); 
                        setcookie("password", "", time() - 3600, "/");
                    }

                    header("Location: ../PaginaInicio/PaginaInicio.php");
                    exit;
                } else {
                    $error_message = "Error con el estado de tu cuenta.";
                }
            } else {
                // USER NORMAL (ROL_ID DIFERENTE DE 2)
                $_SESSION['id'] = $user['id'];
                $_SESSION['nombre_usuario'] = $user['nombre_usuario'];

                if ($remember) {
                    setcookie("usernameOrEmail", $usernameOrEmail, time() + (86400 * 30), "/"); 
                    setcookie("password", $passwordEntrar, time() + (86400 * 30), "/");
                } else {
                    setcookie("usernameOrEmail", "", time() - 3600, "/"); 
                    setcookie("password", "", time() - 3600, "/");
                }

                header("Location: ../PaginaInicio/PaginaInicio.php");
                exit;
            }
        } else {
            $error_message = "Contraseña incorrecta.";
        }
    } else {
        $error_message = "Usuario no registrado.";
    }

    $stmt->close();
    $conn->close();
}
?>

<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio de sesión - Link 2 Shop</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="login.css">
     <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</head>

<body>
    <div class="container">
         <?php
        if (!empty($error_message)) {
            echo "<div class='alert alert-danger'>$error_message</div>";
        }
        ?>

        <?php
        if (isset($_GET['registro']) && $_GET['registro'] === 'exitoso') {
            echo "<div class='alert alert-success'>¡Registro exitoso!</div>";
        }
        ?>
        
        <h1 id="nombre">Link 2 Shop</h1>
        <h2 class="text-center mb-4">Iniciar sesión</h2>

        <form id="loginForm"  method="POST" action="login.php" onsubmit="validarLogin(event)">

            <div class="form-group">
                <input type="text" class="form-control" id="usernameOrEmail" name="usernameOrEmail" placeholder="Nombre de usuario o correo electrónico" 
                value="<?php echo isset($_COOKIE['usernameOrEmail']) ? $_COOKIE['usernameOrEmail'] : ''; ?>">
                <i class="bi bi-person-fill"></i>
            </div>

            <div class="form-group">
                <input type="password" class="form-control" id="password" name="password"  placeholder="Contraseña" 
                value="<?php echo isset($_COOKIE['password']) ? $_COOKIE['password'] : ''; ?>">
                <i class="bi bi-lock-fill"></i>
            </div>

            <div class="form-check">
                <input type="checkbox" class="form-check-input" id="remember" name="remember" value="usuario">
                <label class="form-check-label" for="remember"> Recordar</label>
            </div>

            <button type="submit" class="btn-login">Ingresar</button>
        </form>

        <hr>

        <div class="link-registro">
            <p>
                <a href="..//Registro/Registro.php">Crea tu cuenta</a>
            </p>
        </div>
    </div>

    <footer>
        © 2025, Link 2 Shop
    </footer>

    <script>
        function validarLogin(event) {
            const usuarioORemail = document.querySelector('input[name="usernameOrEmail"]').value;
            const contrasena = document.querySelector('input[name="password"]').value;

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