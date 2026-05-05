<?php
include '../config/db.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method == 'GET') {
    $result = $conn->query("SELECT * FROM returns");
    $data = [];

    while($row = $result->fetch_assoc()) {
        $data[] = $row;
    }

    echo json_encode($data);
}

if ($method == 'POST') {
    $input = json_decode(file_get_contents("php://input"));

    $order_id = $input->order_id;
    $reason = $input->reason;

    $sql = "INSERT INTO returns (order_id, reason, status)
            VALUES ('$order_id','$reason','pending')";

    if ($conn->query($sql)) {
        echo json_encode(["message" => "Reso creato"]);
    }
}
?>
