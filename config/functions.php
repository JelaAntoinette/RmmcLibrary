<?php
/**
 * Shared helper functions
 * RMMC Library Management System
 */

/**
 * Sanitize user input to prevent XSS.
 */
function sanitizeInput(string $input): string {
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

/**
 * Validate an email address.
 */
function validateEmail(string $email): bool {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Hash a plain-text password.
 */
function hashPassword(string $password): string {
    return password_hash($password, PASSWORD_BCRYPT);
}

/**
 * Verify a plain-text password against a stored hash.
 */
function verifyPassword(string $password, string $hash): bool {
    return password_verify($password, $hash);
}

/**
 * Store a flash message in the session.
 *
 * @param string $type  'success' | 'error' | 'info' | 'warning'
 * @param string $message
 */
function setMessage(string $type, string $message): void {
    $_SESSION[$type] = $message;
}

/**
 * Retrieve and clear a flash message from the session.
 */
function getMessage(string $type): ?string {
    if (isset($_SESSION[$type])) {
        $msg = $_SESSION[$type];
        unset($_SESSION[$type]);
        return $msg;
    }
    return null;
}

/**
 * Redirect to a URL and exit.
 */
function redirect(string $url): void {
    header("Location: $url");
    exit();
}

/**
 * Require the user to be logged in; redirect to login page otherwise.
 */
function requireLogin(): void {
    if (!isset($_SESSION['user_id'])) {
        redirect('0.1.php');
    }
}

/**
 * Require the user to have a specific role.
 */
function requireRole(string $role): void {
    requireLogin();
    if (($_SESSION['role'] ?? '') !== $role) {
        redirect('1.userdashboard.php');
    }
}

/**
 * Format a date string for display.
 */
function formatDate(string $date, string $format = 'M d, Y'): string {
    return date($format, strtotime($date));
}

/**
 * Calculate overdue days from a due date.
 */
function getOverdueDays(string $dueDate): int {
    $due = new DateTime($dueDate);
    $now = new DateTime();
    if ($now <= $due) {
        return 0;
    }
    return (int) $now->diff($due)->days;
}

/**
 * Calculate a fine amount based on overdue days.
 * Default rate: PHP 5.00 per day.
 */
function calculateFine(int $overdueDays, float $ratePerDay = 5.0): float {
    return $overdueDays * $ratePerDay;
}

/**
 * Escape output for safe HTML display.
 */
function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/**
 * Check whether the current user is an admin or librarian.
 */
function isAdminOrLibrarian(): bool {
    return in_array($_SESSION['role'] ?? '', ['admin', 'librarian']);
}

/**
 * Generate a random token (e.g. for password reset).
 */
function generateToken(int $length = 32): string {
    return bin2hex(random_bytes($length));
}

// ─── Library-specific helpers ────────────────────────────────────────────────

/**
 * Fetch available books with optional search/category/pagination.
 */
function getAvailableBooks(Database $db, string $search = '', string $category = 'all', int $limit = 12, int $offset = 0): array {
    $sql    = "SELECT * FROM books WHERE is_active = 1";
    $params = [];

    if (!empty($search)) {
        $sql   .= " AND (title LIKE ? OR author LIKE ? OR isbn LIKE ?)";
        $term   = "%{$search}%";
        $params = array_merge($params, [$term, $term, $term]);
    }
    if ($category !== 'all' && !empty($category)) {
        $sql   .= " AND category = ?";
        $params[] = $category;
    }

    $sql   .= " ORDER BY title ASC LIMIT ? OFFSET ?";
    $params[] = $limit;
    $params[] = $offset;

    return $db->fetchAll($sql, $params);
}

/**
 * Return a list of distinct book categories.
 */
function getBookCategories(Database $db): array {
    $rows = $db->fetchAll("SELECT DISTINCT category FROM books WHERE category IS NOT NULL AND category != '' AND is_active = 1 ORDER BY category ASC");
    return array_column($rows, 'category');
}

/**
 * Check whether a user can borrow a specific book.
 */
function canBorrowBook(int $userId, int $bookId, Database $db): bool {
    // Already borrowed this book?
    $already = $db->fetchOne(
        "SELECT id FROM borrowing_records WHERE user_id = ? AND book_id = ? AND status = 'borrowed'",
        [$userId, $bookId]
    );
    if ($already) return false;

    // Copies available?
    $book = $db->fetchOne("SELECT available_copies FROM books WHERE id = ?", [$bookId]);
    if (!$book || $book['available_copies'] < 1) return false;

    // Borrowing limit (max 5 at a time)
    $count = $db->fetchOne(
        "SELECT COUNT(*) as cnt FROM borrowing_records WHERE user_id = ? AND status = 'borrowed'",
        [$userId]
    );
    if (($count['cnt'] ?? 0) >= 5) return false;

    return true;
}

/**
 * Update (or insert) a user's online status.
 */
function updateUserOnlineStatus(int $userId, bool $isOnline, string $statusMsg = 'Available', Database $db = null): void {
    if (!$db) return;
    try {
        $db->query(
            "INSERT INTO user_status (user_id, is_online, last_seen, status_message)
             VALUES (?, ?, NOW(), ?)
             ON DUPLICATE KEY UPDATE is_online = ?, last_seen = NOW(), status_message = ?",
            [$userId, (int)$isOnline, $statusMsg, (int)$isOnline, $statusMsg]
        );
    } catch (Exception $e) {
        // non-fatal
    }
}

/**
 * Get all conversations for a user.
 */
function getConversations(int $userId, Database $db): array {
    $sql = "SELECT
        c.id as conversation_id,
        CASE WHEN c.user1_id = ? THEN c.user2_id ELSE c.user1_id END as other_user_id,
        CASE WHEN c.user1_id = ? THEN u2.fullname ELSE u1.fullname END as other_user_name,
        m.message as last_message,
        m.created_at as last_message_time,
        COALESCE(us.is_online, 0) as is_online,
        (SELECT COUNT(*) FROM messages
         WHERE recipient_id = ? AND sender_id = CASE WHEN c.user1_id = ? THEN c.user2_id ELSE c.user1_id END
         AND is_read = 0) as unread_count
        FROM conversations c
        JOIN users u1 ON c.user1_id = u1.id
        JOIN users u2 ON c.user2_id = u2.id
        LEFT JOIN messages m ON c.last_message_id = m.id
        LEFT JOIN user_status us ON us.user_id = CASE WHEN c.user1_id = ? THEN c.user2_id ELSE c.user1_id END
        WHERE c.user1_id = ? OR c.user2_id = ?
        ORDER BY c.last_message_at DESC";
    return $db->fetchAll($sql, [$userId, $userId, $userId, $userId, $userId, $userId, $userId]);
}

/**
 * Get all users except the current one (for starting new conversations).
 */
function getOnlineUsers(Database $db, int $excludeUserId): array {
    return $db->fetchAll(
        "SELECT u.id, u.fullname, u.username, COALESCE(us.is_online, 0) as is_online
         FROM users u
         LEFT JOIN user_status us ON us.user_id = u.id
         WHERE u.id != ? AND u.is_active = 1
         ORDER BY COALESCE(us.is_online, 0) DESC, u.fullname ASC",
        [$excludeUserId]
    );
}

/**
 * Count unread messages for a user.
 */
function getUnreadMessageCount(int $userId, Database $db): int {
    $row = $db->fetchOne("SELECT COUNT(*) as cnt FROM messages WHERE recipient_id = ? AND is_read = 0", [$userId]);
    return (int)($row['cnt'] ?? 0);
}
