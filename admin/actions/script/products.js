$(document).ready(() => {
    async function checkUserRole() {
        const response = await fetch('api/checkRoleHandler.php', {
            method: 'GET'
        });
        const result = await response.json();

        if(result.status === 'success') {
            console.log('User role:', result.role);
            // you can show admin UI or redirect based on role
        } else {
            console.log(result.message);
            // redirect or show error
        }
    }

    checkUserRole();
    loadProducts();

    $('#saveProductBtn').click(async () => {
        const formData = new FormData($('#addProductForm')[0]);
        formData.append('action', 'addProduct');

        const response = await fetch('../api/productsHandler.php', {
            method: 'POST',
            body: formData
        });
        const data = await response.json();

        if (data.status === 'success') {
            Swal.fire('Added', 'Product has been added successfully.', 'success');
            $('#addProductModal').modal('hide');
            $('#addProductForm')[0].reset();
            loadProducts();
        } else {
            Swal.fire('Error!', data.message || 'Failed to add product.', 'error');
        }
    });
});

async function loadProducts() {
    const response = await fetch('../api/productsHandler.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams({ action: 'getAllProducts' })
    });
    const result = await response.json();

    const tbody = $('#productsTableBody');
    tbody.empty();

    if (result.status === 'success' && result.data.length > 0) {
        result.data.forEach(product => {

            const dateAdded = new Date(product.date_added);
            const formattedDate = `${dateAdded.getMonth() + 1}/${dateAdded.getDate()}/${dateAdded.getFullYear()}`;

            tbody.append(`
                <tr>
                    <td>${product.id}</td>
                    <td>${product.name}</td>
                    <td>${product.description}</td>
                    <td>₱${product.price}</td>
                    <td>${product.image ? `<img src="../../uploads/${product.image}" width="50">` : 'No Image'}</td>
                    <td>${product.fullname ?? 'Unknown'}</td>
                    <td>${formattedDate}</td>
                    <td>
                        <button class="btn btn-danger btn-sm" onclick="deleteProduct(${product.id})">Delete</button>
                    </td>
                </tr>
            `);
        });
    } else {
        tbody.append(`<tr><td colspan="7" class="text-center">No products found</td></tr>`);
    }
}

function deleteProduct(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: 'You cannot undo this action!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, delete it!'
    }).then(async (result) => {
        if (result.isConfirmed) {
            const res = await fetch('../api/productsHandler.php', {
                method: 'POST',
                body: new URLSearchParams({
                    action: 'deleteProduct',
                    productId: id
                })
            });
            const data = await res.json();
            if (data.status === 'success') {
                Swal.fire('Deleted!', data.message, 'success');
                loadProducts();
            } else {
                Swal.fire('Error!', data.message || 'Failed to delete product.', 'error');
            }
        }
    });
}