<?php 
$host = 'localhost'; 
$port = '3306'; 
$dbName = 'products'; 
$username = 'root'; 
$password = ''; 

// Using variable names consistently
$dsn = "mysql:host=$host;port=$port;dbname=$dbName;charset=utf8";

try { 
    $pdo = new PDO($dsn, $username, $password); 
    // This helps catch database errors like missing tables
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); 
} 
catch (PDOException $e) { 
    // If connection fails, show the error message
    die("Connection failed: " . $e->getMessage());
} 
?>