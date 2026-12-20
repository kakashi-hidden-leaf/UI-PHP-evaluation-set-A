<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

require "db.php";
require "fpdf.php";

$stmt = $conn->prepare("SELECT id, plant_name, botanical_name, plant_category, selling_price, available_quantity, sunlight_requirement, watering_frequency, supplier_email, added_date FROM plants ORDER BY id ASC");
if (!$stmt) {
    die("Query failed: " . $conn->error);
}
$stmt->execute();
$stmt->store_result();
$stmt->bind_result($id, $plant_name, $botanical_name, $plant_category, $selling_price, $available_quantity, $sunlight_requirement, $watering_frequency, $supplier_email, $added_date);

$pdf = new fpdf("L", "mm", "A4");
$pdf->AddPage();

$pdf->SetFont("Arial", "B", 16);


$pdf->Cell(12, 8, "ID", 1, 0, "C", true);
$pdf->Cell(32, 8, "Plant Name", 1, 0, "C", true);
$pdf->Cell(34, 8, "Botanical Name", 1, 0, "C", true);
$pdf->Cell(26, 8, "Category", 1, 0, "C", true);
$pdf->Cell(20, 8, "Price", 1, 0, "C", true);
$pdf->Cell(15, 8, "Qty", 1, 0, "C", true);


?>