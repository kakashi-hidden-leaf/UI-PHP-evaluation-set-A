<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

require "db.php";

$stmt = $conn->prepare("SELECT id, plant_name, botanical_name, plant_category, selling_price, available_quantity, sunlight_requirement, watering_frequency, supplier_email, added_date FROM plants ORDER BY id DESC");
$stmt->execute();
$stmt->store_result();
$stmt->bind_result($id, $plant_name, $botanical_name, $plant_category, $selling_price, $available_quantity, $sunlight_requirement, $watering_frequency, $supplier_email, $added_date);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .carousel-img {
            height: 380px;
            object-fit: cover;
        }
        .carousel-caption {
            background: rgba(0, 0, 0, 0.55);
            border-radius: 8px;
        }
        .plant-table thead {
            background: linear-gradient(-45deg, #1b5e20, #2e7d32, #43a047, #00796b);
            background-size: 400% 400%;
            animation: headerGradient 8s ease infinite;
        }
        @keyframes headerGradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .plant-table thead th {
            background: transparent;
            box-shadow: none;
            color: #ffffff;
            white-space: nowrap;
        }
        .plant-table tbody tr {
            transition: transform 0.25s ease, background-color 0.25s ease, box-shadow 0.25s ease;
        }
        
    </style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-success">
        <div class="container">
            <a class="navbar-brand fw-bold" href="dashboard.php">GreenLeaf</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto gap-2 mt-2 mt-lg-0">
                    <li class="nav-item"><a class="btn btn-outline-light btn-sm" href="generate_pdf.php">Generate PDF</a></li>
                    <li class="nav-item"><a class="btn btn-outline-light btn-sm" href="generate_csv.php">Generate Excel (CSV)</a></li>
                    <li class="nav-item"><a class="btn btn-warning btn-sm" href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1080;">
        <div id="welcomeToast" class="toast align-items-center text-bg-success border-0" role="alert">
            <div class="d-flex">
                <div class="toast-body">
                    Welcome, <?php echo htmlspecialchars($_SESSION["full_name"]); ?>! Welcome to GreenLeaf
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    </div>

    <div id="plantCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000" data-bs-pause="false">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="indoor.jpg" class="d-block w-100 carousel-img" alt="Indoor Plants">
                <div class="carousel-caption">
                    <h5>Indoor Plants</h5>
                </div>
            </div>
            <div class="carousel-item">
                <img src="flowring.jpg" class="d-block w-100 carousel-img" alt="Flowering Plants">
                <div class="carousel-caption">
                    <h5>Flowering Plants</h5>
                </div>
            </div>
            <div class="carousel-item">
                <img src="outdoor.jpg" class="d-block w-100 carousel-img" alt="Outdoor Plants">
                <div class="carousel-caption">
                    <h5>Outdoor Plants</h5>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#plantCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#plantCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

    <main class="container my-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="mb-0">Plant Records</h3>
            <a href="add_plant.php" class="btn btn-success">+ Add Plant</a>
        </div>

        <div class="table-responsive py-2">
            <table class="table table-bordered align-middle bg-white shadow-sm plant-table mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Plant Name</th>
                        <th>Botanical Name</th>
                        <th>Plant Category</th>
                        <th>Selling Price</th>
                        <th>Available Quantity</th>
                        <th>Sunlight Requirement</th>
                        <th>Watering Frequency</th>
                        <th>Supplier Email</th>
                        <th>Added Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($stmt->num_rows > 0): ?>
                        <?php while ($stmt->fetch()): ?>
                            <tr>
                                <td><?php echo $id; ?></td>
                                <td><?php echo htmlspecialchars($plant_name); ?></td>
                                <td><?php echo htmlspecialchars($botanical_name); ?></td>
                                <td><?php echo htmlspecialchars($plant_category); ?></td>
                                <td><?php echo htmlspecialchars($selling_price); ?></td>
                                <td><?php echo htmlspecialchars($available_quantity); ?></td>
                                <td><?php echo htmlspecialchars($sunlight_requirement); ?></td>
                                <td><?php echo htmlspecialchars($watering_frequency); ?></td>
                                <td><?php echo htmlspecialchars($supplier_email); ?></td>
                                <td><?php echo htmlspecialchars($added_date); ?></td>
                                <td class="text-nowrap">
                                    <a href="edit_plant.php?id=<?php echo $id; ?>" class="btn btn-sm btn-warning">Edit</a>
                                    <a href="delete_plant.php?id=<?php echo $id; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this plant?')">Delete</a>
                                </td>
                            </tr>   
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="11" class="text-center text-muted py-4">No plants found. Click "Add Plant" to add one.</td>
                        </tr>
                    <?php endif; ?>
                    <?php $stmt->close(); ?>
                </tbody>
            </table>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const welcomeToast = document.getElementById("welcomeToast");
        new bootstrap.Toast(welcomeToast, { delay: 4000 }).show();
    </script>
</body>
</html>
 





