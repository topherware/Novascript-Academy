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

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NovaScript Academy</title>
    <link rel="stylesheet" href="../css/index.css">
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
        <div class="gallery">
            <div class="kiri">
                <div class="tulisan">
                    <div class="maintext">
                        <h1>Ready to Make Your Own Website?</h1>
                        <h1>Learn How to Code in NovaScript Academy</h1>
                    </div>
                    <div class="bodytext">
                        <h2>We don't just teach how to create a website. We also teach how to create code effectively and efficiently. You can also add your new relations here.</h2>
                    </div>
                </div>
                <div class="tombol">
                    <a href="signin.php">Get Started!</a>
                </div>
            </div>
            <div class="kanan">
                <img src="../img/gallery.png" alt="Programming">
            </div>
        </div>
        <div class="materi">
            <div class="materiinti">
                <div class="tulisanmateri">
                    <h1>Learning Material to #MasterCoding</h1>
                </div>
                <div class="logomateri">
                    <div class="barissatu">
                        <div class="html">
                            <img src="../img/html.png" alt="html">
                            <h2>HTML</h2>
                        </div>
                        <div class="css">
                            <img src="../img/css.png" alt="css">
                            <h2>CSS</h2>
                        </div>
                        <div class="javascript">
                            <img src="../img/javascript.png" alt="javascript">
                            <h2>JavaScript</h2>
                        </div>
                    </div>
                    <div class="barisdua">
                        <div class="python">
                            <img src="../img/python.png" alt="python">
                            <h2>Python</h2>
                        </div>
                        <div class="java">
                            <img src="../img/java.png" alt="java">
                            <h2>Java</h2>
                        </div>
                        <div class="swift">
                            <img src="../img/swift.png" alt="swift">
                            <h2>Swift</h2>
                        </div>
                    </div> 
                </div>
            </div>
            <div class="materipop">
                <div class="htmlpop">
                    <div class="close">
                        <i class="fa-solid fa-xmark"></i>
                    </div>
                    <div class="materihtml">
                        <div class="kepalahtml">
                            <div class="gambar">
                                <img src="../img/html.png" alt="html">
                            </div>
                            <div class="judulhtml">
                                <h1>HTML</h1>
                            </div>
                        </div>
                        <div class="bodyhtmls">
                            <p> HTML, or HyperText Markup Language, is the fundamental language of web pages. It structures content for the internet, enabling text, images, and links to create web pages. It defines how information is presented but doesn't encompass styling or functionality on its own.</p>
                        </div>

                        
                    </div>
                </div>
                <div class="csspop">
                    <div class="close">
                        <i class="fa-solid fa-xmark"></i>
                    </div>
                    <div class="matericss">
                        <div class="kepalacss">
                            <div class="gambar">
                                <img src="../img/css.png" alt="css">
                            </div>
                            <div class="judulcss">
                                <h1>CSS</h1>
                            </div>
                        </div>
                        <div class="bodycss">
                            <p>CSS (Cascading Style Sheets) enhances the appearance of web content created with HTML. It defines colors, layouts, fonts, and styles, separating design from HTML's structure. By targeting HTML elements, classes, or IDs, CSS ensures consistent and visually appealing presentation across various devices and screen sizes.</p>
                        </div>
                        
                    </div>
                </div>
                <div class="jspop">
                    <div class="close">
                        <i class="fa-solid fa-xmark"></i>
                    </div>
                    <div class="materijs">
                        <div class="kepalajs">
                            <div class="gambar">
                                <img src="../img/javascript.png" alt="javascript">
                            </div>
                            <div class="juduljs">
                                <h1>JavaScript</h1>
                            </div>
                        </div>
                        <div class="bodyjs">
                            <p>JavaScript is a versatile scripting language used to create dynamic website interactivity. It enables functions, animations, and behavior changes within web pages. As a client-side language, it manipulates HTML/CSS, responding to user actions, validating forms, and facilitating complex actions, enhancing user experiences on the web.</p>
                        </div>

                        
                    </div>
                </div>
                <div class="pythonpop">
                    <div class="close">
                        <i class="fa-solid fa-xmark"></i>
                    </div>
                    <div class="materipython">
                        <div class="kepalapython">
                            <div class="gambar pythonui">
                                <img src="../img/python.png" alt="python">
                            </div>
                            <div class="judulpython">
                                <h1>Python</h1>
                            </div>
                        </div>
                        <div class="bodypython">
                            <p>Python is a high-level, versatile programming language known for its readability and simplicity. It supports various paradigms like object-oriented and functional programming. Loved for its clear syntax and vast libraries, Python is used in web development, data analysis, AI, scientific computing, automation, and more, making it popular among beginners and professionals alike.</p>
                        </div>

                        
                    </div>
                </div>
                <div class="javapop">
                    <div class="close">
                        <i class="fa-solid fa-xmark"></i>
                    </div>
                    <div class="materijava">
                        <div class="kepalajava">
                            <div class="gambar">
                                <img src="../img/java.png" alt="java">
                            </div>
                            <div class="juduljava">
                                <h1>Java</h1>
                            </div>
                        </div>
                        <div class="bodyjava">
                            <p>Java is a robust, object-oriented programming language renowned for its platform independence. It uses a "write once, run anywhere" approach, allowing code to run on any device with a Java Virtual Machine (JVM). Widely used in enterprise applications, Android development, and big data processing, Java offers strong libraries and scalability.</p>
                        </div>
                    </div>
                </div>
                <div class="swiftpop">
                    <div class="close">
                        <i class="fa-solid fa-xmark"></i>
                    </div>
                    <div class="materiswift">
                        <div class="kepalaswift">
                            <div class="gambar">
                                <img src="../img/swift.png" alt="swift">
                            </div>
                            <div class="judulswift">
                                <h1>Swift</h1>
                            </div>
                        </div>
                        <div class="bodyswift">
                            <p>Swift is a powerful, user-friendly programming language developed by Apple for iOS, macOS, watchOS, and tvOS app development. It combines speed with safety, offering modern features like optionals, closures, and type inference. Its concise syntax, memory management, and interoperability make it popular among developers for building Apple ecosystem applications.</p>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
        <div class="fitur">
            <div class="tulisanfitur">
                <h1>Check Out The Features We Have to Help Your Learning Process!</h1>
            </div>
            <div class="logofitur">
                <div class="roadmap">
                    <img src="../img/roadmap.png" alt="roadmap">
                    <h2>Roadmap</h2>
                </div>
                <div class="video">
                    <img src="../img/video.png" alt="video">
                    <h2>Video</h2>
                </div>
                <div class="community">
                    <img src="../img/community.png" alt="community">
                    <h2>Community</h2>
                </div>
                <div class="question">
                    <img src="../img/question.png" alt="question">
                    <h2>Question</h2>
                </div>
            </div>
        </div>
        <div class="join">
            <div class="containerjoin">
                <div class="kirijoin">
                    <div class="tulisanjoin">
                        <div class="utamajoin">
                            <h1>Want to Know More?</h1>
                            <h1>Register Yourself Now</h1>
                        </div>
                        <div class="bodyjoin">
                            <h2>Are you curious about coding? Want to learn to be a programmer? NovaScript is the answer! Register now and join NovaScript Academy!</h2>
                        </div>
                    </div>
                    <div class="tomboljoin">
                        <a href="signin.php">Try Now!</a>
                    </div>
                </div>
                <div class="kananjoin">
                    <img src="../img/join.png" alt="Programming">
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
<script src="../js/index.js"></script>
</html>