<?php
session_start();

require_once '../../classes/DbConnector.php';
require_once '../../classes/Notification.php';

use Classes\DbConnector;
use Classes\Notification;

if (!isset($_SESSION['id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$con = DbConnector::getConnection();

$input = json_decode(file_get_contents('php://input'), true);
if (empty($input['notification_id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing notification_id']);
    exit;
}

$notificationId = (int)$input['notification_id'];

$notification = Notification::getNotificationById($con, $notificationId);

if (!$notification || $notification->getReceiverId() !== $_SESSION['id']) {
    http_response_code(403);
    echo json_encode(['error' => 'Forbidden']);
    exit;
}

$stmt = $con->prepare("UPDATE notifications SET is_read = 1 WHERE notification_id = ?");
$updated = $stmt->execute([$notificationId]);

if ($updated) {
    echo json_encode(['success' => true]);
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to update']);
}
