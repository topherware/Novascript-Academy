<?php
session_start();

if(isset($_COOKIE['login'])){
  if($_COOKIE['login'] == 'true'){
    $_SESSION['login'] = true;
  }
}

if ( !isset($_SESSION["login"]) ) {
    // echo "<script>alert('lol');</script>";
    header("location: index.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>NovaScript Academy</title>
    <link rel="stylesheet" href="../css/slider.css" />
    <link rel="stylesheet" href="../css/header.css">
    <link rel="shortcut icon" href="../img/logo.png" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Oswald:wght@500&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
      rel="stylesheet"
    />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  </head>
  <body>
    <div class="container">
      <div class="header">
            <div class="identity">
            <div class="logo">
                <img src="../img/logo.png" alt="Logo NovaScript Academy" />
            </div>
            <div class="text">
                <h1>NovaScript Academy</h1>
            </div>
            </div>
            <div class="button">
                <div class="singup">
                    <a href="logout.php">Log Out</a>
                </div>
            </div>
      </div>
    </div>
    <div class="content-wrapper">
      <div class="content">
        <div class="slider-container">
          <div class="controller">
            <button id="prev" class="prev"><</button>
            <button id="next" class="next">></button>
          </div>
          <div class="slider">
            <a href="html.php"
              ><img id="imgHtml" src="../img/html.png" alt="HTML"
            /></a>
            <a href="css.php"
              ><img id="imgCSS" src="../img/css.png" alt="CSS" />
              <span id="shadows"></span
            ></a>
            <a href="javascript.php"
              ><img id="imgJS" src="../img/javascript.png" alt="JavaScript"
            /></a>
            <!-- bahasa bahasa yang belum -->
            <a href="comingsoon.php" class="unavailable"
              ><img
                class="hidden"
                id="imgPy"
                src="../img/python.png"
                alt="Python"
              />
              <span class="overlay">Coming Soon</span></a
            >
            <a href="comingsoon.php" class="unavailable"
              ><img
                class="hidden"
                id="imgSw"
                src="../img/swift.png"
                alt="Swift"
              /><span class="overlay">Coming Soon</span></a
            >
            <a href="comingsoon.php" class="unavailable">
              <img
                class="hidden"
                id="imgJava"
                src="../img/java.png"
                alt="Java"
              /><span class="overlay">Coming Soon</span>
            </a>
          </div>
          <!-- number of img -->
          <ul class="index">
            <li class="active"></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
          </ul>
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
    <script src="../js/slider.js"></script>
  </body>
</html>
