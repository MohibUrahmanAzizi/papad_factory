<?php

if (!defined('DB_HOST')) {

    define('DB_HOST', 'localhost');
    define('DB_USER', 'root');
    define('DB_PASS', '');
    define('DB_NAME', 'papad_factory');

    define('CURRENCY_DEFAULT', 'AFG');
    define('SACK_WEIGHT_KG', 50);

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

    if ($conn->connect_error) {
        die("Database Connection Failed: " . $conn->connect_error);
    }
}
