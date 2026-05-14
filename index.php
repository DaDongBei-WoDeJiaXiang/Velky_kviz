<?php
$otazky = [
    "Kdo je nejvíc hot ředitel na naší škole?",
    "Kolik tříd dohromady máme ve škole?",
    "Jak se jmenuje pizza s ananasem?",
    "Jak se nazývá fiktivní idealní svět?",
    "Co znamená španělsky amigo?",
    "Jak se jmenuje Marek?",
    "Kolik počítačů máme ve třídě?",
    "Je školník na této škole zbytečný?",
    "Kolik je (3+6)*0+75-4+30*2-62+81-100?",
    "Jak se jmenuje prezident ČR?"
];
?>

<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kvíz</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Kvíz znalostí</h1>

    <form action="vysledek.php" method="post">

        <?php foreach($otazky as $index => $otazka): ?>
            <div class="question">
                <label>
                    <?= ($index + 1) . ". " . $otazka ?>
                </label>

                <input 
                    type="text" 
                    name="odpovedi[]"
                    required
                >
            </div>
        <?php endforeach; ?>

        <button type="submit">Odeslat kvíz</button>

    </form>
</div>

</body>
</html>