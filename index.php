<?php
session_start();
require "dbs.php";

$jePrihlasen = isset($_SESSION["user_id"]);
$jeAdmin = $jePrihlasen && ($_SESSION["role"] ?? "") === "admin";
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mapa záchodů</title>
</head>
<body>

    <div>
        <h2>Veřejné záchody</h2>
        <?php if ($jeAdmin): ?>
            <a href="admin.php">Administrace</a> |
        <?php endif; ?>
        <?php if ($jePrihlasen): ?>
            Přihlášen: <strong><?= htmlspecialchars($_SESSION["username"]); ?></strong>
            (<a href="logout.php">Odhlásit</a>)
        <?php else: ?>
            <a href="prihlaseni.php">Přihlásit / Registrovat</a>
        <?php endif; ?>
    </div>

    <hr>

    <?php if ($jePrihlasen): ?>
        <h3><?= $jeAdmin ? "Přidat nový záchod (Admin)" : "Navrhnout nový záchod"; ?></h3>
        <div id="zprava"></div>
        <form id="formular-wc">
            <input type="text" id="novy-nazev" placeholder="Název / Ulice" required>
            <input type="text" id="nove-mesto" placeholder="Město" required>
            <label><input type="checkbox" id="nove-zdarma"> Zdarma</label>
            <label><input type="checkbox" id="nove-bezbarierove"> Bezbariérové</label>
            <button type="submit">
                <?= $jeAdmin ? "Přidat záchod rovnou" : "Odeslat žádost ke schválení"; ?>
            </button>
        </form>
    <?php else: ?>
        <p>Pro odeslání žádosti o přidání nového záchodu se prosím <a href="prihlaseni.php">přihlaste</a>.</p>
    <?php endif; ?>

    <hr>

    <input type="text" id="hledat" placeholder="Hledat město nebo ulici...">
    <div id="vysledky">Načítám záchody...</div>

    <script>
        let zachody = [];

        async function nactiZachody() {
            const odpoved = await fetch('api.php');
            zachody = await odpoved.json();
            vykresliVysledky();
        }

        const formular = document.getElementById('formular-wc');
        if (formular) {
            formular.addEventListener('submit', async (e) => {
                e.preventDefault();

                const novyZaznam = {
                    nazev: document.getElementById('novy-nazev').value,
                    mesto: document.getElementById('nove-mesto').value,
                    zdarma: document.getElementById('nove-zdarma').checked,
                    bezbarierove: document.getElementById('nove-bezbarierove').checked
                };

                const res = await fetch('api.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(novyZaznam)
                });

                const odpoved = await res.json();
                const zpravaEl = document.getElementById('zprava');

                if (odpoved.schvaleno == 1) {
                    zpravaEl.innerHTML = '<p><strong>Záchod byl přidán na web.</strong></p>';
                } else {
                    zpravaEl.innerHTML = '<p><strong>Žádost o přidání byla odeslána.</strong></p>';
                }

                e.target.reset();
                nactiZachody();
            });
        }

        function vykresliVysledky() {
            const text = document.getElementById('hledat').value.toLowerCase();
            const vyfiltrovane = zachody.filter(wc => 
                wc.nazev.toLowerCase().includes(text) || wc.mesto.toLowerCase().includes(text)
            );

            if (vyfiltrovane.length === 0) {
                document.getElementById('vysledky').innerHTML = '<p>Žádné záchody nenalezeny.</p>';
                return;
            }

            document.getElementById('vysledky').innerHTML = vyfiltrovane.map(wc => `
                <div>
                    <strong>${wc.nazev}</strong> (${wc.mesto}) – 
                    ${wc.zdarma == 1 ? 'Zdarma' : 'Placené'}, 
                    ${wc.bezbarierove == 1 ? 'Bezbariérové' : 'Se schody'}
                </div>
            `).join('');
        }

        document.getElementById('hledat').addEventListener('input', vykresliVysledky);
        nactiZachody();
    </script>
</body>
</html>
