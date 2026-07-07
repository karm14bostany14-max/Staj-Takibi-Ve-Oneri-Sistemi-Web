<?php
$host = 'localhost';
$dbname = 'gigabyterebots_stajtakipdb';
$username = 'gigabyterebots_stajtakipdb';
$password = 'BE31,CpmEF0R]HeB';

try {
    $db = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die('Database connection failed: ' . $e->getMessage());
}
?>
