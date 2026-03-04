<?php
require 'config.php';
include_once 'session.inc.php';

$ID = $_GET['ID'];

try {
    $query = "DELETE FROM DigitaleVondsten WHERE id = :ID";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':ID', $ID);
    $stmt->execute();

    if ($stmt->rowCount()) {
        $resultaat = "Het item is verwijderd";
    } else {
        $resultaat = "Er is iets fout gegaan, we hebben het item niet kunnen verwijderen";
    }
    include 'views/item_verwijderen_verwerk_view.php';
} catch (PDOException $e) {
    echo "<p>OEPS</p>";
    echo "<p>Query: " . $query . "</p>\n";
    echo "<p>Error: " . $e->getMessage() . "</p>\n";
    exit;
}