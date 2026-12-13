<?php
$name  = $_GET["name"] ?? "";
$email = $_GET["email"] ?? "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Successful</title>
    <link rel="stylesheet" href="traveller_registration.css">
</head>
<body>
    <div class="container">
        <h1>BhromonShathi.Com</h1>
        <h2>Registration Successful!</h2>

        <div class="successBox">
            <p><strong>Name:</strong> <?php echo htmlspecialchars($name); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
        </div>

        <p class="account-link">
            <a href="login.php">Go to Login</a> |
            <a href="index.php">Register Another Traveler</a>
        </p>
    </div>
</body>
</html>
