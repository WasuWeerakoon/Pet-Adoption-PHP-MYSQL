<?php
header('Content-Type: application/json');

// Enable error reporting (optional, for debugging)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Include the Database class
require_once './DbConnector.php'; // Adjust the path as needed

// Create a new instance of Database and get the connection
$db = new DbConnector();
$conn = $db->getConnection();

// Check if the request is POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $pet_id = $_POST['pet_id'] ?? '';
    $pet_name = $_POST['pet_name'] ?? '';
    $pet_age = $_POST['pet_age'] ?? '';
    $vaccinate = $_POST['vaccinate'] ?? '';
    $trained = $_POST['trained'] ?? '';
    $category = $_POST['category'] ?? '';
    $breed = $_POST['breed'] ?? '';
    $colour = $_POST['colour'] ?? '';
    $location = $_POST['location'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $available = $_POST['available'] ?? '';
    $gender = $_POST['gender'] ?? '';

    // Validate pet_id
    if (empty($pet_id) || !is_numeric($pet_id)) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Invalid or missing pet_id.'
        ]);
        exit;
    }

    // Prepare SQL statement for update
    try {
        $sql = "UPDATE pets SET 
                pet_name = :pet_name, 
                pet_age = :pet_age, 
                vaccinate = :vaccinate, 
                trained = :trained, 
                category = :category, 
                breed = :breed, 
                colour = :colour, 
                location = :location, 
                email = :email, 
                phone = :phone,
                available = :available,
                gender = :gender 
                WHERE pet_id = :pet_id";
        $stmt = $conn->prepare($sql);
        
        // Bind parameters
        $stmt->bindParam(':pet_id', $pet_id, PDO::PARAM_INT);
        $stmt->bindParam(':pet_name', $pet_name, PDO::PARAM_STR);
        $stmt->bindParam(':pet_age', $pet_age, PDO::PARAM_INT);
        $stmt->bindParam(':vaccinate', $vaccinate, PDO::PARAM_STR);
        $stmt->bindParam(':trained', $trained, PDO::PARAM_STR);
        $stmt->bindParam(':category', $category, PDO::PARAM_STR);
        $stmt->bindParam(':breed', $breed, PDO::PARAM_STR);
        $stmt->bindParam(':colour', $colour, PDO::PARAM_STR);
        $stmt->bindParam(':location', $location, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
        $stmt->bindParam(':available', $available, PDO::PARAM_STR);
        $stmt->bindParam(':gender', $gender, PDO::PARAM_STR);

        // Execute statement
        if ($stmt->execute()) {
            echo json_encode([
                'status' => 'success',
                'message' => 'Data updated successfully!',
                'data' => [
                    'pet_id' => $pet_id,
                    'pet_name' => $pet_name,
                    'pet_age' => $pet_age,
                    'vaccinate' => $vaccinate,
                    'trained' => $trained,
                    'category' => $category,
                    'breed' => $breed,
                    'colour' => $colour,
                    'location' => $location,
                    'email' => $email,
                    'phone' => $phone,
                    'available' => $available,
                    'gender' => $gender
                ],
                'redirect' => 'petlist.php'
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Update failed.'
            ]);
        }
    } catch (PDOException $e) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Error: ' . $e->getMessage()
        ]);
    }

    // Close the connection
    $conn = null;
} else {
    // Handle invalid request
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid request method.'
    ]);
}
?>
