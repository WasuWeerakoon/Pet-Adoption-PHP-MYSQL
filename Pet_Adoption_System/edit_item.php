<?php
require './DbConnector.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $db = new DbConnector();
    $conn = $db->getConnection();

    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;

    if ($id <= 0) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid ID provided.']);
        exit;
    }

    $sql = "SELECT * FROM pets WHERE pet_id = :id";
    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        echo json_encode(['status' => 'error', 'message' => 'Database prepare error']);
        exit;
    }

    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    if ($stmt->execute()) {
        $item = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($item) {
            echo json_encode(['status' => 'success', 'data' => $item]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'No record found']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Database execute error']);
    }

    $conn = null; 
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
}
?>
