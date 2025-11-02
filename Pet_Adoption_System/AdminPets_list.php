<?php
session_start();
// database connection

include './AdminFetchpets.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch user details from session
$userId = $_SESSION['user_id'];

$petsFetchers = new PetFetchers();
$pets = $petsFetchers->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Pet Adoption Pets List</title>
        <link rel="stylesheet" href="Css/adminpetslist.css">
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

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
            <h2 class="mt-4">Pets List Details</h2>
            <div class="details mt-4">

                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>Name</th>
                                <th>Age</th>
                                <th>Vaccinated</th>
                                <th>Trained</th>
                                <th>Category</th>
                                <th>Breed</th>
                                <th>Colour</th>
                                <th>Location</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Gender</th>
                                <th>Available</th>
                                <th>Image</th>
                                <th>CRUD Operation</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($pets)): ?>
                                <?php foreach ($pets as $pet): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($pet['pet_id']) ?></td>
                                        <td><?= htmlspecialchars($pet['pet_name']) ?></td>
                                        <td><?= htmlspecialchars($pet['pet_age']) ?></td>
                                        <td><?= htmlspecialchars($pet['vaccinate']) ?></td>
                                        <td><?= htmlspecialchars($pet['trained']) ?></td>
                                        <td><?= htmlspecialchars($pet['category']) ?></td>
                                        <td><?= htmlspecialchars($pet['breed']) ?></td>
                                        <td><?= htmlspecialchars($pet['colour']) ?></td>
                                        <td><?= htmlspecialchars($pet['location']) ?></td>
                                        <td><?= htmlspecialchars($pet['email']) ?></td>
                                        <td><?= htmlspecialchars($pet['phone']) ?></td>
                                        <td><?= htmlspecialchars($pet['gender']) ?></td>
                                        <td><?= htmlspecialchars($pet['available'] ? 'Yes' : 'No') ?></td>
                                        <td><img src="<?= htmlspecialchars($pet['pet_image']) ?>" alt="Pet Image" class="img-fluid" style="max-width: 100px;"></td>
                                        <td>
                                            <!-- Add CRUD operations links/buttons here -->
                                            <a href="delete_pet.php?id=<?= htmlspecialchars($pet['pet_id']) ?>" class="button">Delete</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="15">No pets found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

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

    </body>
</body>
</html>
