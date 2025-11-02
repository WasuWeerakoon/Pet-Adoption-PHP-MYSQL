<?php

include './DbConnector.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$userId = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Find A Pet</title>
        <link rel="stylesheet" type="text/css" href="Css/petpage.css">
        <link rel="stylesheet" href="Css/home.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
          <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
        <style>
            div#ownerDetails {
                border: 2px solid #e2e0e0;
                width: max-content;
                text-align: center;
                align-self: center;
                background-color: #e2e0e0;
                margin-top: 30px;
                border-radius: 20px;
                margin-bottom: 30px;
                box-shadow: 0px 10px 20px -10px rgb(0, 0, 0, 0.75);
            }
        </style>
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
                    <a class="link " href="petpage.php">Find a Pet</a>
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
        <!-----------Content--------->
        <div class="Container">
            <div class="inputs">
                <h2>Find Your Pet</h2>
                <label  for="type">Choose a Pet Type:</label><br>
                <input type="text" id="type" name="type"><br><br>
                <label for="gender">Choose Gender:</label><br>
                <input type="text" id="gender" name="gender"><br><br>
                <label for="location">Location:</label><br>
                <input type="text" id="location" name="location"><br><br>
                <button id="apply-filters">Apply Filters</button>
            </div> 

            <div id="pet-cards-container"></div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="ownerModal" tabindex="-1" aria-labelledby="ownerModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title text-center " id="ownerModalLabel">Owner's Details</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    
                    <div class="modal-body" id="ownerDetails">
      
                    </div>

                </div>
            </div>
        </div>

        <footer>
            <div class="container footer-container">

                <div class="footer-section">

<!--                    <i class="fa fa-paw footer-logo"></i>-->

                    <h5>About Our Company</h5>
                    <ul>
                        <li> Pet Adoption System is dedicated to finding loving homes for pets of all kinds. Our mission is to connect compassionate people with animals in need, ensuring each pet finds a forever home where they can thrive and bring joy to their new families.</li>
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


        <script src="petpage.js"></script>
        <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    </body>
</html>
