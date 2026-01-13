<?php


$hostname = "localhost";
$username = "root"; // database username
$password = ""; //database password
$database = "sk_ecom"; // database name

$conn = mysqli_connect($hostname, $username, $password, $database);
if (!$conn) {
    echo "Database not connected";
    die();
}
?>

