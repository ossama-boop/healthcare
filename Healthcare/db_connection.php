<?php
$host = "localhost";
$dbName = "health-care";
$user = "root";
$pass = "";

try {
    
    $conn = new PDO("mysql:host=$host;dbname=$dbName;charset=utf8", $user, $pass);
    
    
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Connected successfully";
} catch (PDOException $ex) {
    die("Connection failed: " . $ex->getMessage());
}
?>