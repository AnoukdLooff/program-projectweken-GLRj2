<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="https://cdn.simplecss.org/simple.min.css">
    <title>Aanpassen</title>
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

<form action="item_aanpassen_verwerk.php" method="POST">
    <input type="hidden" name="ID" value="<?= $item['id'] ?>" required>

    <!-- Titel -->
    <label for="titel">Titel vondst:</label>
    <input type="text" id="titel"  name="titel" value="<?= htmlspecialchars($item['titel']) ?>" required/>
    <br/><br/>

    <!-- Type -->
    <label for="type">Type vondst:</label>
    <input type="text" id="type"  name="type" value="<?= htmlspecialchars($item['type']) ?>"required/>
    <br/><br/>

    <!-- Beschrijving -->
    <label for="beschrijving">Beschrijving:</label>
    <textarea id="beschrijving" name="beschrijving" required><?= htmlspecialchars($item['beschrijving']) ?></textarea>
    <br/><br/>

    <!-- Datum -->
    <label for="datum">Datum vondst:</label>
    <input type="date" id="datum" name="datum" value="<?=date('Y-m-d', strtotime($item['gevonden_op']))?>" required/>
    <br><br>

    <!-- URL -->
    <label for="url">URL bestand:</label>
    <input type="text" id="url" name="url" value="<?= htmlspecialchars($item['bestand_url']) ?>" required>
    <br><br>

    <!-- Submit Button -->
    <button type="submit">Item Aanpassen</button>

</form>
<br><hr>


<a href="index.php"><button>Terug naar overzicht</button></a>
</body>
</html>