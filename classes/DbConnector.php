<?php

namespace Classes;

use PDO;
use PDOException;

class DbConnector
{
    private static $host = "localhost";
    private static $db_name = "eldercare_system";
    private static $username = "root";
    private static $password = "";

    // Get PDO connection
    public static function getConnection()
    {
        try {
            $dsn = "mysql:host=" . self::$host . ";dbname=" . self::$db_name;
            $con = new PDO($dsn, self::$username, self::$password);

            return $con;
        } catch (PDOException $e) {
            // In production, use a logger instead of echoing
            die("Database connection error: " . $e->getMessage());
        }
    }
}
