<?php
session_start();

// Example login credentials (replace with database later)
$valid_email = "test@example.com";
$valid_password = "123456";

// Agar user form submit kare
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($email === $valid_email && $password === $valid_password) {
        $_SESSION['user'] = $email;
        header("Location: home.php"); // login ke baad redirect
        exit();
    } else {
        $error = "Invalid email or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/login.css">
</head>

<body class="bg-light">
  <section class="login-page">
    <div class="container-fluid d-flex justify-content-center align-items-center min-vh-100">
      <div class="card p-4 shadow" style="max-width: 400px; width: 100%;">
        <h4 class="mb-3 text-center">Welcome Back!</h4>

        <!-- Error message -->
        <?php if (isset($error)) { ?>
          <div class="alert alert-danger text-center"><?php echo $error; ?></div>
        <?php } ?>

        <form method="POST">
          <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" required>
          </div>
          <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
          </div>
          <div class="d-flex justify-content-between align-items-center mb-3">
            <a href="#" class="text-decoration-none text-dark">Forgot Password?</a>
          </div>
          <button type="submit" class="btn btn-custom w-100">Sign In</button>
          <div class="text-center mt-3">
            <small>Don't have an account? <a class="text-decoration-none signup" href="#">Sign Up</a></small>
          </div>
        </form>
      </div>
    </div>
  </section>
</body>

</html>
