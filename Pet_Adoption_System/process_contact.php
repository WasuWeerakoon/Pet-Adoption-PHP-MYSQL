<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $message = $_POST["message"];
    $result = "";

    // Simple email validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $result = "Invalid email format";
    } else {
        // Database connection
        require_once "DbConnector.php";
        $db = new DbConnector();
        $conn = $db->getConnection();

        // Insert data into the database
        $stmt = $conn->prepare("INSERT INTO contact_submissions (name, email, message) VALUES (:name, :email, :message)");
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':message', $message);

        if ($stmt->execute()) {
            $result = "Message sent successfully!";
        } else {
            $result = "Failed to send message.";
        }

        // Close the connection
        $conn = null;
    }

    header("Location: contact.php?result=" . urlencode($result));
    exit();
}
?>
