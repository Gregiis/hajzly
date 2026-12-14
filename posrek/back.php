<?php 
    session_start();
    include "db.php";

    /*
    if (!isset($_SESSION["user"])) {
        header("Location: posrek.php");
        exit;
    }
    */
    $_SESSION["user"] = "Test";

    if (isset($_GET["type"])) {
        if ($_GET["type"] == "review") {
            $wc_id = $_POST["wc_id"];
            $user = $_SESSION["user"];
            $review = $_POST["review"];
            $rating = $_POST["rating"];
            $img = "";

            if (isset($_FILES["img"]) AND ($_FILES["img"]["error"] == 0)) {
                if (!is_dir("uploads")) {
                    mkdir("uploads");
                }
                $img = time() . "_" . basename($_FILES["img"]["name"]);
                move_uploaded_file($_FILES["img"]["tmp_name"], "uploads/" . $img);
            }

            $sql = "INSERT INTO posrek (wc_id, user, review, rating, img) VALUES (:wc_id, :user, :review, :rating, :img)";
            $con = $db->prepare($sql);
            $con->bindValue(":wc_id", $wc_id, PDO::PARAM_INT);
            $con->bindValue(":user", $user, PDO::PARAM_STR);
            $con->bindValue(":review", $review, PDO::PARAM_STR);
            $con->bindValue(":rating", $rating, PDO::PARAM_INT);
            $con->bindValue(":img", $img, PDO::PARAM_STR);
            $con->execute();

            header("Location: posrek.php");
        }elseif ($_GET["type"] == "add") {
            header("Location: posrek.php");
        }
    }
?>