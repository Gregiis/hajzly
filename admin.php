<?php
include "auth.php";
include "dbs.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST["schvalit_wc_id"])) {
        $stmt = $db->prepare("UPDATE zachody SET schvaleno = 1 WHERE id = ?");
        $stmt->execute([$_POST["schvalit_wc_id"]]);
        header("location: admin.php");
        exit;
    }
    if (isset($_POST["smazat_wc_id"])) {
        $stmt = $db->prepare("DELETE FROM zachody WHERE id = ?");
        $stmt->execute([$_POST["smazat_wc_id"]]);
        header("location: admin.php");
        exit;
    }
}

$zadosti = $db->query("SELECT * FROM zachody WHERE schvaleno = 0 ORDER BY id DESC")->fetchAll();
$schvalene_wc = $db->query("SELECT * FROM zachody WHERE schvaleno = 1 ORDER BY id DESC")->fetchAll();

$phone = $db->query("SELECT phone FROM settings WHERE ID_settings=1")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrace</title>
</head>
<body>

    <h1>Administrace</h1>
    <p>Přihlášen: <strong><?= htmlspecialchars($_SESSION["username"]); ?></strong></p>
    <p>
        <a href="index.php">Zpět na web</a> |
        <a href="uzivatele.php">Uživatelé</a> |
        <a href="upravit_kontakt.php">Kontakt</a> |
        <a href="logout.php">Odhlásit</a>
    </p>

    <hr>
    <h2>Žádosti o přidání záchodu (čekající)</h2>
    <?php if (!$zadosti): ?>
        <p>Žádné nové žádosti ke schválení.</p>
    <?php else: ?>
        <?php foreach ($zadosti as $z): ?>
            <div>
                <strong><?= htmlspecialchars($z["nazev"]); ?></strong> (<?= htmlspecialchars($z["mesto"]); ?>) – 
                <?= $z["zdarma"] == 1 ? "Zdarma" : "Placené"; ?>, 
                <?= $z["bezbarierove"] == 1 ? "Bezbariérové" : "Se schody"; ?>

                <form method="POST" style="display:inline;">
                    <input type="hidden" name="schvalit_wc_id" value="<?= $z["id"]; ?>">
                    <button type="submit">Schválit</button>
                </form>
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="smazat_wc_id" value="<?= $z["id"]; ?>">
                    <button type="submit" onclick="return confirm('Opravdu zamítnout a smazat?');">Zamítnout</button>
                </form>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <hr>
    <h2>Schválené záchody</h2>
    <?php if (!$schvalene_wc): ?>
        <p>Zatím žádné schválené záchody.</p>
    <?php else: ?>
        <?php foreach ($schvalene_wc as $wc): ?>
            <div>
                <strong><?= $wc["nazev"]; ?></strong> <?=$wc["mesto"]; ?> – 
                <?= $wc["zdarma"] == 1 ? "Zdarma" : "Placené"; ?>, 
                <?= $wc["bezbarierove"] == 1 ? "Bezbariérové" : "Se schody"; ?>

                <form method="POST" style="display:inline;">
                    <input type="hidden" name="smazat_wc_id" value="<?= $wc["id"]; ?>">
                    <button type="submit" onclick="return confirm('Smazat tento záchod?');">Smazat</button>
                </form>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
    <hr>
    <?php if (!empty($phone)): ?>
        <hr>
        <p><strong>Kontakt: </strong><?=$phone; ?></p>
    <?php endif; ?>

</body>
</html>
