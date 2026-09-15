<?php
function getDB() {
    $host = getenv('MYSQLHOST') ?: getenv('DB_HOST') ?: 'localhost';
    $port = getenv('MYSQLPORT') ?: getenv('DB_PORT') ?: '3306';
    $dbname = getenv('MYSQLDATABASE') ?: getenv('DB_NAME') ?: 'bloodbridge_db';
    $username = getenv('MYSQLUSER') ?: getenv('DB_USER') ?: 'root';
    $password = getenv('MYSQLPASSWORD') ?: getenv('DB_PASS') : '';

    $conn = new mysqli($host, $username, $password, $dbname, (int)$port);

    if ($conn->connect_error) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Database connection failed']);
        exit;
    }

    return $conn;
}
