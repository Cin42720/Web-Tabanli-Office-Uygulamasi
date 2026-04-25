<?php
declare(strict_types=1);

require __DIR__ . '/../config.php';

$asJson = isset($_GET['json']);
if ($asJson) {
    header('Content-Type: application/json; charset=utf-8');
}

try {
    ensure_schema();
    $rows = db()
        ->query('SELECT id, datetime, data FROM office_records ORDER BY id DESC LIMIT 50')
        ->fetchAll();
} catch (Throwable $error) {
    http_response_code(500);
    if ($asJson) {
        echo json_encode(['ok' => false, 'error' => $error->getMessage()]);
        exit;
    }
    echo '<pre>Veritabanı hatası: ' . htmlspecialchars($error->getMessage(), ENT_QUOTES, 'UTF-8') . '</pre>';
    exit;
}

if ($asJson) {
    $out = [];
    foreach ($rows as $row) {
        $out[] = [
            'id' => (int) $row['id'],
            'datetime' => $row['datetime'],
            'data' => json_decode($row['data'], true),
        ];
    }
    echo json_encode(['ok' => true, 'rows' => $out], JSON_UNESCAPED_UNICODE);
    exit;
}
?><!doctype html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Kayıtlar | Mantle</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body class="records-page">
  <main class="records-shell">
    <a class="link" href="../index.php">Uygulamaya dön</a>
    <h1>office_records</h1>
    <p class="muted">Son 50 MySQL kaydı.</p>

    <?php if (!$rows): ?>
      <p class="empty">Henüz kayıt yok. Uygulamadan Kaydet düğmesine basın.</p>
    <?php else: ?>
      <div class="table-wrap">
        <table class="records-table">
          <tr>
            <th>ID</th>
            <th>Zaman</th>
            <th>JSON</th>
          </tr>
          <?php foreach ($rows as $row): ?>
            <tr>
              <td><?= (int) $row['id'] ?></td>
              <td><?= htmlspecialchars($row['datetime'], ENT_QUOTES, 'UTF-8') ?></td>
              <td><pre><?= htmlspecialchars(json_encode(json_decode($row['data']), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8') ?></pre></td>
            </tr>
          <?php endforeach; ?>
        </table>
      </div>
    <?php endif; ?>
  </main>
</body>
</html>
