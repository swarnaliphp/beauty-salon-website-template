 <?php
require_once 'dbcon/db.php';
require_once 'authentication/auth.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = md5($_POST['password']);
    $role     = $_POST['role'];                  

    // Check if user already exists
    $existing = getUserByEmail($pdo, $email);

    if ($existing) {
        echo "Email already registered.";
    } else {
        $result = registerUser($pdo, $name, $email, $password, $role);
        if ($result) {
            echo "Registration successful. Please <a href='login.php'>login</a>.";
        } else {
            echo "Something went wrong. Try again.";
        }
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<?php include('./layouts/head.php'); ?>
<body>
    <!-- Navigation-->
    <?php include('./layouts/navbar.php'); ?>

    <!-- Page Header-->
    <header class="masthead" style="background-image: url('./public/img/home-bg.jpg')">
        <div class="container position-relative px-4 px-lg-5">
            <div class="row gx-4 gx-lg-5 justify-content-center">
                <div class="col-md-10 col-lg-8 col-xl-7">
                    <div class="site-heading text-center">
                        <h1>Registration</h1>
                        
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content-->
   <div class="container mt-5" style="max-width: 500px;">
  <form method="POST" class="border p-4 rounded shadow-sm bg-light">
    <h2 class="text-center text-success mb-4">Register</h2>

    <div class="mb-3">
      <label for="name" class="form-label">Full Name</label>
      <input type="text" name="name" id="name" class="form-control" placeholder="Enter your full name" required>
    </div>

    <div class="mb-3">
      <label for="email" class="form-label">Email Address</label>
      <input type="email" name="email" id="email" class="form-control" placeholder="Enter your email" required>
    </div>

    <div class="mb-3">
      <label for="password" class="form-label">Password</label>
      <input type="password" name="password" id="password" class="form-control" placeholder="Choose a password" required>
    </div>

    <div class="mb-4">
      <label for="role" class="form-label">Select Role</label>
      <select name="role" id="role" class="form-select" required>
        <option value="user">User</option>
        <option value="admin">Admin</option>
      </select>
    </div>

    <div class="d-grid">
      <button type="submit" class="btn btn-success">Register</button>
    </div>

    <p class="mt-3 text-center">
      Already have an account?
      <a href="login.php" class="text-decoration-none text-primary">Login here</a>
    </p>
  </form>
</div>


    <!-- Footer-->
    <?php include('./layouts/footer.php'); ?>
</body>
</html>
