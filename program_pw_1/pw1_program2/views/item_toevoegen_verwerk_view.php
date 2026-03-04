<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Toevoegen verwerk</title>
    <link rel="stylesheet" href="https://cdn.simplecss.org/simple.min.css">
</head>
<body>
<a href="uitlog.php"><button>Log uit</button></a>
<h1>Vondst toevoegen...</h1>

<h3><?=$resultaat?></h3>
<h3><?=implode(', ', $problem)?></h3>

<a href="index.php">Naar overzicht</a> <br/>
<a href="item_toevoegen.php">Nog een item toevoegen</a>

</body>
</html>