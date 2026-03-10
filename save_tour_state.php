declare(strict_types=1);
<?php
header('Content-Type: application/json');

require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'ok' => false,
        'message' => 'Method not allowed'
    ]);
    exit;
}

$userId = isset($_POST['user_id']) ? (int)$_POST['user_id'] : 0;
$completed = isset($_POST['completed']) ? (int)$_POST['completed'] : 0;

if ($userId <= 0) {
    http_response_code(400);
    echo json_encode([
        'ok' => false,
        'message' => 'Invalid user id'
    ]);
    exit;
}

$completed = $completed === 1 ? 1 : 0;

$stmt = $pdo->prepare('UPDATE users SET tour_completed = ? WHERE id = ?');
$stmt->execute([$completed, $userId]);

echo json_encode([
    'ok' => true,
    'message' => 'Tour state saved',
    'tour_completed' => $completed
]);