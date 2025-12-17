<?php
session_start();
require_once './dbCon/db.php';
require_once './authentication/auth.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $pass  = md5($_POST['password']);

    $user = getUserByEmailAndPassword($pdo, $email, $pass);

    if ($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role']    = $user['role'];
        $_SESSION['name']    = $user['name'];

        if ($user['role'] === 'user') {
            header("Location: index.php");
        } else {
            header("Location: ../job-portal/admin/dashboard.php");
        }
        exit;
    } else {
        echo "Invalid credentials.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
     <?php
       include('./layouts/head.php')
       ?>
    <body>
        <!-- Navigation-->
      <?php include('./layouts/navbar.php'); ?>
        <!-- Page Header-->
        <header class="masthead" style="background-image: url('./public/img/home-bg.jpg')">
            <div class="container position-relative px-4 px-lg-5">
                <div class="row gx-4 gx-lg-5 justify-content-center">
                    <div class="col-md-10 col-lg-8 col-xl-7">
                        <div class="site-heading text-center">
                            <h1>Login</h1>
                            
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <!-- Main Content-->
       <div class="container">
    <main class="mb-4">
        <div class="container px-4 px-lg-5">
            <div class="row gx-4 gx-lg-5 justify-content-center">
                <div class="col-md-10 col-lg-8 col-xl-7">
                   
                    <div class="my-5">
                        
                        <!-- Fixed form: sends data to PHP using POST -->
                        <form method="POST" action="">
                            
                            <!-- Email Field -->
                            <div class="form-floating">
                                <input class="form-control" id="email" type="email" name="email" required />
                                <label for="email">Email</label>
                            </div>
                            
                            <br />
                            
                            <!-- Password Field -->
                            <div class="form-floating">
                                <input class="form-control" id="password" type="password" name="password" required />
                                <label for="password">Password</label>
                            </div>
                            
                            <br />
                            
                            <!-- Submit Button -->
                            <button class="btn btn-primary text-uppercase" id="submitButton" type="submit">Login</button>
                            <div class="mt-3">
                                <p>Don't have an account? <a href="register.php">Register Here</a></p>
                            </div>  
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

        <!-- Footer-->
         <?php
       include('./layouts/footer.php')
       ?>
