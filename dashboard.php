<?php
session_start();
require 'db.php';

// Restrict access if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Handle Add, Edit, Delete Notes
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_note'])) {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    $stmt = $connect->prepare("INSERT INTO notes (user_id, title, content) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $user_id, $title, $content);
    $stmt->execute();
    $stmt->close();

    header("Location: dashboard.php");
    exit();
}

if (isset($_GET['delete'])) {
    $note_id = intval($_GET['delete']);
    $stmt = $connect->prepare("DELETE FROM notes WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $note_id, $user_id);
    $stmt->execute();
    $stmt->close();

    header("Location: dashboard.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['edit_note'])) {
    $note_id = intval($_POST['note_id']);
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    $stmt = $connect->prepare("UPDATE notes SET title = ?, content = ? WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ssii", $title, $content, $note_id, $user_id);
    $stmt->execute();
    $stmt->close();

    header("Location: dashboard.php");
    exit();
}

// Fetch notes for logged-in user
$stmt = $connect->prepare("SELECT id, title, content, created_at FROM notes WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$notes = $stmt->get_result();
$stmt->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="dashboard.css">

</head>
<body>

<div class="container">
    <!-- Header Section -->
    <header class="header">
        <h1>Welcome to Your Dashboard, <?php echo htmlspecialchars($username); ?>!</h1>
        <a href="logout.php" class="logout-btn">Logout</a>
    </header>

    <!-- Main Content Section -->
    <main class="main-content">
        <!-- User Details Card -->
        <div class="user-card">
            <h2>User Profile</h2>
            <p><strong>Username:</strong> <?php echo htmlspecialchars($username); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($_SESSION['email']); ?></p>
        </div>

        <!-- Notes Table -->
        <div class="notes-table-container">
            <h2>Your Notes</h2>
            <table class="notes-table">
                <thead>
                    <tr>
                        <th>ID</th><th>Title</th><th>Content</th><th>Created At</th><th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($note = $notes->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $note['id']; ?></td>
                        <td><?php echo htmlspecialchars($note['title']); ?></td>
                        <td><?php echo htmlspecialchars($note['content']); ?></td>
                        <td><?php echo $note['created_at']; ?></td>
                        <td>
                            <!-- Delete Button -->
                            <a href="dashboard.php?delete=<?php echo $note['id']; ?>" class="action-btn delete-btn">Delete</a>

                            <!-- Edit Form -->
                            <form action="dashboard.php" method="POST" class="edit-form">
                                <input type="hidden" name="note_id" value="<?php echo $note['id']; ?>">
                                <input type="text" name="title" value="<?php echo htmlspecialchars($note['title']); ?>" required>
                                <input type="text" name="content" value="<?php echo htmlspecialchars($note['content']); ?>" required>
                                <button type="submit" name="edit_note" class="action-btn edit-btn">Save</button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- Add Note Form -->
        <div class="add-note-form">
            <h2>Add New Note</h2>
            <form action="dashboard.php" method="POST">
                <input type="text" name="title" placeholder="Note Title" required>
                <input type="text" name="content" placeholder="Note Content" required>
                <button type="submit" name="add_note">Add Note</button>
            </form>
        </div>
    </main>
</div>

</body>
</html>
