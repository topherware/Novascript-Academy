<?php

$conn = mysqli_connect("localhost", "root", "", "novascript");

function signup($data){
    global $conn;

    $name = strtolower(stripslashes($data["name"]));
    $email = mysqli_real_escape_string($conn, $data["email"]);
    $password = mysqli_real_escape_string($conn, $data["password"]);
    $confirm = mysqli_real_escape_string($conn, $data["confirm"]);

    $result = mysqli_query($conn, "SELECT email FROM users WHERE email = '$email'");

    if(mysqli_fetch_assoc($result)){
        return false;
    }

    if (!isset($data['agree'])){
        return false;
    }

    if ($password !== $confirm) {
        return false;
    }


    $password = password_hash($password, PASSWORD_DEFAULT);

    mysqli_query($conn, "INSERT INTO users VALUES('', '$name', '$email', '$password')");

    return mysqli_affected_rows($conn);
}

?>