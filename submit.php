<?php
session_start();
include 'includes/functions.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate CSRF token
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
        die("CSRF token validation failed.");
    }

    // Sanitize and validate inputs
    $name = trim($_POST['name'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $mood = trim($_POST['mood'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $user_id = $_SESSION['user_id'];

    // Validate required fields
    if (empty($name) || empty($message)) {
        die("Name and message are required.");
    }

    // Validate mood
    $allowed_moods = ['happy', 'excited', 'grateful', 'thoughtful'];
    if (!in_array($mood, $allowed_moods)) {
        die("Invalid mood selected.");
    }

    global $conn;

    // Insert the new entry
    $stmt = $conn->prepare("INSERT INTO entries (user_id, name, location, mood, message) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issss", $user_id, $name, $location, $mood, $message);

    if (!$stmt->execute()) {
        die("Error: " . htmlspecialchars($stmt->error));
    }

    $stmt->close();
}

// Redirect back to the guestbook
header("Location: index.php");
exit();
?>
