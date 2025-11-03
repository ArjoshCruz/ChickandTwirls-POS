<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Management - Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light">

  <div class="container-fluid vh-100">
    <div class="row h-100">
      
      <!-- Left side image -->
        <div class="col-md-8 d-none d-md-flex justify-content-center align-items-center bg-dark">
        <img 
            src="img/Chick&Twirls-CircleLogo.png" 
            alt="Login Image" 
            class="img-fluid" 
            style="max-width: 70%; height: auto;"
        >
        </div>

      <!-- Right side form -->
      <div class="col-md-4 d-flex align-items-center justify-content-center bg-white">
        <div class="card shadow p-4" style="width: 100%; max-width: 400px;">
          <h3 class="text-center fw-bold mb-4">User Login</h3>

          <form id="loginForm">
            <input type="hidden" name="action" value="login">

            <div class="mb-3">
              <label for="username" class="form-label fw-bold">Username</label>
              <input type="text" name="username" class="form-control" placeholder="Enter username" required>
            </div>

            <div class="mb-3">
              <label for="password" class="form-label fw-bold">Password</label>
              <input type="password" name="password" class="form-control" placeholder="Enter password" required>
            </div>

            <button type="submit" class="btn btn-dark w-100">Login</button>
          </form>
        </div>
      </div>

    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="script/login.js"></script>
</body>
</html>
