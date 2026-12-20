<?php
require "db.php";

$error = "";
$full_name = "";
$email = "";
$phone = "";
$dob = "";
$address = "";
$city = "";
$account_type = "";
$preferred_contact = "";

if (isset($_POST["register"])) {
    $full_name = trim($_POST["full_name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $phone = trim($_POST["phone"]);
    $dob = trim($_POST["dob"]);
    $address = trim($_POST["address"]);
    $city = trim($_POST["city"]);
    $account_type = trim($_POST["account_type"]);
    $preferred_contact = trim($_POST["preferred_contact"]);

    if (
        $full_name === "" || $email === "" || $password === "" ||
        $phone === "" || $dob === "" || $address === "" ||
        $city === "" || $account_type === "" || $preferred_contact === ""
    ) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Enter a valid email address.";
    } elseif (
        ($account_type !== "Customer" && $account_type !== "Staff") ||
        ($preferred_contact !== "Email" && $preferred_contact !== "Phone" && $preferred_contact !== "SMS")
    ) {
        $error = "Select valid dropdown options.";
    } else {
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = "Email is already registered.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (full_name, email, password, phone, dob, address, city, account_type, preferred_contact) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssssssss", $full_name, $email, $hashed, $phone, $dob, $address, $city, $account_type, $preferred_contact);

            if ($stmt->execute()) {
                $stmt->close();
                $check->close();
                header("Location: login.php");
                exit();
            } else {
                $error = "Registration failed. Try again.";
            }
            $stmt->close();
        }
        $check->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(-45deg, #1b5e20, #2e7d32, #66bb6a, #00796b);
            background-size: 400% 400%;
            animation: bgMove 12s ease infinite;
        }
        @keyframes bgMove {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
    </style>
</head>
<body class="d-flex justify-content-center align-items-center min-vh-100 p-3">
    <form method="POST" class="card p-4 shadow w-100" style="max-width: 560px;">
        <h3 class="text-center text-success mb-3">Register</h3>
        <?php if ($error !== ""): ?>
            <div class="alert alert-danger py-2"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label mb-1">Full name</label>
                <input type="text" name="full_name" class="form-control" value="<?php echo htmlspecialchars($full_name); ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label mb-1">email</label>
                <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($email); ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label mb-1">password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label mb-1">phone no.</label>
                <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($phone); ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label mb-1">dob</label>
                <input type="date" name="dob" class="form-control" value="<?php echo htmlspecialchars($dob); ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label mb-1">city</label>
                <input type="text" name="city" class="form-control" value="<?php echo htmlspecialchars($city); ?>" required>
            </div>
            <div class="col-12">
                <label class="form-label mb-1">address</label>
                <input type="text" name="address" class="form-control" value="<?php echo htmlspecialchars($address); ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label mb-1">account Type</label>
                <select name="account_type" class="form-select" required>
                    <option value="">select Account Type</option>
                    <option value="Customer" <?php echo $account_type === "Customer" ? "selected" : ""; ?>>customer</option>
                    <option value="Staff" <?php echo $account_type === "Staff" ? "selected" : ""; ?>>Staff</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label mb-1">preferred contact</label>
                <select name="preferred_contact" class="form-select" required>
                    <option value="">aelect preferred contact</option>
                    <option value="Email" <?php echo $preferred_contact === "Email" ? "selected" : ""; ?>>email</option>
                    <option value="Phone" <?php echo $preferred_contact === "Phone" ? "selected" : ""; ?>>phone no.</option>
                    <option value="SMS" <?php echo $preferred_contact === "SMS" ? "selected" : ""; ?>>sms</option>
                </select>
            </div>
        </div>
        <button type="submit" name="register" class="btn btn-success w-100 mt-3" >Register</button><a href="dashboard.php"></a>
        <p class="text-center mt-3 mb-0">already have account? <a href="login.php">Login</a></p>
    </form>
</body>
</html>