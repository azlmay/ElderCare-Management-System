<?php

session_start();
unset($_SESSION["firstName"]);
unset($_SESSION["lastName"]);
unset($_SESSION["role"]);
unset($_SESSION["id"]);
session_destroy();

$location = "../index.php";
header("Location: " . $location);
