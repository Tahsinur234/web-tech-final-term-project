<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

$errors = [];

$name        = trim($_POST["name"] ?? "");
$email       = trim($_POST["email"] ?? "");
$password    = $_POST["password"] ?? "";
$nid         = trim($_POST["nid"] ?? "");
$phone       = trim($_POST["phone"] ?? "");
$dob         = $_POST["dob"] ?? "";
$gender      = $_POST["gender"] ?? "";
$nationality = $_POST["nationality"] ?? "";
$address     = trim($_POST["address"] ?? "");
$postal      = trim($_POST["postal"] ?? "");

// Name
if ($name === "") {
    $errors["name"] = "Name is required.";
} elseif (!preg_match("/^[A-Za-z ]+$/", $name)) {
    $errors["name"] = "Only letters are allowed.";
}

// Email
if ($email === "") {
    $errors["email"] = "Email is required.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors["email"] = "Invalid email address.";
}

// Password
if ($password === "") {
    $errors["password"] = "Password is required.";
} elseif (strlen($password) < 8) {
    $errors["password"] = "Password must contain at least 8 characters.";
}

// NID
if ($nid === "") {
    $errors["nid"] = "NID is required.";
} elseif (!preg_match("/^(\d{10}|\d{13}|\d{17})$/", $nid)) {
    $errors["nid"] = "NID must contain 10, 13 or 17 digits.";
}

// Phone
if ($phone === "") {
    $errors["phone"] = "Phone number is required.";
} elseif (!preg_match("/^01\d{9}$/", $phone)) {
    $errors["phone"] = "Enter a valid 11-digit phone number starting with 01.";
}

// Date of birth
if ($dob === "") {
    $errors["dob"] = "Date of birth is required.";
} else {
    $d = DateTime::createFromFormat("Y-m-d", $dob);
    if (!$d || $d->format("Y-m-d") !== $dob) {
        $errors["dob"] = "Enter a valid date of birth.";
    } elseif ($d > new DateTime("today")) {
        $errors["dob"] = "Date of birth cannot be in the future.";
    }
}

// Gender
if (!in_array($gender, ["Male", "Female", "Others"], true)) {
    $errors["gender"] = "Please select your gender.";
}

// Nationality
if (!in_array($nationality, ["Bangladeshi", "Foreigner"], true)) {
    $errors["nationality"] = "Please select your nationality.";
}

// Address
if ($address === "") {
    $errors["address"] = "Present address is required.";
} elseif (strlen($address) < 10) {
    $errors["address"] = "Address must be at least 10 characters.";
}

// Postal code
if ($postal === "") {
    $errors["postal"] = "Postal code is required.";
} elseif (!preg_match("/^\d{4}$/", $postal)) {
    $errors["postal"] = "Postal code must contain exactly 4 digits.";
}

if (count($errors) > 0) {
    // Send errors + old input (never the password) back to the form
    $_SESSION["errors"] = $errors;
    $_SESSION["old"] = [
        "name" => $name, "email" => $email, "nid" => $nid, "phone" => $phone,
        "dob" => $dob, "gender" => $gender, "nationality" => $nationality,
        "address" => $address, "postal" => $postal,
    ];
    header("Location: index.php");
    exit();
}

// Validation passed. To save to a database later, use the hash:
// $password_hash = password_hash($password, PASSWORD_DEFAULT);

header("Location: success.php?name=" . urlencode($name) . "&email=" . urlencode($email));
exit();
