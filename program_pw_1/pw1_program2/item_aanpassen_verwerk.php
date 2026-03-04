<?php
require 'config.php';
include_once 'session.inc.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $ID = $_POST['ID'];
    $titel = trim($_POST['titel']);
    $type = trim($_POST['type']);
    $beschrijving = trim($_POST['beschrijving']);
    $datum = $_POST['datum'];
    $url = trim($_POST['url']);


    $sql = "UPDATE DigitaleVondsten
            SET titel = :titel, type = :type, beschrijving = :beschrijving, gevonden_op = :datum, bestand_url = :url
            WHERE id = :ID";

    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':titel', $titel);
    $stmt->bindParam(':type', $type);
    $stmt->bindParam(':beschrijving', $beschrijving);
    $stmt->bindParam(':datum', $datum);
    $stmt->bindParam(':url', $url);
    $stmt->bindParam(':ID', $ID, PDO::PARAM_INT);


    try {
        $stmt->execute();
        $resultaat = "{$titel} succesvol aangepast!<br>";
    } catch (PDOException $e) {
        $resultaat = "Er is een fout opgetreden bij het aanpassen van het item.<br>";
        echo $e->getMessage();
    }

} else {
    echo "Er is geen formulier gevonden.<br>";
}

include 'views/item_aanpassen_verwerk_view.php';
