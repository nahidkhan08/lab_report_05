<?php
session_start();
require 'db.php';
$usernameError="";
$emailError="";
$passwordError="";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $first_name = trim($_POST['first_name']);
    $second_name = trim($_POST['second_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // ✅ Check if passwords match
    if ($password !== $confirm_password) {
        header("Location: signUp.html");
        $passwordError="Passwords do not match";
        exit();
    }

    // ✅ Check if username or email exists
    $check_stmt = $connect->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $check_stmt->bind_param("ss", $username, $email);
    $check_stmt->execute();
    $check_stmt->store_result();

    if ($check_stmt->num_rows > 0) {
        $check_stmt->close();
        header("Location: signUp.html?error=Username or Email already exists");
        exit();
    }
    $check_stmt->close();

    // ✅ Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // ✅ Insert into database (Prepared statement)
    $stmt = $connect->prepare("INSERT INTO users (first_name, second_name, username, email, password) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $first_name, $second_name, $username, $email, $hashed_password);

    if ($stmt->execute()) {
        header("Location: login.html?success=Account created successfully. Please login.");
        exit();
    } else {
        header("Location: signUp.html?error=Registration failed. Try again.");
        exit();
    }

    $stmt->close();
    $connect->close();
}
?>
