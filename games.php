<?php
include '../config/db.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method == 'GET') {
    $result = $conn->query("SELECT * FROM games");
    $data = [];

    while($row = $result->fetch_assoc()) {
        $data[] = $row;
    }

    echo json_encode($data);
}

if ($method == 'POST') {
    $input = json_decode(file_get_contents("php://input"));

    $title = $input->title;
    $platform = $input->platform;
    $price = $input->price;
    $stock = $input->stock;

    $sql = "INSERT INTO games (title, platform, price, stock)
            VALUES ('$title','$platform','$price','$stock')";

    if ($conn->query($sql)) {
        echo json_encode(["message" => "Gioco aggiunto"]);
    }
}
?>

