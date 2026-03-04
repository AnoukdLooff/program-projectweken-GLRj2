<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username = $_POST['username'];
    $password = $_POST['password'];

    if (strlen($username) > 0 && strlen($password) > 0) {

        $password = sha1($password);

        $query = "SELECT * FROM Gebruikers ";
        $query .= "WHERE username = '$username' AND password = '$password'";

        $stmt = $conn->prepare($query);

        try {
            $stmt->execute();
            echo '<script>alert("Je bent ingelogd");</script>';
            session_start();
            $_SESSION['username'] = $username;
            header('Location: index.php');
        }
        catch (PDOException $e) {
            echo '<script>alert("Gebruikersnaam en/of wachtwoord onjuist");</script>';
        }
    }

}

include 'views/inlog_verwerk_view.php';