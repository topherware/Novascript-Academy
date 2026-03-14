<?php
session_start();
$_SESSION = [];
session_unset();
session_destroy();
header("location: index.php");
setcookie('id', '', time() - 3600);
setcookie('email', '', time() - 3600);
exit;
?>