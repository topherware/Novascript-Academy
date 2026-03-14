<?php
session_start();

if ( !isset($_SESSION["login"]) ) {
    // echo "<script>alert('lol');</script>";
    header("location: index.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coming Soon</title>
    <link rel="stylesheet" href="../css/comingsoon.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@500&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="shortcut icon" href="../img/logo.png" type="image/x-icon">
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

            <div class="button">
                <div class="singup">
                    <a href="slider.php">Back</a>
                </div>
            </div>
        </div>

        <div class="comingsoon">
            <div class="containercomingsoon">
                <div class="utama">
                    <h1>Coming Soon!</h1>
                </div>
                <div class="tengah">
                    <h2>Sorry for the inconvenience</h2>
                </div>
                <div class="bawah">
                    <p>We apologize for any inconvenience caused by the absence of certain programming languages on the website. As the website developers committed to fostering comprehensive coding education, we acknowledge the importance of including a wide array of programming languages. Rest assured, we are actively working on expanding the website's curriculum to encompass these missing languages. Your feedback is invaluable in steering the site's growth, and we are dedicated to ensuring a more inclusive platform that caters to various coding interests. Thank you for your understanding and patience as we strive to enhance the learning experience for all users.<p>
                </div>

                <div class="buttonback">
                    <a href="slider.php">Back!</a>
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
<script src="../js/comingsoon.js"></script>
</html>