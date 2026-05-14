<?php
$spravneOdpovedi = [
    "petr pudivítr",
    "20",
    "hawaj",
    "utopie",
    "kamarád",
    "Marek",
    "17",
    "ano",
    "81",
    "petr pavel"
];

$uzivatelOdpovedi = $_POST["odpovedi"];

$pocetSpravnych = 0;

foreach($spravneOdpovedi as $index => $spravna) {

    $odpoved = strtolower(trim($uzivatelOdpovedi[$index]));

    if($odpoved == $spravna) {
        $pocetSpravnych++;
    }
}

$celkem = count($spravneOdpovedi);

if($pocetSpravnych >= 8) {
    $text = "Jsi génius!!!!!!!";
    $obrazek = "img/good.png";
}
elseif($pocetSpravnych >= 5) {
    $text = "Ok";
    $obrazek = "img/medium.png";
}
else {
    $text = "Posrals to";
    $obrazek = "img/bad.png";
}

?>

<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Výsledek</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container result">

    <h1>Výsledek kvízu</h1>

    <h2>
        Máš <?= $pocetSpravnych ?> správných odpovědí z <?= $celkem ?>
    </h2>

    <p><?= $text ?></p>

    <img src="<?= $obrazek ?>" alt="Výsledek">

    <br><br>

    <a href="index.php" class="btn">Zkusit znovu</a>

</div>

</body>
</html>