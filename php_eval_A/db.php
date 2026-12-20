<?php
$conn = new mysqli("localhost", "root", "", "greenleaf");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>