<?php
// api.php — JSON API
declare(strict_types=1);
require __DIR__ . '/config.php';

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *'); // tighten in production

$action = $_GET['action'] ?? '';

function respond(array $data, int $code = 200): void {
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    switch ($action) {

        // --------------------------------------------------------
        // SAVE  → insert into record_data
        // --------------------------------------------------------
        case 'save':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                respond(['ok' => false, 'error' => 'POST required'], 405);
            }

            $raw = file_get_contents('php://input');
            $in  = json_decode($raw, true);
            if (!is_array($in)) {
                // fallback to form-encoded
                $in = $_POST;
            }

            $email   = trim((string)($in['email']   ?? ''));
            $name    = trim((string)($in['name']    ?? ''));
            $subject = trim((string)($in['subject'] ?? ''));
            $message = trim((string)($in['message'] ?? ''));
            $itemId  = $in['item_id'] ?? null;

            if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                respond(['ok' => false, 'error' => 'Invalid email address.'], 422);
            }
            if ($message === '') {
                respond(['ok' => false, 'error' => 'Message is required.'], 422);
            }
            if (strlen($message) > 5000) {
                respond(['ok' => false, 'error' => 'Message too long.'], 422);
            }

            // item_id must be int or null
            $itemId = ($itemId !== null && $itemId !== '' && is_numeric($itemId))
                ? (int)$itemId : null;

            // If subject wasn't provided, derive from the library item name
            if ($subject === '' && $itemId !== null) {
                $st = $pdo->prepare("SELECT name FROM library_items WHERE id = ?");
                $st->execute([$itemId]);
                $nm = $st->fetchColumn();
                if ($nm) $subject = 'Inquiry: ' . $nm;
            }

            $stmt = $pdo->prepare(
                "INSERT INTO record_data
                   (email, name, subject, message, item_id, ip_address, user_agent)
                 VALUES
                   (:email, :name, :subject, :message, :item_id, :ip, :ua)"
            );
            $stmt->execute([
                ':email'   => $email,
                ':name'    => $name !== '' ? $name : null,
                ':subject' => $subject !== '' ? $subject : null,
                ':message' => $message,
                ':item_id' => $itemId,
                ':ip'      => $_SERVER['REMOTE_ADDR'] ?? null,
                ':ua'      => substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255),
            ]);

            respond([
                'ok' => true,
                'id' => (int)$pdo->lastInsertId()
            ]);

        // --------------------------------------------------------
        // LIST  → read from record_data (for admin / debugging)
        // --------------------------------------------------------
        case 'list':
            $limit = min(200, max(1, (int)($_GET['limit'] ?? 50)));
            $stmt  = $pdo->prepare(
                "SELECT r.id, r.email, r.name, r.subject, r.message,
                        r.item_id, r.ip_address, r.is_read, r.created_at,
                        i.name AS item_name, i.category AS item_category
                 FROM record_data r
                 LEFT JOIN library_items i ON i.id = r.item_id
                 ORDER BY r.created_at DESC
                 LIMIT :lim"
            );
            $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
            $stmt->execute();
            respond(['ok' => true, 'rows' => $stmt->fetchAll()]);

        default:
            respond(['ok' => false, 'error' => 'Unknown action'], 404);
    }
} catch (Throwable $e) {
    error_log('[api.php] ' . $e->getMessage());
    respond(['ok' => false, 'error' => 'Server error'], 500);
}