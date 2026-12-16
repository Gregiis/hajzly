<?php
session_start();
include "dbs.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"] ?? "";
    $password = $_POST["password"] ?? "";

    $sql = "SELECT * FROM users WHERE username = :username";
    $stmt = $db->prepare($sql);
    $stmt->bindValue(":username", $username);
    $stmt->execute();
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user["password"])) {
        $_SESSION["user_id"] = $user["ID_users"];
        $_SESSION["username"] = $user["username"];
        $_SESSION["role"] = $user["role"];

        if ($user["role"] == "admin") {
            header("location: admin.php");
        } else {
            header("location: index.php");
        }
        exit;
    } else {
        $_SESSION["error"] = "Špatné jméno nebo heslo";
        header("location: prihlaseni.php");
        exit;
    }
}

header("location: prihlaseni.php");
exit;
?>
