<?php
// database connection
include './DbConnector.php';
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet Adoption System</title>
    <link href="Css/home.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        .background-wrapper {
            background: url('pictures/8610464.png') no-repeat center center fixed;
            background-size: cover;
            padding-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="background-wrapper">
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
                <?php if (!isset($_SESSION['user_id'])): ?>
                <li class="nav-item">
                    <a class="link fw-bold" href="login.php">
                        <img src="pictures/login.jpg" alt="Logo" class="auth-logo">Log in / Register
                    </a>
                </li>
                <?php else: ?>
                <li class="nav-item">
                    <a class="link fw-bold" href="logout.php">
                        <img src="pictures/login.jpg" alt="Logo" class="auth-logo">Log Out
                    </a>
                </li>
                <?php endif; ?>
            </ul>
            <button class="navbar-toggler" type="button" onclick="toggleMenu()">
                <span class="navbar-toggler-icon fw-bold"></span>
            </button>
        </nav>

        <main>
            <h1 class="page-title">Adopt a Pet: Find Your New Friend</h1>
            <div class="content">
                <div class="vision">
                    <h2>Vision</h2>
                    <p>"To create loving homes for every pet, ensuring they find happiness and companionship."</p>
                </div>
                <div class="mission">
                    <h2>Mission</h2>
                    <p>"To connect prospective pet owners with their ideal companions, promoting responsible pet adoption and lifelong bonds."</p>
                </div>
            </div>
        </main>
    </div>

    <footer>
        <div class="footer-container">
            <div class="footer-section">
                <h5>About Our Company</h5>
                <ul>
                    <li>Pet Adoption System is dedicated to finding loving homes for pets of all kinds. Our mission is to connect compassionate people with animals in need, ensuring each pet finds a forever home where they can thrive and bring joy to their new families.</li>
                </ul>
            </div>
            <div class="footer-section">
                <h5>Contacts</h5>
                <ul>
                    <li>Email: uwucst@std.ac.lk</li>
                    <li>Phone: +94771234567</li>
                    <li>Address: Passara Road, Badulla</li>
                </ul>
                <div class="footer-section social-links">
                    <a href="https://www.facebook.com"><i class="fa fa-facebook-f"></i></a>
                    <a href="https://www.twitter.com"><i class="fa fa-twitter"></i></a>
                    <a href="https://www.instagram.com"><i class="fa fa-instagram"></i></a>
                    <a href="https://www.linkedin.com"><i class="fa fa-linkedin-in"></i></a>
                </div>
            </div>
            <div class="footer-section">
                <h5>Links</h5>
                <ul>
                    <li><a href="about.php" style="color: white;">About us</a></li>
                    <li><a href="contact.php" style="color: white;">Contact Us</a></li>
                    <li><a href="petpage.php" style="color: white;">Find a Pet</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>Working Hours</h4>
                <ul>
                    <li>Monday - Friday: 9 AM - 6 PM</li>
                    <li>Saturday: 10 AM - 4 PM</li>
                    <li>Sunday: Closed</li>
                </ul>
            </div>
        </div>
        <div class="text-center mt-4">
            © 2024 Pet Adoption System
        </div>
    </footer>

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
</body>
</html>
