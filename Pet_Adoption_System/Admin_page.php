
<?php
// database connection

session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch user details from session
$userId = $_SESSION['user_id'];
$name = $_SESSION['user_name'];
$email = $_SESSION['user_email'];
$profileImage = $_SESSION['profile_image'];
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Pet Adoption Admin Profile</title>
        <link rel="stylesheet" href="Css/home.css">
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
       <style>
        .profile-card {
            max-width: 400px;
            margin: auto;
            border-radius: 15px;
            overflow: hidden;
            box-shadow:7px 5px 20px 0px rgb(0 0 0 / 20%);
        }
        .profile-card img {
            width: 100%;
            height: auto;
            border-bottom: 1px solid #ddd;
        }
        .profile-card .card-body {
            text-align: center;
            margin-top: 10px;
        }
    </style>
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
        <h2 class="mt-4 text-center">Welcome Admin</h2>
        <div class="card profile-card mt-4">
            <img src="<?php echo htmlspecialchars($profileImage); ?>" alt="Profile Image">
            <div class="card-body">
                <h3 class="card-title">Admin Profile</h3>
                <p class="card-text">Name: <?php echo htmlspecialchars($name); ?></p>
                <p class="card-text">Email: <?php echo htmlspecialchars($email); ?></p>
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
