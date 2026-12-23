<?php
// XAMPP MySQL connection settings
$host = 'localhost';
$dbname = 'edumanage';
$dbuser = 'root';
$dbpass = ''; // Default XAMPP password is usually blank
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $conn = new mysqli($host, $dbuser, $dbpass, $dbname);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    exit('Database connection failed. Start Apache and MySQL in XAMPP, then import database.sql in phpMyAdmin.');
}
?>
