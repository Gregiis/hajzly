<?php
    include "dbs.php";
    session_start();


    $sql = "SELECT logo FROM settings WHERE ID_settings=1";
    $link = $db->query($sql)->fetchColumn();
?>

<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Přihlášení</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-4" style="max-width: 500px;">
        <?php if (isset($_SESSION["error"])): ?>
            <div class="alert alert-danger">
                <?= $_SESSION["error"]; ?>
            </div>
            <?php unset($_SESSION["error"]); ?>
        <?php endif; ?>
        
        <?php if (isset($_SESSION["uspech"])): ?>
            <div class="alert alert-success">
                <?= $_SESSION["uspech"]; ?>
            </div>
            <?php unset($_SESSION["uspech"]); ?>
        <?php endif; ?>

      
        <?php
        /* 
            if (!empty($link)) {
                echo '<img src="' . $link . '" width="50" alt="">';
            } 
        */
        ?> 
       
    

        
        
        <h2>Přihlášení</h2>
        <form action="akce_prihlas.php" method="POST">
            <label>uživatelské jméno:</label>
            <input type="text" name="username" class="form-control mb-3" required>
            <label>heslo:</label>
            <input type="password" name="password" class="form-control mb-3" required>
            <button class="btn btn-primary w-100">přihlásit</button>
        </form>
        <hr>
        <h2>Registrace</h2>
        <form action="akce_reg.php" method="POST">
            <label>uživatelské jméno:</label>
            <input type="text" name="username" class="form-control mb-2" required>
            <label>email:</label>
            <input type="email" name="email" class="form-control mb-2" required>
            <label>heslo:</label>
            <input type="password" name="password" class="form-control mb-3"required>
            <button class="btn btn-danger w-100">registrovat</button>
        </form>
    </div>
</body>
</html>