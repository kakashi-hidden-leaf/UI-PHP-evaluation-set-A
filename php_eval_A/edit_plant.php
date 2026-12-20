<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

require "db.php";

$id = isset($_POST["id"]) ? (int) $_POST["id"] : (isset($_GET["id"]) ? (int) $_GET["id"] : 0);
if ($id <= 0) {
    header("Location: dashboard.php");
    exit();
}

$error = "";

if (isset($_POST["update"])) {
    $plant_name = trim($_POST["plant_name"]);
    $botanical_name = trim($_POST["botanical_name"]);
    $plant_category = trim($_POST["plant_category"]);
    $selling_price = trim($_POST["selling_price"]);
    $available_quantity = trim($_POST["available_quantity"]);
    $sunlight_requirement = trim($_POST["sunlight_requirement"]);
    $watering_frequency = trim($_POST["watering_frequency"]);
    $supplier_email = trim($_POST["supplier_email"]);
    $added_date = trim($_POST["added_date"]);

    if (
        $plant_name === "" || $botanical_name === "" || $plant_category === "" ||
        $selling_price === "" || $available_quantity === "" || $sunlight_requirement === "" ||
        $watering_frequency === "" || $supplier_email === "" || $added_date === ""
    ) {
        $error = "All fields are required.";
    } elseif (!filter_var($supplier_email, FILTER_VALIDATE_EMAIL)) {
        $error = "Enter a valid supplier email.";
    } else {
        $price = (float) $selling_price;
        $qty = (int) $available_quantity;
        $stmt = $conn->prepare("UPDATE plants SET plant_name=?, botanical_name=?, plant_category=?, selling_price=?, available_quantity=?, sunlight_requirement=?, watering_frequency=?, supplier_email=?, added_date=? WHERE id=?");
        if (!$stmt) {
            die("Query failed: " . $conn->error);
        }
        $stmt->bind_param("sssdissssi", $plant_name, $botanical_name, $plant_category, $price, $qty, $sunlight_requirement, $watering_frequency, $supplier_email, $added_date, $id);

        if ($stmt->execute()) {
            $stmt->close();
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Failed to update plant.";
        }
        $stmt->close();
    }
} else {
    $stmt = $conn->prepare("SELECT plant_name, botanical_name, plant_category, selling_price, available_quantity, sunlight_requirement, watering_frequency, supplier_email, added_date FROM plants WHERE id = ?");
    if (!$stmt) {
        die("Query failed: " . $conn->error);
    }
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows !== 1) {
        $stmt->close();
        header("Location: dashboard.php");
        exit();
    }

    $stmt->bind_result($plant_name, $botanical_name, $plant_category, $selling_price, $available_quantity, $sunlight_requirement, $watering_frequency, $supplier_email, $added_date);
    $stmt->fetch();
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Plant - GreenLeaf</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-success">
        <div class="container">
            <a class="navbar-brand fw-bold" href="dashboard.php">GreenLeaf</a>
            <div class="ms-auto">
                <a href="dashboard.php" class="btn btn-light btn-sm text-success">Back to Dashboard</a>
            </div>
        </div>
    </nav>

    <main class="container my-5">
        <form method="POST" class="card p-4 shadow-sm mx-auto" style="max-width: 640px;">
            <h3 class="text-center text-success mb-3">Edit Plant #<?php echo $id; ?></h3>
            <?php if ($error !== ""): ?>
                <div class="alert alert-danger py-2"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label mb-1">Plant Name</label>
                    <input type="text" name="plant_name" class="form-control" value="<?php echo htmlspecialchars($plant_name); ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label mb-1">Botanical Name</label>
                    <input type="text" name="botanical_name" class="form-control" value="<?php echo htmlspecialchars($botanical_name); ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label mb-1">Plant Category</label>
                    <input type="text" name="plant_category" class="form-control" value="<?php echo htmlspecialchars($plant_category); ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label mb-1">Selling Price</label>
                    <input type="number" step="0.01" min="0" name="selling_price" class="form-control" value="<?php echo htmlspecialchars($selling_price); ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label mb-1">Available Quantity</label>
                    <input type="number" min="0" name="available_quantity" class="form-control" value="<?php echo htmlspecialchars($available_quantity); ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label mb-1">Sunlight Requirement</label>
                    <input type="text" name="sunlight_requirement" class="form-control" value="<?php echo htmlspecialchars($sunlight_requirement); ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label mb-1">Watering Frequency</label>
                    <input type="text" name="watering_frequency" class="form-control" value="<?php echo htmlspecialchars($watering_frequency); ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label mb-1">Supplier Email</label>
                    <input type="email" name="supplier_email" class="form-control" value="<?php echo htmlspecialchars($supplier_email); ?>" required>
                </div>
                <div class="col-12">
                    <label class="form-label mb-1">Added Date</label>
                    <input type="date" name="added_date" class="form-control" value="<?php echo htmlspecialchars($added_date); ?>" required>
                </div>
            </div>
            <button type="submit" name="update" class="btn btn-success w-100 mt-3">Update Plant</button>
        </form>
    </main>
</body>
</html>