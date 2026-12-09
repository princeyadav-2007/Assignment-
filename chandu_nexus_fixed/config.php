<?php
declare(strict_types=1);

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host = 'localhost';
$username = 'root';
$password = '';
$database = 'chandu_nexus';
$port = 3306; // XAMPP MySQL port: change to 3307 if that is what your Control Panel shows.

try {
    $conn = new mysqli($host, $username, $password, $database, $port);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    error_log('Chandu Nexus DB connection: ' . $e->getMessage());
    http_response_code(500);
    exit('Database connection failed. Check MySQL status, port, database name and password in config.php.');
}
