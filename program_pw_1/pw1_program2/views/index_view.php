<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Future Heritage Foundation</title>
    <link rel="stylesheet" href="https://cdn.simplecss.org/simple.min.css">
</head>
<body>
<a href=<?=$inOfUitLink?>><button><?=$inOfUit?></button></a>
<h1>Future Heritage Foundation</h1>
<h2>Gevonden items</h2>
<a href="item_toevoegen.php"><button>Nieuw item</button></a>
<table>
    <tr>
        <th>Titel</th>
        <th>Type vondst</th>
        <th>Beschrijving</th>
        <th>Datum vondst</th>
        <th>URL met info</th>
        <th>Acties</th>
    </tr>
    <?php
    if($aantalRijen > 0) {
        foreach($resultaten as $rij) { ?>
            <tr>
                <td><?=$rij['titel']?></td>
                <td><?=$rij['type']?></td>
                <td><?=$rij['beschrijving']?></td>
                <td><?=$rij['gevonden_op']?></td>
                <td><?=$rij['bestand_url']?></td>
                <td><a href="item_aanpassen.php?ID=<?=$rij['id']?>">Aanpassen</a><br><a href="item_verwijderen.php?ID=<?=$rij['id']?>">Verwijderen</a></td>
            </tr>
            <?php
        }
    } else { ?>
        <tr>
            <td colspan='8'>Geen resultaten gevonden</td>
        </tr>
        <?php
    }
    ?>
</table>
</body>
</html>