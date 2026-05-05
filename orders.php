<?php
include '../config/db.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method == 'GET') {
    $result = $conn->query("SELECT * FROM orders");
    $data = [];

    while($row = $result->fetch_assoc()) {
        $data[] = $row;
    }

    echo json_encode($data);
}

if ($method == 'POST') {
    $input = json_decode(file_get_contents("php://input"));

    $user_id = $input->user_id;
    $items = $input->items;

    $total = 0;

    foreach ($items as $item) {
        $game_id = $item->game_id;
        $quantity = $item->quantity;

        $res = $conn->query("SELECT price FROM games WHERE id=$game_id");
        $row = $res->fetch_assoc();

        $total += $row['price'] * $quantity;
    }

    $conn->query("INSERT INTO orders (user_id, total_price, status)
                  VALUES ('$user_id','$total','pending')");

    $order_id = $conn->insert_id;

    foreach ($items as $item) {
        $game_id = $item->game_id;
        $quantity = $item->quantity;

        $conn->query("INSERT INTO order_items (order_id, game_id, quantity)
                      VALUES ('$order_id','$game_id','$quantity')");
    }

    echo json_encode(["message" => "Ordine creato", "total" => $total]);
}
?>

