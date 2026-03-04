<?php
$servername = '127.0.0.1';
$username   = 'db102866';
$password   = 'C7X4D0fZ-eTR@IOf';
$database   = '102866_PROGRAM2';

//PDO-opties
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,    //Fouten gooien als uitzonderingen
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,          //Fetch modus
    PDO::ATTR_EMULATE_PREPARES   => false                      //Echte prepared statements
];

try{
    $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password, $options);
    //set the PDO error mode to exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    //echo "Connected successfully";
}catch(PDOException $e){
    die ("Connection failed: " . $e->getMessage());
}