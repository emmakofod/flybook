<?php
$server = $_ENV["DB_SERVER"];
$username = $_ENV["DB_USER"];
$password = $_ENV["DB_PASSWORD"];
$database = $_ENV["DB_NAME"];

try{
	$conn = new PDO("mysql:host=$server;dbname=$database;charset=utf8mb4", $username, $password, [
		PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
		PDO::ATTR_EMULATE_PREPARES => false,
	]);
} catch(PDOException $e){
	error_log("Connection failed: " . $e->getMessage());
	die("Service temporarily unavailable");
}