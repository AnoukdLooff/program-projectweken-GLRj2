<?php
require 'config.php';

$map = "deepsea";

if (!isset($_GET['ID'])) {
    die("Geen vis geselecteerd");
}

$query = "SELECT * FROM deepsea WHERE ID = :id";
$stmt = $conn->prepare($query);
$stmt->execute([":id" => $_GET['ID']]);

$vis = $stmt->fetch();



include 'views/detail_view.php';