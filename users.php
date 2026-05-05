<?php
include '../config/db.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method == 'GET') {
    $result = $conn->query("SELECT * FROM users");
    $data = [];

    while($row = $result->fetch_assoc()) {
        $data[] = $row;
    }

    echo json_encode($data);
}

if ($method == 'POST') {
    $input = json_decode(file_get_contents("php://input"));

    $name = $input->name;
    $email = $input->email;

    $sql = "INSERT INTO users (name, email)
            VALUES ('$name','$email')";

    if ($conn->query($sql)) {
        echo json_encode(["message" => "Utente creato"]);
    }
}
?>
