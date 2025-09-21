<form id="perfilProfileForm" method="POST" action="VerPerfilAdministrador.php" class="perfil-form" enctype="multipart/form-data">
    <div class="perfil-container">
        <div class="avatar-container">
            <?php if (!empty($imagen_base64) && $imagen_base64 !== "default_profile.png"): ?>
                <img src="<?php echo $imagen_base64; ?>" alt="Avatar">
            <?php else: ?>
                <p>No hay foto de Perfil.</p>
            <?php endif; ?>
        </div>

        <div class="info-group">
            <label>Nombre completo: <span><?php echo htmlspecialchars($usuario['nombre_completo']); ?></span></label>
        </div>

        <div class="info-group">
            <label>Nombre de usuario: <span><?php echo htmlspecialchars($usuario['nombre_usuario']); ?></span></label>
        </div>

        <div class="info-group">
            <label>Fecha de nacimiento: <span><?php echo htmlspecialchars($usuario['fecha_nacimiento']); ?></span></label>
        </div>

        <div class="info-group">
            <label>Edad: <span><?php echo $usuario['edad']; ?> Años</span></label>
        </div>

        <div class="info-group">
            <label>Sexo: <span><?php echo htmlspecialchars($usuario['sexo']); ?></span></label>
        </div>
    </div>
</form>