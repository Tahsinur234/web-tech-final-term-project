<?php
$name     = $_GET["name"] ?? "";
$admin_id = $_GET["admin_id"] ?? "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Registration Successful</title>
    <link rel="stylesheet" href="admin-register.css">
</head>
<body>
    <div class="container">
        <h1>BhromonShathi.Com</h1>
        <h2>Admin Registration Successful!</h2>

        <div class="successBox">
            <p><strong>Name:</strong> <?php echo htmlspecialchars($name); ?></p>
            <p><strong>Admin ID:</strong> <?php echo htmlspecialchars($admin_id); ?></p>
        </div>

        <p class="account-link">
            <a href="login.php">Go to Login</a> |
            <a href="index.php">Register Another Admin</a>
        </p>
    </div>
</body>
</html>
