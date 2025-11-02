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
    <title>Pet Pals - About Us</title>
    <link rel="stylesheet" href="Css/about.css">
    <link rel="stylesheet" href="Css/home.css">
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
                <?php if (!isset($_SESSION['user_id'])) { ?>
                    <a class="link text-success fw-bold" href="login.php">
                        <img src="pictures/login.jpg" alt="Logo" class="auth-logo">Log in / Register
                    </a>
                <?php } else { ?>
                    <a class="link fw-bold" href="logout.php">
                        <img src="pictures/login.jpg" alt="Logo" class="auth-logo">Log Out
                    </a>
                <?php } ?>
            </li>
        </ul>
        <button class="navbar-toggler" type="button" onclick="toggleMenu()">
            <span class="navbar-toggler-icon fw-bold"></span>
        </button>
    </nav>

    <main>
        <section class="about-section">
            <div class="column">
                <h2>Why we need this...</h2>
                <p>Our mission is to ensure every pet finds a loving home. By providing a platform for pet adoption, we aim to reduce the number of animals in shelters and promote responsible pet ownership.</p>
            </div>
            <div class="column">
                <h2>What we do...</h2>
                <p>We connect potential pet owners with animals in need of a home. Our website offers a comprehensive database of pets available for adoption, along with resources for pet care and training.</p>
            </div>
            <div class="column">
                <h2>Our Values...</h2>
                <p>We believe in compassion, responsibility, and community. Our values guide our efforts to create a safe and supportive environment for both pets and their future families.</p>
            </div>
        </section>
    </main>
    <footer class="footer">
        <div class="feedback">
            <img src="aboutimages/AdobeStock_383258331_Preview.jpeg" alt="User Image">
            <p>"Adopting a pet from Pet Pals was the best decision we ever made. Our new family member brings so much joy to our lives!"<br>--Kristina--</p>
        </div>
        <div class="feedback">
            <img src="aboutimages/AdobeStock_115852367_Preview.jpeg" alt="User Image">
            <p>"Pet Pals made the adoption process so easy and stress-free. Highly recommend their services!"<br>--James smith--</p>
        </div>
        <div class="feedback">
            <img src="aboutimages/AdobeStock_329437299_Preview.jpeg" alt="User Image">
            <p>"Thanks to Pet Pals, we found the perfect pet for our home. The support and resources they provide are amazing."<br>--Diyana--</p>
        </div>
        <div class="feedback">
            <img src="aboutimages/AdobeStock_151993994_Preview.jpeg" alt="User Image">
            <p>"I appreciate how Pet Pals promotes responsible pet ownership. It's clear they truly care about the animals."<br>--Heli--</p>
        </div>
        <div class="feedback">
            <img src="aboutimages/AdobeStock_243123463_Preview.jpeg" alt="User Image">
            <p>"Pet Pals is a fantastic platform for finding your furry friend. Their dedication to animal welfare is inspiring."<br>--Michel--</p>
        </div>
        <div class="feedback">
            <img src="aboutimages/AdobeStock_302884605_Preview.jpeg" alt="User Image">
            <p>"Our adoption experience with Pet Pals was excellent. The team was very helpful and supportive throughout the process."<br>--Andrew--</p>
        </div>
    </footer>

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
