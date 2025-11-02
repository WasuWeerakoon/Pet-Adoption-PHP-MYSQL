<?php

session_start();
if (!isset($_SESSION['user_id']) ) {
    header("Location: login.php");
    exit();
}

require_once "DbConnector.php";
$db = new DbConnector();
$conn = $db->getConnection();


$stmt = $conn->prepare("SELECT * FROM contact_submissions");
$stmt->execute();
$submissions = $stmt->fetchAll(PDO::FETCH_ASSOC);


$conn = null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Contact Submissions</title>
   <link rel="stylesheet" href="Css/adminpetslist.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
   
    <style>
        .card {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border: none;
            margin-bottom: 20px;
        }
        .card-header {
            background-color: #007bff;
            color: white;
        }
    </style>
</head>
<body>
     <nav class="navbar navbar-light">
            <a class="navbar-brand">
                <img src="pictures/pet-shop-silhouette-logo-illustration-free-vector__1_-removebg-preview.png" alt="" class="site-logo"><b>Take Me Home</b>
            </a>
            <ul class="nav justify-content-end" id="nav-menu">
               
                <li class="nav-item">
                    <a class="link" href="Admin_page.php">Admin Profile</a>
                </li>
                <li class="nav-item">
                    <a class="link" href="AdminPets_list.php">Pets List</a>
                </li>
                <li class="nav-item">
                    <a class="link" href="Adminproviderslist.php">Provider Profile </a>
                </li>
                 <li class="nav-item">
                     <a class="link" href="AdminfetchContact.php">Contact_Us Details </a>
                </li>
                <li class="nav-item">
                    <a class="link fw-bold" href="logout.php">
                        <img src="pictures/login.jpg" alt="Logo" class="auth-logo">Logout
                    </a>
                </li>
            </ul>
            <button class="navbar-toggler" type="button" onclick="toggleMenu()">
                <span class="navbar-toggler-icon fw-bold"></span>
            </button>
        </nav>
    <div class="container mt-5">
        <h2>Contact Submissions</h2>
        <div class="row">
            <?php foreach ($submissions as $submission): ?>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        Submission ID: <?php echo htmlspecialchars($submission['id']); ?>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($submission['name']); ?></h5>
                        <h6 class="card-subtitle mb-2 text-muted"><?php echo htmlspecialchars($submission['email']); ?></h6>
                        <p class="card-text"><?php echo nl2br(htmlspecialchars($submission['message'])); ?></p>
                    </div>
                    <div class="card-footer text-muted">
                        Submitted on: <?php echo htmlspecialchars($submission['submitted_at']); ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
     <script>
        let state = false;
        function toggleMenu() {
        
                const navMenu = document.getElementById('nav-menu');
                navMenu.classList.toggle('show');
              
        }
        
        // Close the nav menu when a link is clicked
        document.querySelectorAll('.nav-item .link').forEach(link => {
            link.addEventListener('click', () => {
                const navMenu = document.getElementById('nav-menu');
                navMenu.classList.remove('show');
            });
        });
    </script>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>
