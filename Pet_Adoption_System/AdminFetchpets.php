<?php

require './DbConnector.php';

class PetFetchers {
    private $db;

    public function __construct() {
        $this->db = new DbConnector();
    }

    public function fetchAll() {
        try {
            $conn = $this->db->getConnection();
            $sql = "SELECT * FROM pets"; 
            $stmt = $conn->prepare($sql);
            $stmt->execute();
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $data;
        } catch (PDOException $e) {
            return [];
        }
    }
}

