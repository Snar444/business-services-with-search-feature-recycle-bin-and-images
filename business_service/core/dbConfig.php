<?php 
 
$host = "localhost";
$user = "root";
$password = "";
$dbname = "business_service";
$dsn = "mysql:host={$host};dbname={$dbname}";
 
$pdo = new PDO($dsn, $user, $password);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if (session_status() === PHP_SESSION_NONE) {
	session_start();
}
 
?>
