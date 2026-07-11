<?php
/**
 * Database Connection File
 * This file establishes connection to the MySQL database
 * Include this file in any page that needs database access
 */

// Database configuration settings
$host = "localhost";        // Database server (usually localhost)
$username = "root";         // Database username (default is root for XAMPP)
$password = "";             // Database password (default is empty for XAMPP)
$database = "muntu";        // Name of your database

// Create connection to MySQL database
$conn = mysqli_connect($host, $username, $password, $database);

// Check if connection was successful
if (!$conn) {
    // If connection fails, stop execution and show error
    die("Database connection failed: " . mysqli_connect_error());
}

// Set character encoding to UTF-8 to support special characters
mysqli_set_charset($conn, "utf8");

?>
