<?php

// Database configuration
$host = "localhost";
$user = "bloguser";
$password = "blogpassword";
$database = "blogdb";


// Create database connection
$conn = new mysqli(
    $host,
    $user,
    $password,
    $database
);


// Check connection
if ($conn->connect_error) {

    error_log(
        "Database connection failed: " .
        $conn->connect_error
    );

    http_response_code(500);

    exit("Database connection error.");
}


// Use UTF-8 / UTF-8MB4
if (!$conn->set_charset("utf8mb4")) {

    error_log(
        "Failed to set database charset: " .
        $conn->error
    );

    http_response_code(500);

    exit("Database configuration error.");
}

?>
