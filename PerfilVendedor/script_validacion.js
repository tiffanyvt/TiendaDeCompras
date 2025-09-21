document.getElementById('tipoVenta').addEventListener('change', function () {
        const isChecked = this.checked;
        document.getElementById('precioProducto').disabled = !isChecked;
        document.getElementById('cantidadProducto').disabled = !isChecked;
    });

    document.getElementById('categoriaProducto').addEventListener('change', function () {
        const selectedValue = this.value;
        const descripcionCategoria = document.getElementById('descripcionCategoria');
        const nuevaCategoriaContainer = document.getElementById('nuevaCategoriaContainer');

        if (selectedValue === 'nueva') {
            nuevaCategoriaContainer.style.display = 'block'; 
            descripcionCategoria.readOnly = true; 
            descripcionCategoria.value = ''; 
            descripcionCategoria.style.display = 'none';
        } else {
            nuevaCategoriaContainer.style.display = 'none'; 
            descripcionCategoria.readOnly = true; 
            descripcionCategoria.value = this.options[this.selectedIndex].getAttribute('data-descripcion');
            descripcionCategoria.style.display = 'block';
        }
    });

    // Validar cantidad de imágenes seleccionadas
    document.getElementById('imagenesProducto').addEventListener('change', function () {
        if (this.files.length < 3) {
            alert("Debes seleccionar al menos 3 imágenes.");
            this.value = '';
        }
    });

document.getElementById('editProfileForm').addEventListener('submit', function (e) {
    const username = document.getElementById('username').value.trim();
    const password = document.getElementById('password').value.trim();
    const fullName = document.getElementById('fullName').value.trim();
    const dob = document.getElementById('dob').value;

    const usernameValid = username.length >= 3 && !/\s/.test(username);
    const passwordValid = /^(?=.*[A-ZÑ])(?=.*[a-zñ])(?=.*\d)(?=.*[@$!%*?&])[A-Za-zñÑ\d@$!%*?&]{8,}$/.test(password) && !/\s/.test(password);
    const fullNameValid = fullName.length >= 3;

    /*const dobValid = (() => {
        const today = new Date();
        const birthDate = new Date(dob);
        const age = today.getFullYear() - birthDate.getFullYear();
        const m = today.getMonth() - birthDate.getMonth();
        return age > 18 || (age === 18 && m >= 0 && today.getDate() >= birthDate.getDate());
    })();*/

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

    const hoy = new Date(); 
    const fechaNac = new Date(dob);
    if (fechaNac > hoy) {
        arlet("Elija una fecha de nacimiento valida");
        e.preventDefault();
        return;
    }

   /* if (!dobValid) {
        alert('Debes ser mayor de 18 años.');
        e.preventDefault();
        return;
    }*/
});