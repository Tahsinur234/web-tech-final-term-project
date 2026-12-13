<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

$errors = [];

$name             = trim($_POST["name"] ?? "");
$email            = trim($_POST["email"] ?? "");
$password         = $_POST["password"] ?? "";
$confirm_password = $_POST["confirm_password"] ?? "";
$phone            = trim($_POST["phone"] ?? "");
$admin_id         = trim($_POST["admin_id"] ?? "");
$security_code    = $_POST["security_code"] ?? "";

// Name
if ($name === "") {
    $errors["name"] = "Please enter your name.";
} elseif (!preg_match("/^[a-zA-Z ]+$/", $name)) {
    $errors["name"] = "Name should contain only letters.";
}

// Email
if ($email === "") {
    $errors["email"] = "Please enter your email.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors["email"] = "Enter a valid email address.";
}

// Password
if (strlen($password) < 8) {
    $errors["password"] = "Password must contain at least 8 characters.";
}

// Confirm password
if ($confirm_password === "") {
    $errors["confirm_password"] = "Please confirm your password.";
} elseif ($password !== $confirm_password) {
    $errors["confirm_password"] = "Passwords do not match.";
}

// Phone
if (!preg_match("/^01[3-9]\d{8}$/", $phone)) {
    $errors["phone"] = "Enter a valid Bangladesh phone number.";
}

// Admin ID
if ($admin_id === "") {
    $errors["admin_id"] = "Please enter your Admin ID.";
}

// Security code
if ($security_code === "") {
    $errors["security_code"] = "Please enter the security code.";
}

if (count($errors) > 0) {
    // Send errors + old input (never passwords/codes) back to the form
    $_SESSION["errors"] = $errors;
    $_SESSION["old"] = [
        "name" => $name, "email" => $email,
        "phone" => $phone, "admin_id" => $admin_id,
    ];
    header("Location: index.php");
    exit();
}

// Validation passed. To save to a database later, use the hash:
// $password_hash = password_hash($password, PASSWORD_DEFAULT);

header("Location: success.php?name=" . urlencode($name) . "&admin_id=" . urlencode($admin_id));
exit();
