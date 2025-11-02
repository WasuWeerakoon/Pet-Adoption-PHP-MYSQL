<?php
session_start();
require_once 'DbConnector.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}


if (!isset($_GET['id'])) {
    header("Location: AdminPets_list.php");
    exit();
}

$petId = $_GET['id'];

try {
  
    $db = new DbConnector();
    $conn = $db->getConnection();

   
    $stmt = $conn->prepare("DELETE FROM pets WHERE pet_id = :pet_id");
    $stmt->bindParam(':pet_id', $petId, PDO::PARAM_INT);

    
    if ($stmt->execute()) {
       
        $_SESSION['success'] = "Pet deleted successfully.";
    } else {
        
        $_SESSION['error'] = "Failed to delete pet.";
    }
} catch (PDOException $e) {
  
    $_SESSION['error'] = "Error: " . $e->getMessage();
}


header("Location: AdminPets_list.php");
exit();
?>
