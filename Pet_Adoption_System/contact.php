<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Contact Us</title>

        <link rel="stylesheet" href="Css/contact.css"> <!-- Make sure to link your CSS file -->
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
                    <a class="link " href="petpage.php">Find a Pet</a>
                </li>
                <li class="nav-item">
                    <a class="link text-success fw-bold" href="login.php">
                        <img src="pictures/login.jpg" alt="Logo" class="auth-logo">Log in / Register
                    </a>
                </li>
            </ul>
            <button class="navbar-toggler" type="button" onclick="toggleMenu()">
                <span class="navbar-toggler-icon fw-bold"></span>
            </button>
        </nav>


        <div class="contact">
            <div class="contact-col">
                <h3>
                    Send us a message <img src="pictures/msg.png" alt="" />
                </h3>
                <p>
                    In our Contact section, you can easily reach out to us with any inquiries, feedback, or support needs. Whether you have questions about using our Pet Adoption System, need assistance with your account, or want to provide feedback to help us improve, we're here to help. Fill out the contact form with your details and message, and our dedicated support team will respond promptly. Your satisfaction is our priority, and we strive to provide excellent customer service. Thank you for choosing our Pet Adoption System! We look forward to assisting you.
                </p>
                <ul>
                    <li>
                        <i class="fa fa-envelope" aria-hidden="true" style="margin-right: 20px; margin-top: 5px;"></i>
                        cst21020@gmail.com
                    </li>
                    <li>
                        <i class="fa fa-phone-square" aria-hidden="true" style="margin-right: 20px; margin-top: 5px;"></i>
                        +77 8337 669
                    </li>
                    <li>
                        <i class="fa fa-map-marker" aria-hidden="true" style="margin-right: 20px; margin-top: 5px;"></i>
                        University Road <br />
                        Badulla <br />
                        Sri Lanka
                    </li>
                </ul>
            </div>
            <div class="contact-col">
                <form action="process_contact.php" method="post">
                    <label>Your Name</label>
                    <input type="text" name="name" placeholder="Enter Your Name " required>
                    <label>Email Address</label>
                    <input type="email" name="email" placeholder="Enter Email Address" required>
                    <label>Write Your Message Here</label>
                    <textarea name="message" rows="6" placeholder="Enter Your Message" required></textarea>
                    <button type="submit" class="btn dark-btn">
                        Submit Now <img src="path/to/arrow.png" alt="" />
                    </button>
                </form>
                <span>
                    <?php
                    if (isset($_GET['result'])) {
                        echo htmlspecialchars($_GET['result']);
                    }
                    ?>
                </span>
            </div>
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
            let state = false;
            function toggleMenu() {

                const navMenu = document.getElementById('nav-menu');
                navMenu.classList.toggle('show');

            }

            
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
