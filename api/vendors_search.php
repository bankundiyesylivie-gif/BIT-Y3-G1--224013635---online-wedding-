<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
require __DIR__ . '/../config/database.php';

$query = trim((string) ($_GET['q'] ?? ''));
$query = mb_substr($query, 0, 100);

try {
    if ($query === '') {
        echo json_encode(['success' => true, 'vendors' => []]);
        exit;
    }
    $stmt = getDatabase()->prepare(
        'SELECT vendor_id, name, service_type, price, contact_email
         FROM vendors
         WHERE name LIKE ? OR service_type LIKE ?
         ORDER BY name
         LIMIT 20'
    );
    $like = '%' . $query . '%';
    $stmt->execute([$like, $like]);
    echo json_encode(['success' => true, 'vendors' => $stmt->fetchAll()]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Unable to search vendors.']);
}
