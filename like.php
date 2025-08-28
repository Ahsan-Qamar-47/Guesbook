<?php
session_start();
include 'includes/functions.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Check if the request method is POST and the like_message action is set
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['like_message'])) {

    // Validate CSRF token
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
        die("CSRF token validation failed.");
    }

    // Validate and sanitize input
    if (!isset($_POST['entry_id']) || !is_numeric($_POST['entry_id'])) {
        die("Invalid entry ID.");
    }

    $entry_id = (int)$_POST['entry_id'];
    $user_id = $_SESSION['user_id'];

    global $conn;

    // Check if the user has already liked this message
    $check_sql = "SELECT * FROM user_likes WHERE user_id = ? AND entry_id = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("ii", $user_id, $entry_id);
    $check_stmt->execute();
    $result = $check_stmt->get_result();

    if ($result->num_rows == 0) {
        // User has not liked this message yet
        $sql = "INSERT INTO user_likes (user_id, entry_id) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $user_id, $entry_id);
        $stmt->execute();
        $stmt->close();

        // Update the likes count in the entries table
        $update_sql = "UPDATE entries SET likes = likes + 1 WHERE id = ?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("i", $entry_id);
        $update_stmt->execute();
        $update_stmt->close();
    }
    $check_stmt->close();
}

// Redirect back to the guestbook
header("Location: index.php");
exit();
?>
