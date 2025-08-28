<?php
session_start();
include 'includes/functions.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guestbook</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="header">
        <div class="header-content">
            <div class="header-flex">
                <div class="header-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                    </svg>
                </div>
                <div>
                    <h1 class="header-title">Guestbook</h1>
                    <p class="header-subtitle">Share your thoughts and connect with others</p>
                </div>
            </div>
            <div class="auth-links">
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </div>
    <div class="main-content">
        <div class="welcome-section">
            <h2 class="welcome-title">Welcome to our Guestbook!</h2>
            <p class="welcome-subtitle">Leave a message, share your thoughts, or just say hello. We'd love to hear from you!</p>
        </div>
        <div class="stats-grid">
            <div class="stat-card messages">
                <svg class="stat-icon messages" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                </svg>
                <div class="stat-number messages"><?php echo getMessageCount(); ?></div>
                <div class="stat-label messages">Messages</div>
            </div>
            <div class="stat-card love">
                <svg class="stat-icon love" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                </svg>
                <div class="stat-number love"><?php echo getTotalLove(); ?></div>
                <div class="stat-label love">Total Love</div>
            </div>
            <div class="stat-card rating">
                <svg class="stat-icon rating" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polygon points="12,2 15.09,8.26 22,9.27 17,14.14 18.18,21.02 12,17.77 5.82,21.02 7,14.14 2,9.27 8.91,8.26"/>
                </svg>
                <div class="stat-number rating"><?php echo getAverageRating(); ?></div>
                <div class="stat-label rating">Average Rating</div>
            </div>
        </div>
        <div class="form-card">
            <div class="form-header">
                <h3 class="form-title" style="text-align: center; margin-bottom: 20px">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 19l7-7 3 3-7 7-3-3z"/>
                        <path d="M18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z"/>
                        <path d="M2 2l7.586 7.586"/>
                        <circle cx="11" cy="11" r="2"/>
                    </svg>
                    Leave a Message
                </h3>
                <p class="form-description">Share your thoughts, feedback, or just say hello to the community!</p>
            </div>
            <div class="form-content">
                <form id="guestbookForm" method="post" action="submit.php">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                    <div class="form-grid">
                        <div class="form-field">
                            <label for="name" class="form-label">Your Name *</label>
                            <input type="text" id="name" name="name" class="form-input" placeholder="Enter your name" required>
                        </div>
                        <div class="form-field">
                            <label for="location" class="form-label">Location (Optional)</label>
                            <input type="text" id="location" name="location" class="form-input" placeholder="City, Country">
                        </div>
                    </div>
                    <div class="form-field">
                        <label class="form-label">How are you feeling?</label>
                        <div class="mood-buttons">
                            <button type="button" class="mood-button active" data-mood="happy">😊 Happy</button>
                            <button type="button" class="mood-button" data-mood="excited">🎉 Excited</button>
                            <button type="button" class="mood-button" data-mood="grateful">🙏 Grateful</button>
                            <button type="button" class="mood-button" data-mood="thoughtful">💭 Thoughtful</button>
                        </div>
                        <input type="hidden" id="mood" name="mood" value="happy" required>
                    </div>
                    <div class="form-field">
                        <label for="message" class="form-label">Your Message *</label>
                        <textarea id="message" name="message" class="form-textarea" placeholder="Share your thoughts, feedback, or just say hello..." required rows="4"></textarea>
                    </div>
                    <button type="submit" class="submit-button" id="submitBtn">Post Message</button>
                </form>
            </div>
        </div>
        <div class="messages-section">
            <h3 class="messages-title">Recent Messages</h3>
            <div id="messagesList">
                <?php
                $sql = "SELECT * FROM entries ORDER BY created_at DESC";
                $stmt = $conn->prepare($sql);
                $stmt->execute();
                $result = $stmt->get_result();
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo '<div class="message-card">';
                        echo '<div class="message-header">';
                        echo '<div class="message-user">';
                        echo '<div class="user-avatar">' . htmlspecialchars($row['name'][0]) . '</div>';
                        echo '<div class="user-info">';
                        echo '<h4>' . htmlspecialchars($row['name']) . '</h4>';
                        if (!empty($row['location'])) {
                            echo '<p>' . htmlspecialchars($row['location']) . '</p>';
                        }
                        echo '</div>';
                        echo '</div>';
                        echo '<div class="message-meta">';
                        echo '<div class="mood-badge ' . htmlspecialchars($row['mood']) . '">' . htmlspecialchars(getMoodEmoji($row['mood'])) . ' ' . htmlspecialchars($row['mood']) . '</div>';
                        echo '<span class="message-time">' . timeAgo($row['created_at']) . '</span>';
                        echo '</div>';
                        echo '</div>';
                        echo '<p class="message-text">' . htmlspecialchars($row['message']) . '</p>';
                        echo '<div class="message-actions">';
                        echo '<form method="post" action="like.php" class="like-form">';
                        echo '<input type="hidden" name="csrf_token" value="' . generateCsrfToken() . '">';
                        echo '<input type="hidden" name="entry_id" value="' . $row['id'] . '">';
                        echo '<button type="submit" name="like_message" class="like-button">❤️ Like</button>';
                        echo '</form>';
                        echo '<form method="post" action="rate.php" class="rate-form">';
                        echo '<input type="hidden" name="csrf_token" value="' . generateCsrfToken() . '">';
                        echo '<input type="hidden" name="entry_id" value="' . $row['id'] . '">';
                        echo '<select name="rating" class="rate-select">';
                        echo '<option value="1">1</option>';
                        echo '<option value="2">2</option>';
                        echo '<option value="3">3</option>';
                        echo '<option value="4">4</option>';
                        echo '<option value="5">5</option>';
                        echo '</select>';
                        echo '<button type="submit" name="submit_rating" class="rate-button">Rate</button>';
                        echo '</form>';
                        echo '</div>';
                        echo '</div>';
                    }
                } else {
                    echo "No messages yet.";
                }
                ?>
            </div>
        </div>
        <div class="footer">
            <p>Thank you for visiting our guestbook! 💜</p>
        </div>
    </div>
    <script>
        const moodButtons = document.querySelectorAll('.mood-button');
        moodButtons.forEach(button => {
            button.addEventListener('click', () => {
                moodButtons.forEach(btn => btn.classList.remove('active'));
                button.classList.add('active');
                document.getElementById('mood').value = button.dataset.mood;
            });
        });
    </script>
</body>
</html>
