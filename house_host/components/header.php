<?php
require_once '../classes/DbConnector.php';
require_once '../classes/User.php';
require_once '../classes/Notification.php';

use Classes\DbConnector;
use Classes\User;
use Classes\Notification;

$con = DbConnector::getConnection();

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'host') {
    header('Location: ../index.php');
    exit();
}

$user = User::getUserById($con, $_SESSION['id']);
$notifications = Notification::getNotificationsByReceiverId($con, $user->getUserId());
$unreadCount = Notification::countUnreadByReceiverId($con, $user->getUserId());
?>

<!-- Add top margin to body -->
<style>
    body {
        margin-top: 70px;
    }
</style>

<!-- Navbar -->
<nav class="navbar default-layout-navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
    <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
        <a class="navbar-brand brand-logo">
            <img src="../assets/images/logo.svg" alt="logo" style="height: 120px; width: 180px" />
        </a>
        <a class="navbar-brand brand-logo-mini">
            <img src="../assets/images/logo-mini.svg" alt="logo" />
        </a>
    </div>
    <div class="navbar-menu-wrapper d-flex align-items-stretch">
        <!-- Fix 1: Sidebar toggle using data-toggle="minimize" -->
        <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
            <span class="mdi mdi-menu"></span>
        </button>

        <ul class="navbar-nav navbar-nav-right ms-auto">
            <!-- Profile dropdown -->
            <li class="nav-item nav-profile dropdown">
                <a class="nav-link dropdown-toggle" id="profileDropdown" href="#" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="nav-profile-img">
                        <img src="../assets/images/faces/face1.jpg" alt="profile image">
                        <span class="availability-status online"></span>
                    </div>
                    <div class="nav-profile-text">
                        <p class="mb-1 text-black"><?= htmlspecialchars($user->getFirstName()) ?></p>
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
                    <li><a class="dropdown-item" href="#"><i class="mdi mdi-cached me-2 text-success"></i>Activity Log</a></li>
                    <li>
                        <hr class="dropdown-divider" />
                    </li>
                    <li><a class="dropdown-item" href="../../controllers/logout.php"><i class="mdi mdi-logout me-2 text-primary"></i>Sign Out</a></li>
                </ul>
            </li>

            <!-- Fullscreen button -->
            <li class="nav-item d-none d-lg-block full-screen-link">
                <a class="nav-link" href="#" id="fullscreen-button"><i class="mdi mdi-fullscreen"></i></a>
            </li>

            <!-- Messages dropdown -->
            <li class="nav-item dropdown">
                <a class="nav-link count-indicator dropdown-toggle" id="messageDropdown" href="#" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="mdi mdi-email-outline"></i>
                    <span class="count-symbol bg-warning"></span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end navbar-dropdown preview-list" aria-labelledby="messageDropdown" style="min-width: 320px;">
                    <h6 class="p-3 mb-0">Messages</h6>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li class="text-center p-2">No new messages</li>
                </ul>
            </li>

            <!-- Notifications dropdown -->
            <li class="nav-item dropdown">
                <a class="nav-link count-indicator dropdown-toggle" id="notificationDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="mdi mdi-bell-outline"></i>
                    <?php if ($unreadCount > 0): ?>
                        <span class="count-symbol bg-danger"></span>
                    <?php endif; ?>

                </a>
                <ul class="dropdown-menu dropdown-menu-end navbar-dropdown preview-list" aria-labelledby="notificationDropdown" style="min-width: 360px; max-height: 400px; overflow-y: auto;">
                    <li>
                        <h6 class="p-3 mb-0">Notifications</h6>
                    </li>
                    <li>
                        <hr class="dropdown-divider" />
                    </li>

                    <?php if (empty($notifications)): ?>
                        <li class="text-center p-2">No new notifications</li>
                    <?php else: ?>
                        <?php foreach ($notifications as $notif): ?>
                            <li>
                                <a href="#" class="dropdown-item preview-item d-flex align-items-start notification-item"
                                    data-bs-toggle="modal" data-bs-target="#notificationModal"
                                    data-message="<?= htmlspecialchars($notif->getMessage(), ENT_QUOTES) ?>"
                                    data-date="<?= date('M d, Y H:i', strtotime($notif->getDateSent())) ?>"
                                    data-read="<?= $notif->getIsRead() ? 'true' : 'false' ?>"
                                    data-notification-id="<?= $notif->getNotificationId() ?>">
                                    <div class="preview-thumbnail">
                                        <div class="preview-icon <?= $notif->getIsRead() ? 'bg-success' : 'bg-warning'; ?>">
                                            <i class="mdi mdi-bell"></i>
                                        </div>
                                    </div>
                                    <div class="preview-item-content flex-grow-1">
                                        <h6 class="preview-subject mb-1 text-truncate" style="max-width: 240px;"><?= htmlspecialchars($notif->getMessage()) ?></h6>
                                        <p class="text-gray ellipsis mb-0 small"><?= date('M d, Y H:i', strtotime($notif->getDateSent())) ?></p>
                                    </div>
                                    <div>
                                        <?php if ($notif->getIsRead()): ?>
                                            <span class="badge bg-success">Read</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark">New</span>
                                        <?php endif; ?>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <hr class="dropdown-divider" />
                            </li>
                        <?php endforeach; ?>
                    <?php endif; ?>

                    <li class="text-center p-2">
                        <a href="#" class="text-decoration-none">See all notifications</a>
                    </li>
                </ul>
            </li>

            <li class="nav-item nav-settings d-none d-lg-block">
                <a class="nav-link" href="#"><i class="mdi mdi-format-line-spacing"></i></a>
            </li>
        </ul>

        <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas" aria-label="Toggle sidebar">
            <span class="mdi mdi-menu"></span>
        </button>
    </div>
</nav>

<!-- Modal for full notification -->
<div class="modal fade" id="notificationModal" tabindex="-1" aria-labelledby="notificationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="notificationModalLabel">Notification Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p id="notif-message" style="white-space: pre-wrap;"></p>
                <small class="text-muted" id="notif-date"></small>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.notification-item').forEach(item => {
        item.addEventListener('click', event => {
            event.preventDefault();

            const message = item.getAttribute('data-message');
            const date = item.getAttribute('data-date');
            const isRead = item.getAttribute('data-read') === 'true';
            const notificationId = item.getAttribute('data-notification-id');

            document.getElementById('notif-message').textContent = message;
            document.getElementById('notif-date').textContent = date;

            if (!isRead) {
                fetch('controllers/mark_notification_read.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            notification_id: notificationId
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            const badge = item.querySelector('.badge');
                            if (badge) {
                                badge.textContent = 'Read';
                                badge.classList.remove('bg-warning', 'text-dark');
                                badge.classList.add('bg-success');
                            }
                            const icon = item.querySelector('.preview-icon');
                            if (icon) {
                                icon.classList.remove('bg-warning');
                                icon.classList.add('bg-success');
                            }
                            item.setAttribute('data-read', 'true');
                            const unreadCount = document.querySelectorAll('.notification-item[data-read="false"]').length;
                            if (unreadCount === 0) {
                                const notifCount = document.querySelector('#notificationDropdown > .count-symbol');
                                if (notifCount) notifCount.style.display = 'none';
                            }
                        }
                    })
                    .catch(err => console.error('Error marking notification read:', err));
            }
        });
    });
</script>