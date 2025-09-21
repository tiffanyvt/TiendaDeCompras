// script_validacion.js

// Validación del formulario de edición de perfil
document.getElementById('editProfileForm').addEventListener('submit', function (e) {
    const username = document.getElementById('username').value.trim();
    const password = document.getElementById('password').value.trim();
    const fullName = document.getElementById('fullName').value.trim();
    const dob = document.getElementById('dob').value;

    // Validaciones
    const usernameValid = username.length >= 3 && !/\s/.test(username);
    const passwordValid = /^(?=.*[A-ZÑ])(?=.*[a-zñ])(?=.*\d)(?=.*[@$!%*?&])[A-Za-zñÑ\d@$!%*?&]{8,}$/.test(password) && !/\s/.test(password);
    const fullNameValid = fullName.length >= 3;

    /*const dobValid = (() => {
        const today = new Date();
        const birthDate = new Date(dob);
        const age = today.getFullYear() - birthDate.getFullYear();
        const m = today.getMonth() - birthDate.getMonth();
        return age > 18 || (age === 18 && m >= 0 && today.getDate() >= birthDate.getDate());
    })(); */

    if (!usernameValid) {
        alert('El nombre de usuario debe tener al menos 3 caracteres y no contener espacios.');
        e.preventDefault(); // Detener el envío del formulario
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
        alert("Elija una fecha de nacimiento válida");
        e.preventDefault();
        return;
    }

    /*if (!dobValid) {
        alert('Debes ser mayor de 18 años.');
        e.preventDefault();
        return;
    }*/
});

// Persistencia de pestañas activas (nuevo código agregado)
document.addEventListener("DOMContentLoaded", function () {
    const tabs = document.querySelectorAll('#adminTabs .nav-link');
    const tabContent = document.querySelectorAll('#adminTabsContent .tab-pane');
    const activeTab = localStorage.getItem('activeTab'); // Obtener pestaña almacenada
    
    // Si hay una pestaña activa guardada, activarla
    if (activeTab) {
        tabs.forEach(tab => tab.classList.remove('active'));
        tabContent.forEach(content => content.classList.remove('show', 'active'));
        
        const activeTabElement = document.querySelector(`#adminTabs .nav-link[href="${activeTab}"]`);
        const activeContentElement = document.querySelector(`${activeTab}`);
        
        if (activeTabElement && activeContentElement) {
            activeTabElement.classList.add('active');
            activeContentElement.classList.add('show', 'active');
        }
    }

    // Guardar la pestaña activa al hacer clic
    tabs.forEach(tab => {
        tab.addEventListener('click', function () {
            localStorage.setItem('activeTab', this.getAttribute('href'));
        });
    });
});