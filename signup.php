<?php
require 'functions.php';
session_start();

if(isset($_COOKIE['id']) && isset($_COOKIE['email'])){
  $id = $_COOKIE['id'];
  $email = $_COOKIE['email'];

  $result = mysqli_query($conn, "SELECT email FROM users WHERE id = $id");
  $row = mysqli_fetch_assoc($result);

  if($email === hash('sha256', $row['email'])){
      $_SESSION['login'] = true;
      header("location: slider.php");
  }
}

if ( isset($_SESSION["login"]) ) {
  header("location: slider.php");
  exit;
}

if(isset($_POST["signup"])){
  if (!isset($_POST['agree'])){
    echo mysqli_error($conn);
    $agree = true;
  }

  $password = mysqli_real_escape_string($conn, $_POST["password"]);
  $confirm = mysqli_real_escape_string($conn, $_POST["confirm"]);
  $email = mysqli_real_escape_string($conn, $_POST["email"]);

    if ($password !== $confirm) {
      echo mysqli_error($conn);
      $wrong = true;   
    }

  $result = mysqli_query($conn, "SELECT email FROM users WHERE email = '$email'");

  if(mysqli_fetch_assoc($result)){
      echo mysqli_error($conn);
      $used = true;
  }

  if (signup($_POST) > 0){
      header("location: signin.php");
  } else {
      echo mysqli_error($conn);  
  }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign Up</title>
  <link rel="stylesheet" href="../css/signup.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="shortcut icon" href="../img/logo.png" type="image/x-icon">
  <link rel="stylesheet" href="../css/header.css">
</head>
<body>
  <div class="container">
    <div class="header">
      <div class="identity">
          <div class="logo">
              <img src="../img/logo.png" alt="Logo NovaScript Academy">
          </div>
          <div class="text">
              <h1>NovaScript Academy</h1>
          </div>
      </div>
      <div class="home">
        <a href="index.php">Home</a>
      </div>
      <div class="button">
          <div class="singin">
              <a href="signin.php">Sign In</a>
          </div>
          <div class="singup">
              <a href="signup.php">Sign Up</a>
          </div>
      </div>
    </div>

    <div class="singupcontainer">
      <div class="singupcont">
        <div class="gambar">
          <img src="../img/signup.png" alt="signup">
        </div>
        <div class="form">
          <div class="logoform">
            <img src="../img/logo.png" alt="">
          </div>
          <div class="judulform">
            <h1>Sign Up</h1>
          </div>
          <form action="" method="post">
            <div class="input">
              <div class="name">
                <label for="name">Name</label>
                <input type="text" name="name" id="name" autocomplete="off" required>
              </div>
              <div class="email">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" autocomplete="off" required>
              </div>
              <div class="password">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" autocomplete="off" required>
              </div>
              <div class="confirm">
                <label for="confirm">Confirm Password</label>
                <input type="password" name="confirm" id="confirm" autocomplete="off" required>
              </div>
            </div>
            <?php if(isset($wrong)): ?>
              <div class="salah">
                  <h1>Your password doesn't match!</h1>
              </div>
            <?php endif; ?>
            <?php if(isset($used)): ?>
              <div class="salah">
                  <h1>Email has been used!</h1>
              </div>
            <?php endif; ?>
            <?php if(isset($agree)): ?>
              <div class="salah">
                  <h1>Please agree with the terms and conditions!</h1>
              </div>
            <?php endif; ?>
            <div class="agree">
              <input type="checkbox" id="agree" name="agree">
              <label for="agree">I have read the terms and conditions</label>
            </div>
            <button type="submit" name="signup">Sign Up</button>
          </form>
          <div class="haveacc">
            <p>already have an account?</p>
            <a href="signin.php">Sign in</a>
          </div>
        </div>
      </div>
    </div>

    <div class="footer">
      <div class="sosmed">
          <a href="https://twitter.com/?lang=id" target="_blank"><i class="fa-brands fa-twitter"></i></a>
          <a href="https://www.facebook.com/?locale=id_ID" target="_blank"><i class="fa-brands fa-facebook"></i></a>
          <a href="https://www.instagram.com/" target="_blank"><i class="fa-brands fa-instagram"></i></a>
      </div>

      <div class="copyright">
          <p>Copyright © 2023 NovaScript Academy. All Rights Reserved</p>
      </div>
    </div>
  </div>
</body>
<script src="../js/signup.js"></script>
</html>