<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "market_flow";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($host, $user, $pass, $db);
    $conn->set_charset("utf8mb4");
} catch (Exception $e) {
    die("Kasa sistemi çöktü kral: " . $e->getMessage());
}
?>