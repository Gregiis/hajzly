<?php
  require 'db.php';
  $sql = "SELECT * FROM posrek";
  $con = $db->prepare($sql);
  $con->execute();
  $zachody = $con->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="cs">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mapa Prahy</title>
  <link rel="stylesheet" href="styles.css">
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
</head>
<body>
  <div id="list">
    <?php foreach ($zachody as $z): ?>
      <div id="wc">
        <?php
          $url = 'https://www.google.com/maps/dir/?api=1&destination=' . urlencode($z['adress'] . ', Praha') . '&travelmode=walking';
        ?>
        <a href="<?= $url ?>" target="_blank" rel="noopener"><?= $z["adress"] ?></a>
      </div>
    <?php endforeach; ?>
  </div>
  <div id="map">
    <button id="btnPoloha">Moje poloha</button>
  </div>
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <script src="script.js"></script>
  
</body>
</html>