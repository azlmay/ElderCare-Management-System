<?php
session_start();

require_once '../classes/User.php';
require_once '../classes/DbConnector.php';

use Classes\User;
use Classes\DbConnector;

// Check if both username (email) and password are set
if (isset($_POST["email"], $_POST["password"])) {
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    // Create database connection
    $connection = DbConnector::getConnection();

    // Create User object with email and password (others can be null)
    $user = new User(
        null, // userId
        null, // firstName
        null, // lastName
        $email,
        $password, // plaintext, will be verified inside authenticate()
        null, // contactNumber
        null, // dob
        null, // address
        null, // status
        null  // userRole
    );

    // Attempt to authenticate user (User::authenticate uses password_verify)
    if ($user->authenticate($connection)) {
        // Authentication successful — set session variables
        $_SESSION["id"] = $user->getUserId();
        $_SESSION["firstName"] = $user->getFirstName();
        $_SESSION["lastName"] = $user->getLastName();
        $_SESSION["role"] = $user->getUserRole();

        // Redirect user based on role
        switch ($user->getUserRole()) {
            case "admin":
                $location = "../admin/dashboard.php";
                break;
            case "doctor":
                $location = "../doctor/dashboard.php";
                break;
            case "host":
                $location = "../house_host/dashboard.php";
                break;
            case "nurse":
                $location = "../nurse/dashboard.php";
                break;
            default:
                $location = "../login.php?status=2"; // Unknown role
        }
    } else {
        // Authentication failed
        $location = "../login.php?status=3"; // Invalid credentials
    }
} else {
    // Missing required inputs
    $location = "../login.php?status=1"; // Required values not submitted
}

header("Location: " . $location);
exit();
