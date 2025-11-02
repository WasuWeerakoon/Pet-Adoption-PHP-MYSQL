<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require './DbConnector.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']); 

    if ($id > 0) {
        $db = new DbConnector();
        $conn = $db->getConnection();

        
        $stmt = $conn->prepare("SELECT pet_image FROM pets WHERE pet_id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $pet_image = $stmt->fetchColumn();

        
        if ($pet_image) {
            $file_path = 'img/' . $pet_image;
            if (file_exists($file_path)) {
                unlink($file_path);
            }
        }

       
        $stmt = $conn->prepare("DELETE FROM pets WHERE pet_id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Item deleted successfully.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to delete item.']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid ID.']);
    }
}
?>
