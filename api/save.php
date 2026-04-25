<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'POST kullanın']);
    exit;
}

$raw = file_get_contents('php://input');
if ($raw === false || $raw === '') {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Boş istek gövdesi']);
    exit;
}

if (strlen($raw) > 16 * 1024 * 1024) {
    http_response_code(413);
    echo json_encode(['ok' => false, 'error' => 'Yük çok büyük']);
    exit;
}

$payload = json_decode($raw, true);
if (!is_array($payload)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Geçersiz JSON']);
    exit;
}

try {
    ensure_schema();
    $normalized = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $stmt = db()->prepare('INSERT INTO office_records (datetime, data) VALUES (NOW(), CAST(? AS JSON))');
    $stmt->execute([$normalized]);
    echo json_encode(['ok' => true, 'id' => (int) db()->lastInsertId()]);
} catch (Throwable $error) {
    http_response_code(500);
    error_log('save.php: ' . $error->getMessage());
    echo json_encode(['ok' => false, 'error' => $error->getMessage()]);
}
