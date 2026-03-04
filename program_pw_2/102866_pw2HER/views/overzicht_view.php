<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Overzicht</title>
</head>
<body>
<?php if ($aantalRijen > 0) { ?>
<ul>
    <?php foreach ($resultaat as $rij) { ?>
     <li>
         <strong>Naam: </strong> <?= $rij['Naam'] ?><br />
         <img src="<?=$tn_map.'/tn_'.$rij['Bestand']?>"/><br />
         <a href="detail.php?ID=<?= $rij['ID'] ?>">Bekijk deze vis</a>
     </li>
    <?php } ?>
</ul>
<?php } else { ?>
<p>Geen resultaten gevonden</p>
<?php } ?>

<a href="upload.php">Voeg een vis toe</a>
</body>
</html>
