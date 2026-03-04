<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Upload</title>
</head>
<body>
    <form method="post" action="upload_verwerk.php" enctype="multipart/form-data">
        <label for="naam">Naam:</label>
        <input type="text" name="naam">
        <label for="bestand">Bestand:</label>
        <input type="file" name="bestand">
        <label for="type">Type:</label>
        <input type="text" name="type">
        <label for="omschrijving">Omschrijving</label>
        <input type="text" name="omschrijving">
        <input type="submit" name="verstuur" value="Verstuur">
    </form>
</body>
</html>