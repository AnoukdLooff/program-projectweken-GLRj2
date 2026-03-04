<?php
// Voeg de database-verbinding toe
require 'config.php';
include_once 'session.inc.php';

//Variabele 'resultaat': deze wordt straks getoond op de view
$resultaat = "";
$problem = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $titel        = $_POST['titel'];
    $type         = $_POST['type'];
    $beschrijving = $_POST['beschrijving'];
    $datum        = $_POST['datum'];
    $url          = $_POST['url'];

    /*******************************************************/
    /*   HIER MOETEN DE GEGEVENS GECONTROLEERD WORDEN      */
    /*   VOORDAT ZE WORDEN TOEGEVOEGD AAN DE DATABASE      */
    if (isset($titel) && isset($type) && isset($beschrijving) && isset($datum) && isset($url)) {
        $titel = filter_input(INPUT_POST, 'titel', FILTER_SANITIZE_STRING);
        $titel = htmlspecialchars($titel, ENT_QUOTES, 'UTF-8');

        $type = filter_input(INPUT_POST, 'type', FILTER_SANITIZE_STRING);
        $type = htmlspecialchars($type, ENT_QUOTES, 'UTF-8');

        $beschrijving = filter_input(INPUT_POST,'beschrijving', FILTER_SANITIZE_STRING);
        $beschrijving = htmlspecialchars($beschrijving, ENT_QUOTES, 'UTF-8');

        $datum = filter_input(INPUT_POST, 'datum', FILTER_SANITIZE_STRING);
        $datum = htmlspecialchars($datum, ENT_QUOTES, 'UTF-8');

        $url = filter_input(INPUT_POST, 'url', FILTER_SANITIZE_STRING);
        $url = htmlspecialchars($url, ENT_QUOTES, 'UTF-8');

        $inputCorrect = true;


        if (empty(trim($titel))) {
            $inputCorrect = false;
            $problem[] = "Titel is niet ingevuld";
        }

        if (empty(trim($type))) {
            $inputCorrect = false;
            $problem[] = "Type is niet ingevuld";
        }

        if (empty(trim($beschrijving))) {
            $inputCorrect = false;
            $problem[] = "Beschrijving is niet ingevuld";
        }

        if (empty(trim($datum))) {
            $inputCorrect = false;
            $problem[] = "Datum is niet ingevuld";
        }

        $datumcheck = strtotime($datum);
        $correcteDatum = date("Y-m-d", $datumcheck);
        if ($correcteDatum != $datum) {
            $inputCorrect = false;
            $problem[] = "Datum is niet geldig";
        }

        if (empty(trim($url))) {
            $inputCorrect = false;
            $problem[] = "URL is niet ingevuld";
        }

//        if (!(strpos($url, "http://") == true || strpos($url, "www.") == true)) {
//            $inputCorrect = false;
//            $problem[] = "URL is niet geldig, zorg dat je http:// of www. gebruikt";
//        }

        if ($inputCorrect == true) {
            // Verwerking en invoegen in de database
            // => Alleen als er geen fouten zijn geconstateerd!
            try {
                // Query voor het invoegen van gegevens
                $query = "INSERT INTO DigitaleVondsten (titel, type, beschrijving, gevonden_op, bestand_url)
                  VALUES (:titel, :type, :beschrijving, :datum, :url)";

                // Bereid de query voor
                $stmt = $conn->prepare($query);

                // Voer de query uit met de schoon gemaakte en gecontroleerde formuliergegevens
                $stmt->execute([
                    'titel'         => $titel,
                    'type'          => $type,
                    'beschrijving'  => $beschrijving,
                    'datum'         => $datum,
                    'url'           => $url
                ]);

                // Controleer of het is gelukt
                if ($stmt->rowCount()) {
                    $resultaat =  "{$titel} is toegevoegd!";
                } else {
                    $resultaat =  "Er is iets fout gegaan bij het toevoegen van het item.";
                }

            } catch (PDOException $e) {
                // Foutafhandeling
                $resultaat =  "Fout bij het toevoegen: " . $e->getMessage();
            }
        } else {
            $resultaat = "Niet alle velden zijn correct ingevuld.";
        }

    } else {
        $resultaat = "Vul aub alle velden in.";
    }
    /*******************************************************/


} else {
    $resultaat = "Formulier is niet correct verstuurd.";
}
//include de bijbehorende view
include 'views/item_toevoegen_verwerk_view.php';