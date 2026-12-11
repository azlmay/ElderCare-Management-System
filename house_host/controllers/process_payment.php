<?php
require_once '../../classes/DbConnector.php';
require_once '../../classes/Payment.php';

use Classes\DbConnector;
use Classes\Payment;

session_start();

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'host') {
    header('Location: ../index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $con = DbConnector::getConnection();

    $paymentId = $_POST['payment_id'] ?? null;
    $cardName = $_POST['card_name'] ?? '';
    $cardNumber = $_POST['card_number'] ?? '';
    $expiry = $_POST['expiry'] ?? '';
    $cvv = $_POST['cvv'] ?? '';

    // Basic validation (add more if you want)
    if (!$paymentId || empty($cardName) || empty($cardNumber) || empty($expiry) || empty($cvv)) {
        header("Location: ../payments.php?msg=Please%20fill%20all%20payment%20fields&icon=error");
        exit();
    }

    // Here you could add real payment gateway integration or card validation.
    // For now, assume payment always succeeds.

    $success = Payment::markAsCompleted($con, $paymentId);

    if ($success) {
        header("Location: ../payments.php?msg=Payment%20marked%20as%20completed&icon=success");
    } else {
        header("Location: ../payments.php?msg=Failed%20to%20update%20payment&icon=error");
    }
    exit();
} else {
    header("Location: ../payments.php?msg=Invalid%20request&icon=error");
    exit();
}
