<?php
    session_start();
    include "db.php";
    include "dbs.php";

    $sql = "SELECT * FROM posrek ORDER BY id DESC";
    $con = $db->prepare($sql);
    $con->execute();
    $data = $con->fetchAll(PDO::FETCH_ASSOC);

    $sql2 = "SELECT * FROM zachody where schvaleno = 1";
    $con2 = $db2->prepare($sql2);
    $con2->execute();
    $data2 = $con2->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="posrek.css">
    <script src="posrek.js" defer></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@2.0.0-beta.6/dist/leaflet.css">
	<script type="importmap">
		{"imports": {"leaflet": "https://cdn.jsdelivr.net/npm/leaflet@2.0.0-beta.6/dist/leaflet.js"}}
	</script>
</head>
<body>
    
	<div id="map"></div>
	<script type="module">
        import {LeafletMap, TileLayer, Marker, Circle, Polygon} from 'leaflet';
		const map = new LeafletMap('map').setView([50.0875, 14.4214], 13);
        new TileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(map);
        let marker = null;
        map.on('click', function (e) {
            const { lat, lng } = e.latlng;

            document.getElementById('lat').value = lat.toFixed(6);
            document.getElementById('lng').value = lng.toFixed(6);
            if (marker) {
                marker.setLatLng(e.latlng);
            } else {
                marker = new Marker(e.latlng).addTo(map);
                marker.getElement().style.filter = "grayscale(100%)";
            }
        });
        map.doubleClickZoom.disable();
        <?php 
            foreach ($data2 as $item2) {
                if (!empty($item2["lat"]) AND !empty($item2["lng"]AND $item2["schvaleno"] = 1)) {
                    echo "new Marker([" . $item2['lat'] . ", " . $item2["lng"] . "]).addTo(map).on('click', function() { show_reviews (" . $item2['id'] . ");});";
                }
            }
        ?>
        const markers = document.querySelectorAll(".leaflet-marker-icon");
        for (let j = 0; j < markers.length; j++) {
            markers[j].onclick = function () {
                for (let k = 0; k < markers.length; k++) {
                    markers[k].style.filter = "";
                }
                markers[j].style.filter = "hue-rotate(140deg)";
            };
        }
    </script>

    <!--<div class="wc" id="1"></div>
    <div class="wc" id="2"></div>
    <div class="wc" id="3"></div>-->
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
        <p id="pridat">Přidat wc v okolí</p>
        <form id="coord-form">
            <label>Zeměpisná šířka (lat):
                <input type="text" id="lat" name="lat" readonly />
            </label>
            <label>Zeměpisná délka (lng):
                <input type="text" id="lng" name="lng" readonly />
            </label>
            <button type="submit">Odeslat</button>
        </form>
        <form action="back.php?type=add" method="post" enctype="multipart/form-data">
            <textarea id="adresa" name="adresa" placeholder="napis adresu wc"></textarea>
            <label for="img_add">Vyber obrázek:</label>
            <input type="file" name="img" id="img_add" accept="image/*">
            <input type="submit" value="submit" class="submit">
        </form>
    </div>
</body>
</html>
