<?php
session_start();
include 'includes/functions.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_rating'])) {
    // Validate CSRF token
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
        die("CSRF token validation failed.");
    }

    // Validate and sanitize inputs
    if (!isset($_POST['entry_id'], $_POST['rating']) || !is_numeric($_POST['entry_id']) || !is_numeric($_POST['rating'])) {
        die("Invalid input.");
    }

    $entry_id = (int)$_POST['entry_id'];
    $rating = (int)$_POST['rating'];
    $user_id = $_SESSION['user_id'];

    // Validate rating range
    if ($rating < 1 || $rating > 5) {
        die("Invalid rating value.");
    }

    global $conn;

    // Check if the user has already rated this message
    $check_sql = "SELECT * FROM ratings WHERE user_id = ? AND entry_id = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("ii", $user_id, $entry_id);
    $check_stmt->execute();
    $result = $check_stmt->get_result();

    if ($result->num_rows == 0) {
        // User has not rated this message yet
        $sql = "INSERT INTO ratings (user_id, entry_id, rating) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iii", $user_id, $entry_id, $rating);
        $stmt->execute();
        $stmt->close();
    }
    $check_stmt->close();
}

// Redirect back to the guestbook
header("Location: index.php");
exit();
?>
