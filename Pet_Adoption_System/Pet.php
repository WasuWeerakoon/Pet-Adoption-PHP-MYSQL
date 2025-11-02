<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);


require './DbConnector.php'; 
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}


$user_id = $_SESSION['user_id'];

class PetFormHandler {
    private $db;
    private $pet_name;
    private $pet_age;
    private $vaccinate;
    private $trained;
    private $category;
    private $breed;
    private $gender;
    private $available;
    private $colour;
    private $location;
    private $email;
    private $phone;
    private $user_id;
    private $file_uploaded = false;
    private $file_name;

    public function __construct($postData, $fileData, $user_id) {
        $this->db = new DbConnector();
        $this->pet_name = htmlspecialchars(trim($postData['pet_name']));
        $this->pet_age = htmlspecialchars(trim($postData['pet_age']));
        $this->vaccinate = htmlspecialchars(trim($postData['vaccinate']));
        $this->trained = htmlspecialchars(trim($postData['trained']));
        $this->category = htmlspecialchars(trim($postData['category']));
        $this->breed = htmlspecialchars(trim($postData['breed']));
        $this->gender = htmlspecialchars(trim($postData['gender']));
        $this->available = htmlspecialchars(trim($postData['available']));
        $this->colour = htmlspecialchars(trim($postData['colour']));
        $this->location = htmlspecialchars(trim($postData['location']));
        $this->email = htmlspecialchars(trim($postData['email']));
        $this->phone = htmlspecialchars(trim($postData['phone']));
        $this->user_id = $user_id;
        $this->handleFileUpload($fileData);
        $this->saveToDatabase();
    }

    private function handleFileUpload($fileData) {
        $uploadDir = 'Images/';
        if (!is_dir($uploadDir)) {
            if (!mkdir($uploadDir, 0777, true)) {
                die('Failed to create directory.');
            }
        }

        if (isset($fileData['pet_image']) && $fileData['pet_image']['error'] == UPLOAD_ERR_OK) {
            $file_tmp = $fileData['pet_image']['tmp_name'];
            $this->file_name = basename($fileData['pet_image']['name']);
            $file_path = $uploadDir . $this->file_name;

            $allowed_types = ['image/jpeg', 'image/png'];
            if (in_array($fileData['pet_image']['type'], $allowed_types) && $fileData['pet_image']['size'] < 5000000) {
                if (move_uploaded_file($file_tmp, $file_path)) {
                    $this->file_uploaded = true;
                } else {
                    die('Failed to move uploaded file to ' . $file_path);
                }
            } else {
                die('Invalid file type or size. Allowed types: jpeg, png. Max size: 5MB.');
            }
        } else {
            die('File upload error: ' . $fileData['pet_image']['error']);
        }
    }

    private function saveToDatabase() {
        $conn = $this->db->getConnection();

        $sql = "INSERT INTO pets (pet_name, pet_age, vaccinate, trained, category, breed, gender, available, colour, location, email, phone, pet_image, user_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);

        if ($stmt === false) {
            die('Prepare failed: ' . htmlspecialchars($conn->errorInfo()[2]));
        }

        $pet_image = $this->file_uploaded ? 'Images/' . $this->file_name : null;
        $stmt->bindValue(1, $this->pet_name);
        $stmt->bindValue(2, $this->pet_age);
        $stmt->bindValue(3, $this->vaccinate);
        $stmt->bindValue(4, $this->trained);
        $stmt->bindValue(5, $this->category);
        $stmt->bindValue(6, $this->breed);
        $stmt->bindValue(7, $this->gender);
        $stmt->bindValue(8, $this->available);
        $stmt->bindValue(9, $this->colour);
        $stmt->bindValue(10, $this->location);
        $stmt->bindValue(11, $this->email);
        $stmt->bindValue(12, $this->phone);
        $stmt->bindValue(13, $pet_image);
        $stmt->bindValue(14, $this->user_id);

        if (!$stmt->execute()) {
            die('Execute failed: ' . htmlspecialchars($stmt->errorInfo()[2]));
        }

        $stmt->closeCursor();

        // Redirect after successful database operation
        header('Location: petlist.php');
        exit(); // Ensure no further code is executed after redirect
    }
}

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    new PetFormHandler($_POST, $_FILES, $user_id); // Pass the user_id to the constructor
}
?>
