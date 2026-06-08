<?php
/**
 * Helper Functions
 * Global utility functions for the application
 */

use App\Config\Database;

/**
 * Generate CSRF token
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 */
function verify_csrf(string $token): bool
{
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Sanitize input string
 */
function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

/**
 * Redirect to URL
 */
function redirect(string $url): void
{
    header("Location: $url");
    exit;
}

/**
 * Flash message helper
 */
function flash(string $key, string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
        return null;
    }
    if (isset($_SESSION['flash'][$key])) {
        $msg = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $msg;
    }
    return null;
}

/**
 * Format price with currency
 */
function price(float $amount): string
{
    return CURRENCY_SYMBOL . number_format($amount, 2);
}

/**
 * Generate URL with query parameters
 */
function url(string $page, array $params = []): string
{
    $base = APP_URL . '/public/index.php?page=' . $page;
    if (!empty($params)) {
        $base .= '&' . http_build_query($params);
    }
    return $base;
}

/**
 * Clean URL (SEO-friendly slug)
 */
function slugify(string $text): string
{
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    return strtolower($text);
}

/**
 * Get current user from session
 */
function current_user(): ?array
{
    if (!empty($_SESSION['user_id'])) {
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT * FROM users WHERE id = ? AND is_active = 1 LIMIT 1");
        $stmt->execute([$_SESSION['user_id']]);
        return $stmt->fetch() ?: null;
    }
    return null;
}

/**
 * Check if user is logged in
 */
function is_logged_in(): bool
{
    return !empty($_SESSION['user_id']);
}

/**
 * Check if user has role
 */
function has_role(string $role): bool
{
    $user = current_user();
    return $user && $user['role'] === $role;
}

/**
 * Require authentication
 */
function require_auth(): void
{
    if (!is_logged_in()) {
        flash('error', 'Please login to continue.');
        redirect(url('login'));
    }
}

/**
 * Require specific role
 */
function require_role(string $role): void
{
    require_auth();
    if (!has_role($role)) {
        flash('error', 'You do not have permission to access this page.');
        redirect(url('home'));
    }
}

/**
 * Upload file with validation
 */
function upload_file(array $file, string $directory, array $allowed = ['jpg','jpeg','png','webp'], int $maxSize = 2097152): string
{
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new \Exception('File upload error: ' . $file['error']);
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed)) {
        throw new \Exception('Invalid file type. Allowed: ' . implode(', ', $allowed));
    }

    if ($file['size'] > $maxSize) {
        throw new \Exception('File too large. Max size: ' . ($maxSize / 1024 / 1024) . 'MB');
    }

    // Verify MIME type
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    $validMimes = ['image/jpeg','image/png','image/webp','image/gif'];
    if (!in_array($mime, $validMimes)) {
        throw new \Exception('Invalid file content.');
    }

    $filename = uniqid() . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
    $path = __DIR__ . '/../../public/uploads/' . $directory . '/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $path)) {
        throw new \Exception('Failed to move uploaded file.');
    }

    return $filename;
}

/**
 * Pagination helper
 */
function paginate(int $total, int $perPage, int $currentPage): array
{
    $totalPages = (int) ceil($total / $perPage);
    $currentPage = max(1, min($currentPage, $totalPages ?: 1));
    $offset = ($currentPage - 1) * $perPage;

    return [
        'total' => $total,
        'per_page' => $perPage,
        'current_page' => $currentPage,
        'total_pages' => $totalPages,
        'offset' => $offset,
        'has_more' => $currentPage < $totalPages,
    ];
}

/**
 * Log errors
 */
function log_error(string $message): void
{
    error_log('[' . date('Y-m-d H:i:s') . '] ' . $message);
}
