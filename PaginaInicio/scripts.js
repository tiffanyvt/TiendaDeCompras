document.addEventListener("DOMContentLoaded", function () {
    const productSection = document.getElementById('product-section');

    // Productos un arreglo con ID único para evitar duplicados al mostrarse
    const productosUnicos = {};

    productos.forEach(producto => {
        if (!productosUnicos[producto.id_producto]) {
            productosUnicos[producto.id_producto] = producto;
        }
    });

    const productosFiltrados = Object.values(productosUnicos);

    // MOSTRAR PRODUCTOS EN EL DOM
    productosFiltrados.forEach(producto => {
        const productCard = `
        
            <div class="col-container" >
                <div class="card">
                    <img src="${producto.imagen}" class="card-img-top" alt="${producto.nombre}">
                    <div class="card-body">
                        <h5 class="card-title">${producto.nombre}</h5>
                        <p class="card-text">${producto.descripcion}</p>
                        <p class="card-text">${producto.precio}</p>
                        <a href="../Carrito/Carrito.html" class="btn">Agregar al carrito</a>
                    </div>
                </div>
            </div>
        `;
     
        productSection.innerHTML += productCard;
    });
});

document.addEventListener("DOMContentLoaded", function () {
    const wishlistButtons = document.querySelectorAll('.btn-add-to-wishlist');
    let selectedProductId = null;

    wishlistButtons.forEach(button => {
        button.addEventListener('click', function () {
            selectedProductId = this.getAttribute('data-product-id');

            // OBTENER LISTAS QUE YA EXISTEN
            fetch('ObtenerListas.php')
                .then(response => response.json())
                .then(data => {
                    const listGroup = document.getElementById('list-group-wishlist');
                    listGroup.innerHTML = ''; 

                    if (data.lists.length > 0) {
                        data.lists.forEach(list => {
                            const listItem = document.createElement('li');
                            listItem.className = 'list-group-item d-flex justify-content-between align-items-center';
                            listItem.innerHTML = `
                                <span>${list.nombre_lista}</span>
                                <button class="btn" onclick="addToWishlist(${list.id_lista}, ${selectedProductId})">Añadir a esta lista</button>
                            `;
                            listGroup.appendChild(listItem);
                        });
                    } else {
                        listGroup.innerHTML = '<p>Aún no tienes listas. Crea una.</p>';
                    }
                });

            // MODAL DE LA WISHLIST
            const wishlistModal = new bootstrap.Modal(document.getElementById('wishlistModal'));
            wishlistModal.show();
        });
    });

    // CREA NUEVA WISHLIST
    document.getElementById('newWishlistForm').addEventListener('submit', function (event) {
        event.preventDefault();

        const formData = new FormData(this);
        formData.append('product_id', selectedProductId);

        fetch('CrearLista.php', {
            method: 'POST',
            body: formData,
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Se añadió el producto a la lista.');
                    location.reload();
                } else {
                    alert('Hubo un error al crear la lista o añadir el producto.');
                }
            });
    });
});

// Función para añadir producto a una lista existente
function addToWishlist(listId, productId) {
    fetch('AgregarAWishlist.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ list_id: listId, product_id: productId }),
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('El producto fue añadido a la lista.');
                location.reload();
            } else {
                alert('Hubo un error al tratar de añadir el producto a la lista.');
            }
        });
}