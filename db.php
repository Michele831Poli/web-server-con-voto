<?php
$host = "localhost";
$user = "root";
$password = "";
$db = "gamestore";

$conn = new mysqli($host, $user, $password, $db);

if ($conn->connect_error) {
    die(json_encode(["error" => "Connessione fallita"]));
}
?>

