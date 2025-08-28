<?php
include 'db.php';

function getMessageCount() {
    global $conn;
    $sql = "SELECT COUNT(*) as count FROM entries";
    $result = $conn->query($sql);
    if ($result) {
        $row = $result->fetch_assoc();
        return (int)$row['count'];
    }
    error_log("Error fetching message count: " . $conn->error);
    return 0;
}

function getTotalLove() {
    global $conn;
    $sql = "SELECT SUM(likes) as total_love FROM entries";
    $result = $conn->query($sql);
    if ($result) {
        $row = $result->fetch_assoc();
        return (int)($row['total_love'] ?? 0);
    }
    error_log("Error fetching total love: " . $conn->error);
    return 0;
}

function getAverageRating() {
    global $conn;
    $sql = "SELECT AVG(rating) as average_rating FROM ratings";
    $result = $conn->query($sql);
    if ($result) {
        $row = $result->fetch_assoc();
        return $row['average_rating'] ? number_format((float)$row['average_rating'], 1) : 0;
    }
    error_log("Error fetching average rating: " . $conn->error);
    return 0;
}

function getMoodEmoji($mood) {
    $moodEmojis = [
        'happy' => '😊',
        'excited' => '🎉',
        'grateful' => '🙏',
        'thoughtful' => '💭'
    ];
    return $moodEmojis[$mood] ?? '😐';
}

function timeAgo($datetime) {
    try {
        $now = new DateTime();
        $ago = new DateTime($datetime);
        $diff = $now->diff($ago);

        $string = [];
        if ($diff->y > 0) {
            $string[] = $diff->y . ' year' . ($diff->y > 1 ? 's' : '');
        }
        if ($diff->m > 0) {
            $string[] = $diff->m . ' month' . ($diff->m > 1 ? 's' : '');
        }
        if ($diff->d > 0) {
            $string[] = $diff->d . ' day' . ($diff->d > 1 ? 's' : '');
        }
        if ($diff->h > 0) {
            $string[] = $diff->h . ' hour' . ($diff->h > 1 ? 's' : '');
        }
        if ($diff->i > 0) {
            $string[] = $diff->i . ' minute' . ($diff->i > 1 ? 's' : '');
        }
        if ($diff->s > 0 && empty($string)) {
            $string[] = $diff->s . ' second' . ($diff->s > 1 ? 's' : '');
        }

        return empty($string) ? 'just now' : implode(', ', $string) . ' ago';
    } catch (Exception $e) {
        error_log("Error calculating time ago: " . $e->getMessage());
        return 'some time ago';
    }
}

function generateCsrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}
?>
