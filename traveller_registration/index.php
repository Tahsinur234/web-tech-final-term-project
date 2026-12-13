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
function cls($key, $errors, $old) {
    if (isset($errors[$key])) return ' class="errorBorder"';
    if (!empty($old) && !isset($errors[$key])) return ' class="successBorder"';
    return "";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BhromonShathi Registration</title>
    <link rel="stylesheet" href="traveller_registration.css">
</head>
<body>
    <div class="container">

        <h1>BhromonShathi.Com</h1>
        <h2>Traveler Registration Form</h2>
        <form action="process.php" method="POST" novalidate>

            <div class="form-group">
                <label for="name">Full Name:</label>
                <input type="text" id="name" name="name" placeholder="Write your name"
                       value="<?php echo old('name', $old); ?>"<?php echo cls('name', $errors, $old); ?>>
                <span class="error"><?php echo err('name', $errors); ?></span>
            </div>

            <div class="form-group">
                <label for="email">Email:</label>
                <input type="text" id="email" name="email" placeholder="Write your email"
                       value="<?php echo old('email', $old); ?>"<?php echo cls('email', $errors, $old); ?>>
                <span class="error"><?php echo err('email', $errors); ?></span>
            </div>

            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" placeholder="Write your password"<?php echo cls('password', $errors, $old); ?>>
                <span class="error"><?php echo err('password', $errors); ?></span>
            </div>

            <div class="form-group">
                <label for="NID">NID:</label>
                <input type="text" id="NID" name="nid" placeholder="Write Your NID Number"
                       value="<?php echo old('nid', $old); ?>"<?php echo cls('nid', $errors, $old); ?>>
                <span class="error"><?php echo err('nid', $errors); ?></span>
            </div>

            <div class="form-group">
                <label for="Phone">Phone:</label>
                <input type="text" id="Phone" name="phone" placeholder="Write Your Phone Number"
                       value="<?php echo old('phone', $old); ?>"<?php echo cls('phone', $errors, $old); ?>>
                <span class="error"><?php echo err('phone', $errors); ?></span>
            </div>

            <div class="form-group">
                <label for="dob">Date of birth:</label>
                <input type="date" id="dob" name="dob"
                       value="<?php echo old('dob', $old); ?>"<?php echo cls('dob', $errors, $old); ?>>
                <span class="error"><?php echo err('dob', $errors); ?></span>
            </div>

            <div class="form-group">
                <label>Gender:</label>
                <div class="options">
                    <?php foreach (["Male", "Female", "Others"] as $g): ?>
                        <label><input type="radio" name="gender" value="<?php echo $g; ?>"
                            <?php echo (($old['gender'] ?? '') === $g) ? 'checked' : ''; ?>> <?php echo $g; ?></label>
                    <?php endforeach; ?>
                </div>
                <span class="error"><?php echo err('gender', $errors); ?></span>
            </div>

            <div class="form-group">
                <label>Nationality:</label>
                <div class="options">
                    <?php foreach (["Bangladeshi", "Foreigner"] as $n): ?>
                        <label><input type="radio" name="nationality" value="<?php echo $n; ?>"
                            <?php echo (($old['nationality'] ?? '') === $n) ? 'checked' : ''; ?>> <?php echo $n; ?></label>
                    <?php endforeach; ?>
                </div>
                <span class="error"><?php echo err('nationality', $errors); ?></span>
            </div>

            <div class="form-group">
                <label for="address">Present Address:</label>
                <textarea id="address" name="address" rows="3" placeholder="Enter your present address"<?php echo cls('address', $errors, $old); ?>><?php echo old('address', $old); ?></textarea>
                <span class="error"><?php echo err('address', $errors); ?></span>
            </div>

            <div class="form-group">
                <label for="postal">Postal Code:</label>
                <input type="text" id="postal" name="postal" placeholder="Enter your postal code"
                       value="<?php echo old('postal', $old); ?>"<?php echo cls('postal', $errors, $old); ?>>
                <span class="error"><?php echo err('postal', $errors); ?></span>
            </div>

            <button type="submit" class="register">Register</button>
            <a href="index.php"><button type="button" class="reset">Reset</button></a>
            <p class="account-link">
                Already have an account?
                <a href="login.php">Login Here</a>
            </p>
        </form>
    </div>
</body>
</html>
