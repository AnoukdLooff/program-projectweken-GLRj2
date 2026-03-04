<?php
require 'config.php';

$tn_map = "deepsea_thumbnails";

$query = "SELECT * FROM deepsea";
$stmt = $conn->prepare($query);
$stmt->execute();

$resultaat = $stmt->fetchAll();

$aantalRijen = count($resultaat);


include 'views/overzicht_view.php';