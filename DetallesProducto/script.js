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