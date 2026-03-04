<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Vis</title>
</head>
<body>
<?php if (!empty($vis)) { ?>
    <strong>Naam: </strong> <?= $vis['Naam'] ?><br />
    <img src="<?=$map.'/'.$vis['Bestand']?>" height="300px"/><br />
    <p>Type: <?= $vis['Type'] ?></p>
    <p>Omschrijving: <?= $vis['Omschrijving'] ?></p>

    <a href="index.php">Terug naar het overzicht</a>
<?php } else { ?>
    <p>Geen vis gevonden</p>
<?php } ?>
</body>
</html>
