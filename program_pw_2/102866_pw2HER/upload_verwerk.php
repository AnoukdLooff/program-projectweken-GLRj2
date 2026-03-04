<?php
require('config.php');

$map = "deepsea";
$tn_map = "deepsea_thumbnails";
$bestand = $_FILES["bestand"];
$resultaat = "";
$problem = [];

if (move_uploaded_file($bestand["tmp_name"], $map . "/" . $bestand["name"])) {
    $resultaat = $bestand["name"] . " staat nu in " . $map;

    /*** THUMBNAILS ***/
    $info = getimagesize($map . "/" . $bestand["name"]);
    if ($info === false) die("Geen geldige afbeelding.");

    if ($info['mime'] == "image/png") {
        $origineel = imagecreatefrompng($map . "/" . $bestand["name"]);
        $thumb = imagecreatetruecolor(200, 200);
        imagecopyresampled($thumb, $origineel, 0, 0, 0, 0, 200, 200, $info[0], $info[1]);

        if (imagepng($thumb, $tn_map . "/tn_" . $bestand["name"])) {
            $resultaat .= "Thumbnail gemaakt: " . $tn_map . "/tn_" . $bestand["name"] . "<br />";
        }

        imagedestroy($thumb);
        imagedestroy($origineel);
    }
    else if ($info['mime'] == "image/jpeg") {
        $origineel = imagecreatefromjpeg($map . "/" . $bestand["name"]);
        $thumb = imagecreatetruecolor(200, 200);
        imagecopyresampled($thumb, $origineel, 0, 0, 0, 0, 200, 200, $info[0], $info[1]);

        if (imagejpeg($thumb, $tn_map . "/tn_" . $bestand["name"])) {
            $resultaat .= "Thumbnail gemaakt: " . $tn_map . "/tn_" . $bestand["name"] . "<br />";
        }

        imagedestroy($thumb);
        imagedestroy($origineel);
    }
    else if ($info['mime'] == "image/gif") {
        $origineel = imagecreatefromgif($map . "/" . $bestand["name"]);
        $thumb = imagecreatetruecolor(200, 200);
        imagecopyresampled($thumb, $origineel, 0, 0, 0, 0, 200, 200, $info[0], $info[1]);

        if (imagegif($thumb, $tn_map . "/tn_" . $bestand["name"])) {
            $resultaat .= "Thumbnail gemaakt: " . $tn_map . "/tn_" . $bestand["name"] . "<br />";
        }

        imagedestroy($thumb);
        imagedestroy($origineel);
    }
    else if ($info['mime'] == "image/jpg") {
        $origineel = imagecreatefromjpg($map . "/" . $bestand["name"]);
        $thumb = imagecreatetruecolor(200, 200);
        imagecopyresampled($thumb, $origineel, 0, 0, 0, 0, 200, 200, $info[0], $info[1]);

        if (imagejpg($thumb, $tn_map . "/tn_" . $bestand["name"])) {
            $resultaat .= "Thumbnail gemaakt: " . $tn_map . "/tn_" . $bestand["name"] . "<br />";
        }

        imagedestroy($thumb);
        imagedestroy($origineel);
    }

    /*** UPLOADEN ***/
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $naam = $_POST["naam"];
        $bestand = $bestand["name"];
        $type = $_POST["type"];
        $omschrijving = $_POST["omschrijving"];

        if (isset($naam) && isset($bestand) && isset($type) && isset($omschrijving)) {
            $naam = filter_input(INPUT_POST, 'naam', FILTER_SANITIZE_STRING);
            $naam = htmlspecialchars($naam, ENT_QUOTES, 'UTF-8');

            $type = filter_input(INPUT_POST, 'type', FILTER_SANITIZE_STRING);
            $type = htmlspecialchars($type, ENT_QUOTES, 'UTF-8');

            $omschrijving = filter_input(INPUT_POST, 'omschrijving', FILTER_SANITIZE_STRING);
            $omschrijving = htmlspecialchars($omschrijving, ENT_QUOTES, 'UTF-8');

            $inputCorrect = true;

            if (empty($naam)) {
                $inputCorrect = false;
                $problem[] = "De naam is verplicht";
            }

            if (empty($bestand)) {
                $inputCorrect = false;
                $problem[] = "Een bestand is verplicht";
            }

            if (empty($type)) {
                $inputCorrect = false;
                $problem[] = "De type is verplicht";
            }

            if (empty($omschrijving)) {
                $inputCorrect = false;
                $problem[] = "De omschrijving is verplicht";
            }


            if ($inputCorrect == true) {
                try{
                    $query = "INSERT INTO deepsea (naam, bestand, type, omschrijving)
                        VALUES (:naam, :bestand, :type, :omschrijving)";

                    $stmt = $conn->prepare($query);

                    $stmt->execute([
                        "naam" => $naam,
                        "bestand" => $bestand,
                        "type" => $type,
                        "omschrijving" => $omschrijving
                    ]);


                    if ($stmt->rowCount()) {
                        $problem[] = "Geen problemen gevonden";
                    }
                    else {
                        $problem[] = "Oeps, problemen gevonden";
                    }
                }
                catch(PDOException $e){
                    $resultaat = "fout bij het toevoegen" . $e->getMessage();
                }
            } else {
                $resultaat = "Niet alle velden zijn correct ingevuld";
            }
        } else {
            $resultaat = "Vul aub alle velden in";
        }
    }
}
else {
    $resultaat = "Er is iets fout gegaan bij het uploaden";
}

include 'views/upload_verwerk_view.php';