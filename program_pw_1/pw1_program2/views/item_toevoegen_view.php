<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="https://cdn.simplecss.org/simple.min.css">
    <title>Agenda Item Toevoegen</title>
</head>
<body>
<a href="uitlog.php"><button>Log uit</button></a>
<h1>Nieuwe vondst toevoegen</h1>

<form action="item_toevoegen_verwerk.php" method="POST">

    <!-- Titel -->
    <label for="titel">Titel vondst:</label>
    <input type="text" id="titel"  name="titel"/>
    <br/><br/>

    <!-- Type -->
    <label for="type">Type vondst:</label>
    <input type="text" id="type"  name="type"/>
    <br/><br/>

    <!-- Beschrijving -->
    <label for="beschrijving">Beschrijving:</label>
    <textarea id="beschrijving" name="beschrijving"> </textarea>
    <br/><br/>

    <!-- Datum -->
    <label for="datum">Datum vondst:</label>
    <input type="date" id="datum" name="datum" value="<?=date('Y-m-d')?>"/>
    <br><br>

    <!-- URL -->
    <label for="url">URL bestand:</label>
    <input type="text" id="url" name="url">
    <br><br>

    <!-- Submit Button -->
    <button type="submit">Item Toevoegen</button>

</form>
</body>
</html>
