<?php

require './DbConnector.php';

header('Content-Type: application/json');

class PetFetcher {

    private $db;

    public function __construct() {
        $this->db = new DbConnector();
    }

    public function fetchAll() {
        try {
            $conn = $this->db->getConnection();
            $sql = "SELECT 
    pets.pet_id,
    pets.pet_name,
    pets.pet_age,
    pets.vaccinate,
    pets.trained,
    pets.category,
    pets.breed,
    pets.colour,
    pets.location,
    pets.email,
    pets.phone,
    pets.gender,
    pets.available,
    pets.pet_image,
    users.user_id,
    users.name AS owner_name,
    users.email AS owner_email,
    users.profile_image AS owner_profile
FROM 
    pets
JOIN 
    users ON pets.user_id = users.user_id;
";
            $stmt = $conn->prepare($sql);
            $stmt->execute();
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if ($data) {
                $response = [
                    'status' => 'success',
                    'message' => 'Data fetched successfully.',
                    'data' => $data
                ];
            } else {
                $response = [
                    'status' => 'success',
                    'message' => 'No data found.',
                    'data' => []
                ];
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

$fetcher = new PetFetcher();
$fetcher->fetchAll();
?>
