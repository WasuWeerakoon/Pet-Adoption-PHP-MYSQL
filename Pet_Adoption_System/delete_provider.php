<?php
session_start();
require_once 'DbConnector.php';


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}


if (!isset($_GET['id'])) {
    header("Location: Adminproviderslist.php");
    exit();
}

$providerId = $_GET['id'];

try {
  
    $db = new DbConnector();
    $conn = $db->getConnection();

    $stmt = $conn->prepare("DELETE FROM users WHERE user_id = :user_id");
    $stmt->bindParam(':user_id', $providerId, PDO::PARAM_INT);

  
    if ($stmt->execute()) {
        
        $_SESSION['success'] = "Provider deleted successfully.";
    } else {
        
        $_SESSION['error'] = "Failed to delete provider.";
    }
} catch (PDOException $e) {
   
    $_SESSION['error'] = "Error: " . $e->getMessage();
}


header("Location: Adminproviderslist.php");
exit();
?>
