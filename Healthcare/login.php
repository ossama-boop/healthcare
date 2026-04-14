<?php
session_start();
require_once "db_connection.php";  

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    try {
        $stmt = $conn->prepare("SELECT * FROM user WHERE email = :email");
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user['password'] === $password) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['email'] = $user['email'];
                header("Location: page9.html");
                exit();
            } else {
                echo "Wrong password!";
            }
        } 
        else {
        
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $name = "New User"; 

            $insertStmt = $conn->prepare("INSERT INTO user (name, email, password) VALUES (:name, :email, :password)");
            $insertStmt->bindParam(':name', $name);
            $insertStmt->bindParam(':email', $email);
            $insertStmt->bindParam(':password', $hashedPassword);
            $insertStmt->execute();

           
            $_SESSION['user_id'] = $conn->lastInsertId();
            $_SESSION['email'] = $email;

            header("Location: page9.html");
            exit();
        }
    } 
    
        catch (PDOException $e) {
        echo "Query failed: " . $e->getMessage();
    }
} else {
    echo "Invalid request method.";
}
?>