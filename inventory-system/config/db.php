<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$conn = new mysqli("localhost","root","","inventory_db");

if ($conn->connect_error) {
    die("DB Connection Failed");
}

?>
