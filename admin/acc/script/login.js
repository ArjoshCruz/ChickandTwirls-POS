const loginForm = document.getElementById('loginForm');

loginForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    await loginUser();
});

async function loginUser() {
    const formData = new FormData(loginForm);
    const jsonData = Object.fromEntries(formData.entries());

    const response = await fetch('../api/authHandler.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(jsonData)
    });

    const result = await response.json();

    if (result.status === 'success') {
        Swal.fire({
            icon: 'success',
            title: 'Login Successful',
            text: result.message,
            timer: 2000,
            showConfirmButton: false
        }).then(() => {
            window.location.href = '../actions/dashboard.php';
        });
    } else {
        Swal.fire({
            icon: 'error',
            title: 'Login Failed',
            text: result.message
        });
    }
}