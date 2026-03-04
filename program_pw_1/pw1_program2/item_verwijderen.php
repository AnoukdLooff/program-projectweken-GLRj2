<?php
require 'config.php';
include_once 'session.inc.php';

$ID = $_GET['ID'];

$query = "SELECT * FROM DigitaleVondsten WHERE id = :ID";
$stmt = $conn->prepare($query);
$stmt->bindParam(":ID", $ID);
$stmt->execute();

$item = $stmt->fetch();

include 'views/item_verwijderen_view.php';