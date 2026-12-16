<?php
    session_start();

    if (!isset($_SESSION["user_id"])) {
        header("location: prihlaseni.php");
        exit;
    }

    if ($_SESSION["role"] != "admin") {
        header("location: index.php");
        exit;
    }
?>