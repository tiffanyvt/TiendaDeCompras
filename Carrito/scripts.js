document.addEventListener("DOMContentLoaded", function () {
    const carrito = [
        {
            nombre: "Producto 1",
            descripcion: "Descripción del producto.",
            imagen: "img/1.jpg",
            cantidad: 3,
            precio: 100.00
        },
        {
            nombre: "Producto 2",
            descripcion: "Descripción del producto.",
            imagen: "img/2.jpg",
            cantidad: 1,
            precio: 150.00
        }
    ];

    const cartItems = document.getElementById('cart-items');
    let total = 0;

    carrito.forEach(producto => {
        const subtotal = producto.precio * producto.cantidad;
        total += subtotal;

        const cartRow = `
            <tr>
                <td><img src="${producto.imagen}" alt="${producto.nombre}"></td>
                <td>${producto.descripcion}</td>
                <td>${producto.cantidad}</td>
                <td>$${producto.precio.toFixed(2)}</td>
                <td>$${subtotal.toFixed(2)}</td>
                <td><button class="btn btn-danger btn-sm">Eliminar</button></td>
            </tr>
        `;
        cartItems.innerHTML += cartRow;
    });

    document.getElementById('cart-total').innerText = `$${total.toFixed(2)}`;
});
