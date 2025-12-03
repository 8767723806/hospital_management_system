<?php
// You can place commonly used functions here

// Example: Sanitize input
function sanitizeInput($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

// Example: Format date
function formatDate($date) {
    return date('d M Y', strtotime($date));
}

// Example: Show success/error message (basic)
function flashMessage($msg, $type = 'success') {
    return "<div class='$type'>$msg</div>";
}
?>
