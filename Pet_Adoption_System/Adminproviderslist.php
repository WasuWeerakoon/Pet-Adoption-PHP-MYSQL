<?php
session_start();
// database connection
include './AdminFetchProvider.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch user details from session
$userId = $_SESSION['user_id'];

$providerFetchers = new ProviderFetchers();
$providers = $providerFetchers->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet Adoption Providers List</title>
    <link rel="stylesheet" href="Css/adminpetslist.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</head>
<body>
     <nav class="navbar navbar-light">
            <a class="navbar-brand" >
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
            <div class="container-fluid">
                <h2 class="mt-4">Providers List</h2>
                <div class="details mt-4">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Id</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Profile Image</th>
                                    <th>Created At</th>
                                    <th>CRUD Operation</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($providers)): ?>
                                    <?php foreach ($providers as $provider): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($provider['user_id']) ?></td>
                                            <td><?= htmlspecialchars($provider['name']) ?></td>
                                            <td><?= htmlspecialchars($provider['email']) ?></td>
                                            <td><img src="<?= htmlspecialchars($provider['profile_image']) ?>" alt="Profile Image" class="img-fluid" style="max-width: 100px;"></td>
                                            <td><?= htmlspecialchars($provider['created_at']) ?></td>
                                            <td>
                                                <!-- Add CRUD operations links/buttons here -->
                                                <a href="delete_provider.php?id=<?= htmlspecialchars($provider['user_id']) ?>" class="button">Delete</a>
                                                <!-- Add other CRUD links/buttons as needed -->
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6">No providers found.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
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
