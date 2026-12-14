<?php
    session_start();
    include "db.php";
    $sql = "SELECT * FROM posrek ORDER BY id DESC";
    $con = $db->prepare($sql);
    $con->execute();
    $data = $con->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="posrek.css">
    <script src="posrek.js" defer></script>
</head>
<body>
    <div id="all"></div>
    <div class="wc" id="1"></div>
    <div class="wc" id="2"></div>
    <div class="wc" id="3"></div>
    <div id="recenze">
        <button class="close">x</button>
        <p id="prumer"></p>
        <form action="back.php?type=review" method="post" enctype="multipart/form-data">
            <input type="hidden" name="wc_id" id="wc_id">
            <label for="rating">Hodnocení:</label>
            <select name="rating" id="rating">
                <option value="5">5 ★★★★★</option>
                <option value="4">4 ★★★★☆</option>
                <option value="3">3 ★★★☆☆</option>
                <option value="2">2 ★★☆☆☆</option>
                <option value="1">1 ★☆☆☆☆</option>
            </select>
            <textarea id="review" name="review" placeholder="napis recenzi"></textarea>
            <label for="img_review">Vyber obrázek:</label>
            <input type="file" name="img" id="img_review" accept="image/*">
            <input type="submit" value="submit" class="submit">
        </form>
        <div id="seznam_recenzi">
            <?php
                foreach ($data as $item) {
                    $stars = str_repeat("★", $item["rating"]) . str_repeat("☆", 5 - $item["rating"]);
                    echo '<div class="recenze_item" data-wc="' . $item["wc_id"] . '" data-rating="' . $item["rating"] . '">';
                    echo '<p class="recenze_user">' . htmlspecialchars($item["user"]) . '</p>';
                    echo '<p>Hodnocení: ' . $item["rating"] . " ". $stars . '</p>';
                    echo '<p>' . htmlspecialchars($item["review"]) . '</p>';
                    if (!empty($item["img"])) {
                        echo '<img src="uploads/' . htmlspecialchars($item["img"]) . '" class="recenze_img">';
                    }
                    echo '</div>';
                }
            ?>
        </div>
        <div id="strankovani"></div>
    </div>
    <div id="add">
        <button class="close">x</button>
        <p></p>
        <form action="back.php?type=add" method="post" enctype="multipart/form-data">
            <textarea id="adresa" name="adresa" placeholder="napis adresu zachodu"></textarea>
            <label for="img_add">Vyber obrázek:</label>
            <input type="file" name="img" id="img_add" accept="image/*">
            <input type="submit" value="submit" class="submit">
        </form>
    </div>
</body>
</html>