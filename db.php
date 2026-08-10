<?php
/**
 * Database connection.
 * Section 4.14 (Technology and Tools Used) — MySQL via PDO for
 * parameterized queries (Section 4.18 — SQL injection prevention).
 */

$DB_HOST = "localhost";
$DB_NAME = "sms_kabo";
$DB_USER = "root";      // change to your MySQL user
$DB_PASS = "";          // change to your MySQL password

try {
    $pdo = new PDO(
        "mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
