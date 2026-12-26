<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "scuola_db";

$connessione = new mysqli($host, $user, $password, $database);
if ($connessione->connect_error) {
    die("Connessione al database fallita: " . $connessione->connect_error);
}
?>