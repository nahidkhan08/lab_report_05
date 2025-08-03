<?php
session_start();
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['username_email'])) {
        // ✅ Step 1: User enters username or email to request reset
        $username_email = trim($_POST['username_email']);

        // ✅ Check if the user exists by username or email
        $stmt = $connect->prepare("SELECT id, username, email FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username_email, $username_email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            // ✅ User found, set session to show reset form
            $user = $result->fetch_assoc();
            $_SESSION['reset_user_id'] = $user['id'];
            header("Location: forgot_password.php?reset=true");
            exit();
        } else {
            echo "❌ No user found with that username or email. <a href='forgot_password.php'>Try again</a>";
            exit();
        }

        $stmt->close();
    } elseif (isset($_POST['new_password'])) {
        // ✅ Step 2: User enters new password (for resetting)
        if (!isset($_SESSION['reset_user_id'])) {
            // If no reset user found, redirect back to the form
            header("Location: forgot_password.php");
            exit();
        }

        // Get user id from session
        $user_id = $_SESSION['reset_user_id'];
        $new_password = $_POST['new_password'];
        $new_password_confirm = $_POST['new_password_confirm'];

        // ✅ Check if passwords match
        if ($new_password !== $new_password_confirm) {
            echo "❌ Passwords do not match. <a href='forgot_password.php?reset=true'>Try again</a>";
            exit();
        }

        // ✅ Hash the new password
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

        // ✅ Update the password in the database
        $stmt_update = $connect->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt_update->bind_param("si", $hashed_password, $user_id);
        $stmt_update->execute();
        $stmt_update->close();

        // ✅ Clear session and redirect to login
        unset($_SESSION['reset_user_id']);
        echo "✅ Password reset successful! <a href='login.html'>Login Now</a>";
        exit();
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="form-container">
            <?php if (!isset($_GET['reset']) || $_GET['reset'] != 'true'): ?>
                <!-- Step 1: Initial username/email form -->
                <h1>Forgot Password</h1>
                <form action="forgot_password.php" method="POST">
                    <div class="form-group">
                        <label for="username">Username or Email</label>
                        <input type="text" name="username_email" required>
                    </div>
                    <button type="submit" class="submit-btn">Request Password Reset</button>
                </form>
            <?php else: ?>
                <!-- Step 2: Reset password form -->
                <h1>Reset Your Password</h1>
                <form action="forgot_password.php" method="POST">
                    <div class="form-group">
                        <label for="new_password">New Password</label>
                        <input type="password" name="new_password" required>
                    </div>
                    <div class="form-group">
                        <label for="new_password_confirm">Confirm New Password</label>
                        <input type="password" name="new_password_confirm" required>
                    </div>
                    <button type="submit" class="submit-btn">Reset Password</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
