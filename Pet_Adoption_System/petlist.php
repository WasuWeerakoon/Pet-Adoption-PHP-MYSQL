<?php
// database connection
include './DbConnector.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch user details from session
$userId = $_SESSION['user_id'];
$userName = $_SESSION['user_name'];
$userEmail = $_SESSION['user_email'];
$profileImage = $_SESSION['profile_image'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <link rel="stylesheet" href="Css/home.css">
    <link rel="stylesheet" href="Css/listpet.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    
</head>
<body>
    <!-----------Navbar--------->
    <nav class="navbar navbar-light">
        <a class="navbar-brand" href="Homepage.php">
            <img src="pictures/pet-shop-silhouette-logo-illustration-free-vector__1_-removebg-preview.png" alt="" class="site-logo"><b>Take Me Home</b>
        </a>
        
        <ul class="nav justify-content-end" id="nav-menu">
            <li class="nav-item">
                <a class="link" aria-current="page" href="Homepage.php">Home</a>
            </li>
            <li class="nav-item">
                <a class="link" href="about.php">About</a>
            </li>
            <li class="nav-item">
                <a class="link" href="petlist.php">List a Pet</a>
            </li>
            <li class="nav-item">
                <a class="link" href="petpage.php">Find a Pet</a>
            </li>
            <li class="nav-item">
                <a class="link  fw-bold" href="logout.php">
                    <img src="pictures/login.jpg" alt="Logo" class="auth-logo">Log Out
                </a>
            </li>
        </ul>
        <button class="navbar-toggler" type="button" onclick="toggleMenu()">
            <span class="navbar-toggler-icon fw-bold"></span>
        </button>
    </nav>

    <main class="container my-5">
        <!-- Profile Section -->
        <section class="profile-section mb-4">
            <div class="profile-details d-flex align-items-center">
                <img src="<?php echo htmlspecialchars($profileImage); ?>" alt="Profile Picture" class="rounded-circle mr-3" style="width: 100px; height: 100px; margin-right: 30px;">
                <div>
                    <p><strong>Name:</strong> <?php echo htmlspecialchars($userName); ?></p>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($userEmail); ?></p>
                </div>
            </div>
            <a href="list_pet_form.php" class="btn btn-primary mt-3">Create New Item</a>
        </section>

        <!-- CRUD Section -->
        <section class="crud-section" id="crudSection">
            <!-- Create Form (Initially Hidden) -->
            <div id="createForm" class="card mb-4" style="display: none;">
                <div class="card-body">
                    <h2 id="formTitle">Create New Item</h2>
                    <form id="createItemForm" enctype="multipart/form-data">
                        <!-- Form fields will be dynamically added here -->
                        <button type="submit" class="btn btn-success">Save Changes</button>
                    </form>
                </div>
            </div>

            <!-- Already Created Items Section -->
            <div id="crudItems" class="d-flex flex-wrap">
                <!-- Existing items will be added dynamically here -->
            </div>
        </section>
    </main>

    <div id="editFormContainer"></div>

   
   
    <script>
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
    <script src="petlist.js"></script>
</body>
</html>
