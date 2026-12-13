<?php
session_start();

$errors = $_SESSION["errors"] ?? [];
$old    = $_SESSION["old"] ?? [];
unset($_SESSION["errors"], $_SESSION["old"]);

function old($key, $old) {
    return htmlspecialchars($old[$key] ?? "");
}
function err($key, $errors) {
    return htmlspecialchars($errors[$key] ?? "");
}
function cls($key, $errors) {
    return isset($errors[$key]) ? ' class="errorBorder"' : "";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Registration - BhromonShathi.Com</title>
    <link rel="stylesheet" href="admin-register.css">
</head>
<body>

    <div class="container">

        <h1>BhromonShathi.Com</h1>
        <h2>Admin Registration</h2>
        <p class="subtitle">Create your administrator account</p>

        <form action="process.php" method="POST" novalidate>

            <div class="form-group">
                <label for="adminName">Full Name</label>
                <input type="text" id="adminName" name="name" placeholder="Enter your full name"
                       value="<?php echo old('name', $old); ?>"<?php echo cls('name', $errors); ?>>
                <span class="error"><?php echo err('name', $errors); ?></span>
            </div>

            <div class="form-group">
                <label for="adminEmail">Email Address</label>
                <input type="email" id="adminEmail" name="email" placeholder="Enter your email"
                       value="<?php echo old('email', $old); ?>"<?php echo cls('email', $errors); ?>>
                <span class="error"><?php echo err('email', $errors); ?></span>
            </div>

            <div class="form-group">
                <label for="adminPassword">Password</label>
                <input type="password" id="adminPassword" name="password" placeholder="Enter password"<?php echo cls('password', $errors); ?>>
                <span class="error"><?php echo err('password', $errors); ?></span>
            </div>

            <div class="form-group">
                <label for="confirmPassword">Confirm Password</label>
                <input type="password" id="confirmPassword" name="confirm_password" placeholder="Confirm password"<?php echo cls('confirm_password', $errors); ?>>
                <span class="error"><?php echo err('confirm_password', $errors); ?></span>
            </div>

            <div class="form-group">
                <label for="adminPhone">Phone Number</label>
                <input type="text" id="adminPhone" name="phone" placeholder="01XXXXXXXXX"
                       value="<?php echo old('phone', $old); ?>"<?php echo cls('phone', $errors); ?>>
                <span class="error"><?php echo err('phone', $errors); ?></span>
            </div>

            <div class="form-group">
                <label for="adminId">Admin ID</label>
                <input type="text" id="adminId" name="admin_id" placeholder="Enter authorized Admin ID"
                       value="<?php echo old('admin_id', $old); ?>"<?php echo cls('admin_id', $errors); ?>>
                <span class="error"><?php echo err('admin_id', $errors); ?></span>
            </div>

            <div class="form-group">
                <label for="securityCode">Security Code</label>
                <input type="password" id="securityCode" name="security_code" placeholder="Enter authorization code"<?php echo cls('security_code', $errors); ?>>
                <span class="error"><?php echo err('security_code', $errors); ?></span>
            </div>

            <div class="buttons">
                <button type="submit">Register as Admin</button>
                <a href="index.php"><button type="button" class="reset">Reset</button></a>
            </div>

            <p class="account-link">
                Already have an account?
                <a href="login.php">Login Here</a>
            </p>

        </form>

    </div>

</body>
</html>
