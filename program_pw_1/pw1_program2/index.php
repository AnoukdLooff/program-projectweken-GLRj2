<?php
require 'config.php';
include_once 'session_knop_check.php';

try {
    $query = "SELECT * FROM DigitaleVondsten";
    $stmt = $conn->prepare($query);
    $stmt->execute();

// Haal alle resultaten op in een array
    $resultaten = $stmt->fetchAll();

// Aantal resultaten tellen
    $aantalRijen = count($resultaten);

    include 'views/index_view.php';

} catch (PDOException $e) {
    // Foutafhandeling als de query niet wordt uitgevoerd
    echo "<p>FOUT!</p>";
    echo "<p>Query: " . $query . "</p>";
    echo "<p>Foutmelding: " . $e->getMessage() . "</p>";
    exit;
}
