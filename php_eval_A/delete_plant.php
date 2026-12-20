<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

require "db.php";

$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;
if ($id > 0) {
    $stmt = $conn->prepare("DELETE FROM plants WHERE id = ?");
    if (!$stmt) {
        die("Query failed: " . $conn->error);
    }
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

header("Location: dashboard.php");
exit();
?>