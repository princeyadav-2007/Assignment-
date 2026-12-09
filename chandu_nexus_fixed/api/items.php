<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config.php';

function respond(int $status, array $data): never {
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    respond(405, ['success' => false, 'message' => 'Only POST requests are allowed.']);
}

$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
    respond(400, ['success' => false, 'message' => 'Invalid JSON request.']);
}
$action = $input['action'] ?? '';

try {
    if ($action === 'add') {
        $name = trim((string)($input['item_name'] ?? ''));
        if ($name === '' || mb_strlen($name) > 120) {
            respond(422, ['success' => false, 'message' => 'Enter an item name between 1 and 120 characters.']);
        }
        $stmt = $conn->prepare('INSERT INTO items (item_name) VALUES (?)');
        $stmt->bind_param('s', $name);
        $stmt->execute();
        respond(201, [
            'success' => true,
            'message' => 'Item added successfully.',
            'item' => [
                'id' => $conn->insert_id,
                'item_name' => $name,
                'created_at' => date('M j, Y · H:i')
            ]
        ]);
    }

    if ($action === 'delete') {
        $id = filter_var($input['id'] ?? null, FILTER_VALIDATE_INT);
        if (!$id || $id < 1) {
            respond(422, ['success' => false, 'message' => 'Invalid item ID.']);
        }
        $stmt = $conn->prepare('DELETE FROM items WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        if ($stmt->affected_rows === 0) {
            respond(404, ['success' => false, 'message' => 'Item was not found.']);
        }
        respond(200, ['success' => true, 'message' => 'Item deleted successfully.']);
    }

    respond(400, ['success' => false, 'message' => 'Unknown action.']);
} catch (mysqli_sql_exception $e) {
    error_log('Chandu Nexus API: ' . $e->getMessage());
    respond(500, ['success' => false, 'message' => 'Database operation failed. Check the PHP error log.']);
}
