
$(document).ready(function() {
    let orderItems = [];
    let totalAmount = 0;

    loadProducts();

    async function loadProducts() {
        try {
            const response = await fetch('api/indexHandler.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams({ action: 'getAllProducts' })
            });
            const result = await response.json();

            const container = $('#menuItems');
            container.empty();

            if (result.status === 'success' && result.data.length > 0) {
                result.data.forEach(product => {
                    container.append(`
                        <div class="col-md-4 mb-3"> 
                            <div class="card h-100">
                                ${product.image ? `
                                <div class="d-flex justify-content-center mt-2">
                                    <img src="../uploads/${product.image}" 
                                        alt="${product.name}" 
                                        style="height:150px; width:auto; object-fit:cover;"> 
                                </div>` : ''}

                                <div class="card card-body d-flex flex-column">
                                    <h5 class="orderName card-title">${product.name}</h5>
                                    <p class="card-text">${product.description}</p>
                                    <p class="total fw-bold">₱${parseFloat(product.price).toFixed(2)}</p>
                                    
                                    <div class="mb-2">
                                        <label for="quantity-${product.id}" class="form-label">How many?</label>
                                        <input type="number" id="quantity-${product.id}" class="form-control" value="1" min="1">
                                    </div>

                                    <button class="btn btn-primary mt-auto w-100 add-to-order" data-id="${product.id}">Add to Order</button>
                                </div>
                            </div>
                        </div>

                    `);
                });
            } else {
                container.append('<p class="text-center">No products available.</p>');
            }
        } catch (err) {
            console.error('Error loading products:', err);
        }
    }

    $(document).on('click', '.btn-primary', function() {
        const productId = $(this).data('id');
        const card = $(this).closest('.card');
        const name = card.find('.orderName').text();
        const priceText = card.find('.total').text().replace('₱', '');
        const price = parseFloat(priceText);
        const quantity = parseInt(card.find('input[type="number"]').val()) || 1;

        if (isNaN(price)) {
            Swal.fire('Error', 'Invalid price detected.', 'error');
            return;
        }

        const total = price * quantity;

        $('#orderedItems').append(`
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div>${name} x ${quantity}</div>
                <div>₱${total.toFixed(2)}</div>
            </div>
        `);

        updateTotal();
    });

    function updateTotal() {
        let total = 0;
        $('#orderedItems div').each(function() {
            const text = $(this).find('div:last').text().replace('₱', '');
            const amount = parseFloat(text);
            if (!isNaN(amount)) total += amount;
        });
        $('.h6.mb-2').text(`Total: ₱${total.toFixed(2)}`);
    }

    $(document).on('click', '.pay', async function() {
        const paymentAmount = parseFloat($('#paymentAmount').val());
        if (isNaN(paymentAmount)) {
            Swal.fire('Error', 'Please enter payment amount', 'error');
            return;
        }

        const items = [];
        $('#orderedItems .d-flex').each(function(){
            const name = $(this).find('div:first').text().split(' x ')[0].trim();
            const qty = parseInt($(this).find('div:first').text().split(' x ')[1]) || 1;
            const priceText = $(this).find('div:last').text().replace('₱', '');
            const subtotal = parseFloat(priceText);

            items.push({name, qty, subtotal});
        });

        const total = items.reduce((sum, i) => sum + i.subtotal, 0);
        
        try {
            const response = await fetch('api/orderHandler.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json'},
                body: JSON.stringify({
                    action: 'createOrder',
                    paymentAmount,
                    total,
                    items
                })
            });

            const result = await response.json();

            if (result.status === 'success') {
                Swal.fire('Success', result.message, 'success');
                $('#orderedItems').empty();
                $('input[placeholder="Enter the amount here"]').val('');
                $('.h6.mb-2').text('Total: ₱0.00');
            } else {
                Swal.fire('Error', result.message, 'error');
            }
        } catch (err) {
            console.error('Error sending order:', err);
            Swal.fire('Error', 'Something went wrong', 'error');
        }

    });

});