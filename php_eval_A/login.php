<?php
session_start();
if (isset($_SESSION["user_id"])) {
    header("Location: dashboard.php");
    exit();
}

require "db.php";

$error = "";
$email = "";

if (isset($_POST["login"])) {
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    if ($email === "" || $password === "") {
        $error = "Email and password are required.";
    } else {
        $stmt = $conn->prepare("SELECT id, full_name, password FROM users WHERE email = ?");
        if (!$stmt) {
            die("Query failed: " . $conn->error);
        }
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 1) {
            $stmt->bind_result($id, $full_name, $hashed_password);
            $stmt->fetch();

            if (password_verify($password, $hashed_password)) {
                session_regenerate_id(true);
                $_SESSION["user_id"] = $id;
                $_SESSION["full_name"] = $full_name;
                $stmt->close();
                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Invalid email or password.";
            }
        } else {
            $error = "Invalid email or password.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - GreenLeaf</title>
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
    <form method="POST" class="card p-4 shadow w-100" style="max-width: 420px;">
        <h3 class="text-center text-success mb-3">Login - GreenLeaf</h3>
        <?php if ($error !== ""): ?>
            <div class="alert alert-danger py-2"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <label class="form-label mb-1">Email</label>
        <input type="email" name="email" class="form-control mb-3" value="<?php echo htmlspecialchars($email); ?>" required>
        <label class="form-label mb-1">Password</label>
        <input type="password" name="password" class="form-control mb-3" required>
        <button type="submit" name="login" class="btn btn-success w-100">Login</button>
        <p class="text-center mt-3 mb-0">New user? <a href="register.php">Register</a></p>
    </form>
</body>
</html>