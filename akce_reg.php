<?php
session_start();
include "dbs.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username == "" || $email == "" || $password == "") {
        $_SESSION["error"] = "Vyplňte všechna pole";
        header("location: prihlaseni.php");
        exit;
    }

    $sql = "SELECT ID_users FROM users WHERE username = :username";
    $stmt = $db->prepare($sql);
    $stmt->bindValue(":username", $username);
    $stmt->execute();

    if ($stmt->fetch()) {
        $_SESSION["error"] = "Uživatelské jméno už existuje";
        header("location: prihlaseni.php");
        exit;
    }

    $heslo_hash = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, email, password, role) VALUES (:username, :email, :password, 'user')";
    $stmt = $db->prepare($sql);
    $stmt->bindValue(":username", $username);
    $stmt->bindValue(":email", $email);
    $stmt->bindValue(":password", $heslo_hash);
    $stmt->execute();

    $_SESSION["uspech"] = "Účet byl vytvořen";
    header("location: prihlaseni.php");
    exit;
}

header("location: prihlaseni.php");
exit;
?>
