<?php
session_start();

require '../ConexionDB.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $passwordRegistro = trim($_POST['password']);
    $user = trim($_POST['username']);
    $role = trim($_POST['role']);
    $fullname = trim($_POST['fullName']);
    $gender = trim($_POST['gender']);
    $dob = trim($_POST['dob']);
 
    // GUARDAR LA FOTO DE PERFIL
    $image = $_FILES['profile_image']['tmp_name'];

    if ($image) {
        $imageBlob = file_get_contents($image);
    } else {
        echo "Por favor, selecciona una imagen de perfil.";
        exit;
    }

    // EXISTE EL CORREO O USER
    $checkQuery = "SELECT * FROM usuarios WHERE correo = ? OR nombre_usuario = ?";
    $checkStmt = $conn->prepare($checkQuery);
    $checkStmt->bind_param("ss", $email, $user);
    $checkStmt->execute();
    $result = $checkStmt->get_result();

    if ($result->num_rows > 0) {
        echo "El correo electrónico o el nombre de usuario ya están registrados.";
        $checkStmt->close();
        $conn->close();
        exit;
    }
    $checkStmt->close();

    // VALORES DE LOS SEXOS
    if ($gender == 'male') {
        $gender = 1;
    } else {
        $gender = 2;
    }

    // ROL DE USUARIO
    if ($role == 'admin') {
        $role = 2;
    } else if ($role == 'userComprador') {
        $role = 4;
    } else {
        $role = 3;
    }
    
    // ESTADO DEL ADMINISTRADOR
    if ($role == 2) {
         $estadoAdmin = 0; // Pendiente de aprobación
    } else {
         $estadoAdmin = null; // No aplica para usuarios normales
    }

    // INSERTAR NUEVO USUARIO
    $query = "INSERT INTO usuarios (
    correo, nombre_usuario, contraseña, rol_id, avatar, nombre_completo, fecha_nacimiento, sexo, estadoperfil, estado_admin) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, TRUE, ?)";

    $stmt = $conn->prepare($query);
    $stmt->bind_param("sssissssi", $email, $user, $passwordRegistro, $role, $imageBlob, $fullname, $dob, $gender, $estadoAdmin);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        header("Location: ../Login/Login.php?registro=exitoso");
        exit;
    } else {
          echo "Hubo un error al registrar el usuario.";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Link 2 Shop</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="Registro.css">
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
    <h1>
        <p>Link 2 Shop</p>
    </h1>
    
    <div class="container">
         <?php
        if (!empty($error_message)) {
            echo "<div class='alert alert-error'>$error_message</div>";
        }
        ?>

        <form id="registroForm" method="POST" class="border p-4" action="Registro.php" enctype="multipart/form-data"  onsubmit="validarRegistro(event)">
            
            <div class="form-group">
                <input type="email" class="form-control" id="email" name="email" placeholder="Correo electrónico" required>
            </div>

            <div class="form-group">
                <input type="text" class="form-control" id="username" name="username" minlength="3" placeholder="Nombre de usuario" required>
            </div>

            <div class="form-group">
                <input type="password" class="form-control" id="password" name="password" placeholder="Contraseña" required>
            </div>

            <div class="form-group">
                <label for="role">Rol de usuario:</label>
                <select class="form-control" id="role" name="role" required>
                    <option value="">Seleccione un rol:</option>
                    <option value="admin">Administrador</option>
                    <option value="userComprador">Cliente</option>
                    <option value="userVendedor">Vendedor</option>
                </select>
            </div>

            <div class="form-group">
                <label for="profile_image">Foto de perfil:</label>
                <input type="file" name="profile_image" id="profile_image" accept="image/*" required>
            </div>

            <div class="form-group">
                <input type="text" class="form-control" id="fullName" name="fullName" placeholder="Nombre completo" required>
            </div>

            <div class="form-group" >
                <label for="dob">Fecha de nacimiento:</label>
                <input type="date" class="form-control" id="dob" name="dob" required>
            </div>

            <div class="form-group">
                <label for="gender">Sexo:</label>
                <select class="form-control" id="gender" name="gender" required>
                    <option value="">Selecciona tu sexo:</option>
                    <option value="male">Masculino</option>
                    <option value="female">Femenino</option>
                </select>
            </div>

            <button type="submit" class="btn-registro" name="CrearUsuario">Crear cuenta</button>

            <div class="login">
            <p>¿Ya tienes una cuenta? 
                <a href="../Login/Login.php">Iniciar sesión
                         <i class="bi bi-arrow-right-short"></i>
                </a>
            </p>
        </div>

        </form> 

        <div class="imagen">
            <a href="Registro.php">
                <img src="../link2shop.png" alt="Logo">
            </a>
        </div>
    
    </div>

     <footer>
        © 2025, Link 2 Shop
    </footer>

    <script>
        function validarRegistro(event) {
            const correoElectronico = document.querySelector('input[name="email"]').value;
            const nombreUser = document.querySelector('input[name="username"]').value.trim();
            const contrasena = document.querySelector('input[name="password"]').value;
            const nombreCompleto = document.querySelector('input[name="fullName"]').value;
            const fechaNacimiento = document.querySelector('input[name="dob"]').value;

            const regexCorreo = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!regexCorreo.test(correoElectronico)) {
                alert("Formato de correo electrónico no válido.");
                event.preventDefault();
                return;
            }

            if (nombreUser.length < 3 || /\s/.test(nombreUser)) {
            alert("El nombre de usuario debe tener al menos 3 caracteres y no debe contener espacios.");
            event.preventDefault();
            return;
            }

            const regexContrasena = /^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[\W_]).{8,}$/;
            if (!regexContrasena.test(contrasena)) {
                alert("La contraseña debe tener al menos 8 caracteres, una mayúscula, una minúscula, un número y un símbolo (¡”#$%&amp;/=’?¡¿:;,.-_+*{][}).");
                event.preventDefault();
                return;
            }

            const regexLetras = /^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/;
            if (!nombreCompleto.trim()) {
            alert("Su nombre completo no puede estar vacío ni contener solo espacios.");
            event.preventDefault();
            return;
            }
            if (!regexLetras.test(nombreCompleto)) {
                alert("Su nombre completo solo debe contener letras y los espacios necesarios.");
                event.preventDefault();
                return;
            }
        
            const hoy = new Date();
            const fechaNac = new Date(fechaNacimiento);
            if (fechaNac > hoy) {
                alert("Elija una fecha de nacimiento válida.");
                event.preventDefault();
                return;
            }

        }
    </script>
    
</body>
</html>