<?php
// db.php - shared MySQLi connection for the login project.
// XAMPP defaults: user "root", no password, database "user_auth".
$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "user_auth";

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
if (!$conn) {
    // Stop here rather than leaking connection details to the page.
    die("Database connection failed.");
}
mysqli_set_charset($conn, "utf8mb4");
