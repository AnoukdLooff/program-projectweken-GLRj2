<?php
//
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// database logingegevens
//(Vul hier jouw databasegegevens in)
$servername = '127.0.0.1';
$username   = '102866_pw';
$password   = 'f61s3~1Yg';
$database   = '102866_PROJECTWEEK';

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

