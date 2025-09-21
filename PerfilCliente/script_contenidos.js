
        const contenidoDinamico = document.getElementById('contenidoDinamico');

        document.getElementById('verListasDeseosBtn').addEventListener('click', () => {
            // Cargar dinámicamente la información de las listas desde el servidor
            fetch('CargarListas.php')
                .then(response => response.text())
                .then(data => {
                    contenidoDinamico.innerHTML = data;
                });
        });
        document.getElementById('consultarPedidosBtn').addEventListener('click', () => {
            fetch('consultar_pedidos.php')
                .then(response => response.text())
                .then(data => {
                    contenidoDinamico.innerHTML = data;
                });
        });

        document.getElementById('editarPerfilBtn').addEventListener('click', () => {
            contenidoDinamico.innerHTML = `
                <h4 class="text-center">Editar Perfil</h4>
                <form id="editProfileForm" method="POST" action="EditarPerfilCliente.php" class="border p-4" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="username">Nombre de Usuario:</label>
                        <input type="text" class="form-control" id="username" name="username" value="<?php echo htmlspecialchars($usuario['nombre_usuario']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="password">Contraseña:</label>
                        <input type="text" class="form-control" id="password" name="password" value="<?php echo htmlspecialchars($usuario['contraseña']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="fullName">Nombre Completo:</label>
                        <input type="text" class="form-control" id="fullName" name="fullName" value="<?php echo htmlspecialchars($usuario['nombre_completo']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="dob">Fecha de Nacimiento:</label>
                        <input type="date" class="form-control" id="dob" name="dob" value="<?php echo htmlspecialchars($usuario['fecha_nacimiento']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="gender">Sexo:</label>
                        <select class="form-control" id="gender" name="gender" required>
                            <option value="male" <?php if ($usuario['sexo'] == 'Masculino') echo 'selected'; ?>>Masculino</option>
                            <option value="female" <?php if ($usuario['sexo'] == 'Femenino') echo 'selected'; ?>>Femenino</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="nuevaImagenPerfil">Imagen de Perfil</label>
                        <input type="file" class="form-control-file" id="nuevaImagenPerfil" name="nuevaImagenPerfil" accept="image/*">
                    </div>

                    <div class="form-group form-check">
                        <input type="checkbox" class="form-check-input" id="public_profile" name="public_profile" <?php if ($usuario['estadoperfil'] == 1) echo 'checked'; ?>>
                        <label class="form-check-label" for="public_profile">Perfil Público</label>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block">Guardar Cambios</button>
                </form>
            `;

           // Agregar script de validación
           document.getElementById('editProfileForm').addEventListener('submit', function (e) {
                const username = document.getElementById('username').value.trim();
                const password = document.getElementById('password').value.trim();
                const fullName = document.getElementById('fullName').value.trim();
                const dob = document.getElementById('dob').value;

                const usernameValid = username.length >= 3 && !/\s/.test(username);
                const passwordValid = /^(?=.*[A-ZÑ])(?=.*[a-zñ])(?=.*\d)(?=.*[@$!%*?&])[A-Za-zñÑ\d@$!%*?&]{8,}$/.test(password) && !/\s/.test(password);
                const fullNameValid = fullName.length >= 3;

                const dobValid = (() => {
                    const today = new Date();
                    const birthDate = new Date(dob);
                    const age = today.getFullYear() - birthDate.getFullYear();
                    const m = today.getMonth() - birthDate.getMonth();
                    return age > 18 || (age === 18 && m >= 0 && today.getDate() >= birthDate.getDate());
                })();

                if (!usernameValid) {
                    alert('El nombre de usuario debe tener al menos 3 caracteres y no contener espacios.');
                    e.preventDefault();
                    return;
                }

                if (!passwordValid) {
                    alert('La contraseña debe tener al menos 8 caracteres, incluir una mayúscula, una minúscula, un número, un carácter especial, y no contener espacios.');
                    e.preventDefault();
                    return;
                }

                if (!fullNameValid) {
                    alert('El nombre completo debe tener al menos 3 caracteres y no contener espacios.');
                    e.preventDefault();
                    return;
                }

                if (!dobValid) {
                    alert('Debes ser mayor de 18 años.');
                    e.preventDefault();
                    return;
                }
            });
        });

// Manejar el envío de calificaciones de productos (versión corregida)
document.addEventListener('DOMContentLoaded', function() {
    // Delegación de eventos para forms dinámicos
    document.addEventListener('submit', function(e) {
        const form = e.target;
        
        // Verificar si es un formulario de calificación
        if (form && form.action.includes('CalificarProducto.php')) {
            e.preventDefault();
            
            // Mostrar loader o feedback visual (opcional)
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;
            submitBtn.disabled = true;
            submitBtn.textContent = 'Enviando...';
            
            fetch(form.action, {
                method: 'POST',
                body: new FormData(form)
            })
            .then(response => {
                if (!response.ok) throw new Error('Error en la red');
                return response.json();
            })
            .then(data => {
                if(data.success) {
                    alert(data.message);
                    // Recargar solo la sección de pedidos
                    document.getElementById('consultarPedidosBtn').click();
                } else {
                    alert(data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Ocurrió un error al procesar tu calificación');
            })
            .finally(() => {
                submitBtn.disabled = false;
                submitBtn.textContent = originalText;
            });
        }
    });
});
