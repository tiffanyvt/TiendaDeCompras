<form id="editProfileForm" method="POST" action="EditarPerfilCliente.php" class="border p-4" enctype="multipart/form-data">
    <div class="form-group">
        <label for="fullName">Nombre completo:</label>
        <input type="text" id="fullName" name="fullName" value="<?php echo htmlspecialchars($usuario['nombre_completo']); ?>" required>
    </div>    

    <div class="form-group">
        <label for="username">Nombre de usuario:</label>
        <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($usuario['nombre_usuario']); ?>" required>
    </div>

    <div class="form-group">
        <label for="password">Contraseña:</label>
        <input type="text" id="password" name="password" value="<?php echo htmlspecialchars($usuario['contraseña']); ?>" required>
    </div>

    <div class="form-group">
        <label for="dob">Fecha de nacimiento:</label>
        <input type="date" id="dob" name="dob" value="<?php echo htmlspecialchars($usuario['fecha_nacimiento']); ?>" required>
    </div>

    <div class="form-group">
        <label for="gender">Sexo:</label>
        <select id="gender" name="gender" required>
            <option value="male" <?php if ($usuario['sexo'] == 'Masculino') echo 'selected'; ?>>Masculino</option>
            <option value="female" <?php if ($usuario['sexo'] == 'Femenino') echo 'selected'; ?>>Femenino</option>
        </select>
    </div>

    <div class="form-group">
        <label for="nuevaImagenPerfil">Foto de perfil:</label>
        <input type="file" id="nuevaImagenPerfil" name="nuevaImagenPerfil" accept="image/*">
    </div>

    <div class="form-group form-check">
        <input type="checkbox" class="form-check-input" id="public_profile" name="public_profile" <?php if ($usuario['estadoperfil'] == 1) echo 'checked'; ?>>
        <label class="form-check-label" for="public_profile">Perfil público</label>
    </div>

    <button type="submit" class="btn btn-primary btn-block">Guardar</button>
</form>