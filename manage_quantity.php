<?php
require("./config/db_connection.php");

if (isset($_POST['type']) && $_POST['type'] === "incr") {
    $cart_id = $_POST['cart_id'];
    $qty = $_POST['qty'];
    $getQty = mysqli_query($conn, "SELECT `id`, `quantity` FROM `cart` WHERE `id`='$cart_id'");
    $existsQty = mysqli_fetch_assoc($getQty);
    $finalQty = $existsQty['quantity'] + $qty;

    $result = mysqli_query($conn, "UPDATE `cart` SET `quantity`='$finalQty' WHERE `id`='$cart_id'");
    echo "Quqntity increase";
}
if (isset($_POST['type']) && $_POST['type'] === "decr") {
    $cart_id = $_POST['cart_id'];
    $qty = $_POST['qty'];
    $getQty = mysqli_query($conn, "SELECT `id`, `quantity` FROM `cart` WHERE `id`='$cart_id'");
    $existsQty = mysqli_fetch_assoc($getQty);
    $finalQty = $existsQty['quantity'] - $qty;

    $result = mysqli_query($conn, "UPDATE `cart` SET `quantity`='$finalQty' WHERE `id`='$cart_id'");
    echo "Quqntity Decrease";
}


