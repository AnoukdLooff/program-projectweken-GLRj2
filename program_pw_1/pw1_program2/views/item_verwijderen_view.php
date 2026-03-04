<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="https://cdn.simplecss.org/simple.min.css">
    <title>Verwijderen</title>
</head>
<body>
<a href="uitlog.php"><button>Log uit</button></a>
<h1>Item</h1>
<?php if ($item) { ?>
    <table>
        <tr>
            <th>Titel</th>
            <th>Type vondst</th>
            <th>Beschrijving</th>
            <th>Datum vondst</th>
            <th>URL met info</th>
        </tr>
        <tr>
            <td><?=$item['titel']?></td>
            <td><?=$item['type']?></td>
            <td><?=$item['beschrijving']?></td>
            <td><?=$item['gevonden_op']?></td>
            <td><?=$item['bestand_url']?></td>
        </tr>
    </table>
<?php } else { ?>
    <p>Geen resultaat gevonden.</p>
<?php } ?>
<hr>
<p>Weet je zeker dat je dit item wilt verwijderen? <a href="item_verwijderen_verwerk.php?ID=<?=$item['id']?>"><button>Ja</button></a> <a href="index.php"><button>Nee</button></a></p>

</body>
</html>