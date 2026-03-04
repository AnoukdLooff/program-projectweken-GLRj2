<?php
require 'config.php';

//de knop kan laten wisselen op basis van of je ingelogd bent of niet.
session_start();

if (!isset($_SESSION['username'])) {
    $inOfUit = "Log in";
    $inOfUitLink = "inlog.php";
} else if (isset($_SESSION['username'])) {
    $inOfUit = "Log uit";
    $inOfUitLink = "uitlog.php";
}