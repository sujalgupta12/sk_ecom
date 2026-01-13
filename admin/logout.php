<?php
session_start();


if (isset($_SESSION['adminId'])) {
    session_destroy();
    header("Location:login.php");
    exit;
}

?>
