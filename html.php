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
    <title>HTML</title>
    <link rel="shortcut icon" href="../img/logo.png" type="image/x-icon">
    <link rel="stylesheet" href="../css/html.css">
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

        <div class="headermateri">
            <div class="containerheader">
                <div class="gambarheader">
                    <img src="../img/html.png" alt="html">
                </div>
                <div class="judulmateri">
                    <h1>HTML</h1>
                </div>
            </div>
        </div>

        <div class="materi">
            <div class="video">
                <hr>
                <div class="judul">
                    <h1>Video Based Learning</h1>
                </div>
                <div class="materihtml">
                    <div class="html satu">
                        <a href="https://www.youtube.com/watch?v=NBZ9Ro6UKV8&list=PLFIM0718LjIVuONHysfOK0ZtiqUWvrx4F&pp=iAQB" target="_blank">
                            <div class="gambar satu">
                                <img src="https://yt3.googleusercontent.com/ytc/AIf8zZToLn19JvRgWYEgfMAkCZs6MvY-VqJlj8ukG1BKoQ=s176-c-k-c0x00ffffff-no-rj" alt="web programming unpas">
                            </div>
                        </a>
                        <div class="judulhtmlsatu">
                            <h1>Web Programming UNPAS</h1>
                        </div>
                    </div>
                    <div class="html dua">
                        <a href="https://www.youtube.com/watch?v=kUMe1FH4CHE&list=PLWKjhJtqVAbnSe1qUNMG7AbPmjIG54u88&pp=iAQB" target=_blank>
                            <div class="gambar dua">
                                <img src="https://yt3.googleusercontent.com/ytc/AIf8zZTDkajQxPa4sjDOW-c3er1szXkSAO-H9TiF4-8u_Q=s176-c-k-c0x00ffffff-no-rj" alt="freecodecamp.org">
                            </div>
                        </a>
                        <div class="judulhtmldua">
                            <h1>FreeCodeCamp.org</h1>
                        </div>
                    </div>
                    <div class="html tiga">
                        <a href="https://youtu.be/qz0aGYrrlhU?si=JFZJaYwuKdZ2hud6" target="_blank">
                            <div class="gambar tiga">
                                <img src="https://yt3.googleusercontent.com/ebu9ZksIXw0tUWBZd6rtk-It8VGSk8AdfSI_eGR-fl6WGet9LnVPngNQCmjdLJeGXpuylwYInQ=s176-c-k-c0x00ffffff-no-rj" alt="programming with mosh">
                            </div>
                        </a>
                        <div class="judulhtmltiga">
                        <h1>Programming With Mosh</h1>
                        </div>
                    </div>
                </div>
            </div>

        
            <div class="documentation">
                <hr>
                <div class="judul">
                    <h1>Documentation</h1>
                </div>
                <div class="materihtml">
                    <div class="html satu">
                        <a href="https://www.w3schools.com/html/default.asp" target="_blank">
                            <div class="gambar satu">
                                <img src="https://static.wixstatic.com/media/44764b_8742a1151cb34cce9adf250e6bd49490~mv2.png/v1/fill/w_2048,h_2048,al_c/w3schools-2048.png" alt="w3school">
                            </div>
                        </a>
                        <div class="judulhtmlsatu">
                            <h1>W3Schools</h1>
                        </div>
                    </div>
                    <div class="html dua">
                        <a href="https://www.programiz.com/html" target="_blank">
                            <div class="gambar dua">
                                <img src="https://cdn.programiz.com/sites/tutorial2program/files/pc_logo.svg" alt="programiz">
                            </div>
                        </a>
                        <div class="judulhtmldua">
                            <h1>Programiz</h1>
                        </div>
                    </div>
                    <div class="html tiga">
                        <a href="https://developer.mozilla.org/en-US/docs/Learn/HTML" target="_blank">
                            <div class="gambar tiga">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/d/d2/MDN_Web_Docs_logo.svg/1200px-MDN_Web_Docs_logo.svg.png" alt="mozilla developer network">
                            </div>
                        </a>
                        <div class="judulhtmltiga">
                        <h1>Mozilla Developer Network</h1>
                        </div>
                    </div>
                </div>
            </div>
            </div>
            <div class="community">
                <hr>
                <div class="judul">
                    <h1>Community</h1>
                </div>
                <div class="materihtml">
                    <div class="html satu">
                        <a href="https://discord.gg/FYPdNtjU" target="_blank">
                            <div class="gambar satu">
                                <img src="../img/discord.png" alt="discord">
                            </div>
                        </a>
                        <div class="judulhtmlsatu">
                            <h1>Discord</h1>
                        </div>
                    </div>
                    <div class="html dua">
                        <a href="https://www.instagram.com/davidm_ai?utm_source=ig_web_button_share_sheet&igsh=OGQ5ZDc2ODk2ZA" target="_blank">
                            <div class="gambar dua">
                                <img src="../img/instagram.png" alt="instagram">
                            </div>
                        </a>
                        <div class="judulhtmldua">
                            <h1>Instagram</h1>
                        </div>
                    </div>
                    <div class="html tiga">
                        <a href="https://www.youtube.com/@freecodecamp" target="_blank">
                            <div class="gambar tiga">
                                <img src="../img/youtube.png" alt="youtube">
                            </div>
                        </a>
                        <div class="judulhtmltiga">
                        <h1>YouTube</h1>
                        </div>
                    </div>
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
<script src="../js/html.js"></script>
</html>