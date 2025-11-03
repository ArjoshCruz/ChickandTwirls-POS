$(document).ready(function() {
    loadUsers();

    $('#saveCashierBtn').on('click', async () => {
        const data = {
            action: 'addCashier',
            fullname: $('#fullname').val(),
            username: $('#username').val(),
            password: $('#password').val(),
            confirm: $('#confirmPassword').val() || $('#password').val(), 
            status: 'active'
        };

        try {
            const response = await fetch('../api/authHandler.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            });

            const result = await response.json();

            if (result.status === 'success') {
                Swal.fire('Success', result.message, 'success');
                $('#addCashierModal').modal('hide');
                $('#addCashierForm')[0].reset();
                loadUsers();
            } else {
                Swal.fire('Error', result.message, 'error');
            }
        } catch (err) {
            Swal.fire('Error', 'Something went wrong!', 'error');
            console.error(err);
        }
    });
});

async function loadUsers() {
    const response = await fetch('../api/userManagementHandler.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'getAllUsers' })
    });
    const result = await response.json();

    const tbody = $('#usersTableBody');
    tbody.empty();

    if (result.status === 'success' && result.data.length > 0) {
        result.data.forEach(user => {

            const dateAdded = new Date(user.date_added);
            const formattedDate = `${dateAdded.getMonth() + 1}/${dateAdded.getDate()}/${dateAdded.getFullYear()}`;
            const disabled = user.role === 'superadmin' ? 'disabled' : '';

            tbody.append(`
                <tr>
                    <td>${user.id}</td>
                    <td>${user.fullname}</td>
                    <td>${user.username}</td>
                    <td>${user.role}</td>
                    <td>
                        <select class="form-select user-status" data-id="${user.id}" ${disabled}>
                            <option value="active" ${user.status === 'active' ? 'selected' : ''}>Active</option>
                            <option value="suspended" ${user.status === 'suspended' ? 'selected' : ''}>Suspended</option>
                        </select>
                    </td>

                    <td>${formattedDate}</td>
                    <td>
                        <button class="btn btn-danger btn-sm" onclick="deleteUser(${user.id})">Delete</button>
                    </td>
                </tr>
            `);
        });
    } else {
        tbody.append(`<tr><td colspan="6" class="text-center">No users found</td></tr>`);
    }
}

$(document).on('change', '.user-status', async function() {
    const userId = $(this).data('id');
    const newStatus = $(this).val();

    try {
        const res = await fetch('../api/userManagementHandler.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'updateStatus', userId: userId, status: newStatus })
        });
        const data = await res.json();
        if (data.status === 'success') {
            Swal.fire('Updated!', data.message, 'success');
        } else {
            Swal.fire('Error!', data.message || 'Failed to update status.', 'error');
        }
    } catch (err) {
        Swal.fire('Error!', 'Something went wrong!', 'error');
        console.error(err);
    }
});

function deleteUser(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: 'You cannot undo this action!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, delete this cashier!'
    }).then(async (result) => {
        if (result.isConfirmed) {
            try {
                const res = await fetch('../api/userManagementHandler.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: 'deleteUser', userId: id })
                });
                const data = await res.json();
                if (data.status === 'success') {
                    Swal.fire('Deleted!', data.message, 'success');
                    loadUsers();
                } else {
                    Swal.fire('Error!', data.message || 'Failed to delete user.', 'error');
                }
            } catch (err) {
                Swal.fire('Error!', 'Something went wrong!', 'error');
                console.error(err);
            }
        }
    });
}
