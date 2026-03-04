<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="https://cdn.simplecss.org/simple.min.css">
    <title>Inloggen</title>
</head>
<body>
    <h1>Log in</h1>
    <form action="inlog_verwerk.php" method="POST">
        <label for="username">Gebruikersnaam</label>
        <input type="text" id="username" name="username" required>

        <label for="password">Wachtwoord</label>
        <input type="password" id="password" name="password" required>

        <input type="submit" value="Inloggen">
    </form>
    <hr>
    <h3>Inlog</h3>
    <p>Gebruikersnaam: FHinlog</p>
    <p>Wachtwoord: loginFH</p>
</body>
</html>