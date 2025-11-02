<?php
session_start();

require './DbConnector.php';

header('Content-Type: application/json');


if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    echo json_encode([
        'status' => 'error',
        'message' => 'User not logged in or invalid user ID.',
        'data' => []
    ]);
    exit();
}

$user_id = $_SESSION['user_id'];

class PetFetcher {
    private $db;
    private $user_id;

    public function __construct($user_id) {
        $this->db = new DbConnector();
        $this->user_id = $user_id;
    }

    public function fetchAll() {
        try {
            $conn = $this->db->getConnection();
            $sql = "SELECT * FROM pets WHERE user_id = ?"; 
            $stmt = $conn->prepare($sql);
            $stmt->bindValue(1, $this->user_id, PDO::PARAM_INT);
            $stmt->execute();
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $response = [
                'status' => 'success',
                'message' => 'Data fetched successfully.',
                'data' => $data
            ];

            if (empty($data)) {
                $response['message'] = 'No data found.';
            }
        } catch (PDOException $e) {
            $response = [
                'status' => 'error',
                'message' => 'Error fetching data: ' . $e->getMessage(),
                'data' => []
            ];
        }

        echo json_encode($response);
    }
}

$fetcher = new PetFetcher($user_id);
$fetcher->fetchAll();
?>
