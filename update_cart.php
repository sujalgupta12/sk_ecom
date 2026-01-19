<?php
session_start();
require("./config/db_connection.php");

$cart_id = $_POST['cart_id'];
$type = $_POST['type'];
$user_id = $_SESSION['user_id'];

if ($type === "incr") {
    $sql = "UPDATE cart SET quantity = quantity + 1 WHERE id=? AND user_id=?";
} else {
    $sql = "UPDATE cart SET quantity = GREATEST(quantity - 1, 1) WHERE id=? AND user_id=?";
}

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $cart_id, $user_id);
$stmt->execute();

echo "done";


