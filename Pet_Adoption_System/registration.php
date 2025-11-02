<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Registration Form</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
        <style>
            body {
                background: #f0f0f0;
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
                margin: 0;
            }
            .registration-container {
                display: flex;
                align-items: center;
                max-width: 1000px;
                width: max-content;
                border-radius: 8px;
                box-shadow: 7px 11px 15px 3px rgb(0 0 0 / 20%);
                overflow: hidden;
                background: #ffffff;
            }
            .registration-image {
                width: 400px;
                flex: 1;
                border-radius: 8px 0 0 8px;
                overflow: hidden;
            }
            .registration-card {
                padding: 20px;
                width: 500px;
                max-width: 500px;
                flex: 1;
                background: #f0f3f8;
                border-radius: 8px;
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            }
            .registration-card h2 {
                margin-bottom: 20px;
                text-align: center;
            }
            .form-control {
                background: #fdfdfd;
                border: 1px solid #eef1f5;
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
                color: black;
            }
            .form-control:focus {
                border: 1px solid #58a6ff;
                box-shadow: none;
            }
            .form-control::placeholder {
                color: #999;
            }
            .btn-primary {
                background: #58a6ff;
                border: none;
            }
            .btn-primary:hover {
                background: #1f6feb;
            }
            .form-check-label {
                color: black;
            }
            .text-primary {
                color: #58a6ff !important;
            }
            @media(max-width: 910px) {
                body {
                    height: -webkit-fill-available;
                }
                .registration-container {
                    display: flex;
                    align-items: center;
                    height: max-content;
                    max-width: 1000px;
                    width: max-content;
                    flex-direction: column;
                }
                .registration-image {
                    width: 400px;
                    flex: 1;
                }
                .registration-card {
                    background: #f0f3f8;
                    padding: 40px;
                    width: 100%;
                    color: black;
                    height: 400px;
                    max-width: 400px;
                    flex: 1;
                }
            }
            .toast-container {
                position: fixed;
                top: 20px;
                right: 20px;
                z-index: 1055;
            }
            .toast-body {
                color: black;
                font-size: larger;
            }
            .toast-progress {
                width: 100%;
                height: 5px;
                background: #08ac45;
                animation: progress 3s ease-in-out forwards;
            }
            @keyframes progress {
                from {
                    width: 100%;
                }
                to {
                    width: 0;
                }
            }
        </style>
    </head>
    <body>
        <?php
        $showToast = false;
        $showErrorToast = false;
        $error_message = "";
        if (isset($_POST["submit"])) {
            $fullName = $_POST["fullname"];
            $email = $_POST["email"];
            $password = $_POST["password"];
            $passwordRepeat = $_POST["repeat_password"];
            $profile_image = $_FILES['profile_image']['name'];

            // Handle profile image upload
            if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] == UPLOAD_ERR_OK) {
                $target_dir = "uploads/";
                $target_file = $target_dir . basename($_FILES["profile_image"]["name"]);
                if (move_uploaded_file($_FILES["profile_image"]["tmp_name"], $target_file)) {
                    $profile_image = $target_file;
                }
            }
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

            $errors = array();

            if (empty($fullName) || empty($email) || empty($password) || empty($passwordRepeat)) {
                array_push($errors, "All fields are required");
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                array_push($errors, "Email is not valid");
            }
            if (strlen($password) < 8) {
                array_push($errors, "Password must be at least 8 characters long");
            }
            if ($password !== $passwordRepeat) {
                array_push($errors, "Passwords do not match");
            }

            require_once "DbConnector.php";
            $db = new DbConnector();
            $conn = $db->getConnection();

            $sql = "SELECT * FROM users WHERE email = :email";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            $rowCount = $stmt->rowCount();
            if ($rowCount > 0) {
                array_push($errors, "Email already exists!");
            }

            if (count($errors) > 0) {
                $error_message = implode(', ', $errors);
                $showErrorToast = true;
            } else {
                $stmt = $conn->prepare("INSERT INTO users (name, email, password, profile_image) VALUES (:fullName, :email, :password, :profile_image)");

                // Bind parameters
                $stmt->bindParam(':fullName', $fullName, PDO::PARAM_STR);
                $stmt->bindParam(':email', $email, PDO::PARAM_STR);
                $stmt->bindParam(':password', $hashedPassword, PDO::PARAM_STR);
                $stmt->bindParam(':profile_image', $profile_image, PDO::PARAM_STR);

                if ($stmt->execute()) {
                    $showToast = true;
                } else {
                    $error_message = "Something went wrong";
                    $showErrorToast = true;
                }
            }
        }
        ?>
        <div class="toast-container">
            <div class="toast <?php echo $showToast ? 'show' : ''; ?>" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="toast-header">
                    <strong class="me-auto">Registration</strong>
                    <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
                <div class="toast-body">
                    You are registered successfully.
                </div>
                <div class="toast-progress"></div>
            </div>
            <div class="toast <?php echo $showErrorToast ? 'show' : ''; ?>" id="errorToast" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="toast-header">
                    <strong class="me-auto">Error</strong>
                    <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
                <div class="toast-body">
                    <?php echo htmlspecialchars($error_message); ?>
                </div>
                <div class="toast-progress" style="background: #dc3545;"></div>
            </div>
        </div>
        <div class="registration-container">
            <div class="registration-image">
                <img src="background_image/register.jpeg" style="height: 490px; width: 490px;">
            </div>
            <div class="registration-card">
                <h2>Register</h2>
                <form action="registration.php" method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <input type="text" class="form-control" name="fullname" placeholder="Full Name" required>
                    </div>
                    <div class="mb-3">
                        <input type="email" class="form-control" name="email" placeholder="Email" required>
                    </div>
                    <div class="mb-3">
                        <input type="password" class="form-control" name="password" placeholder="Password" required>
                    </div>
                    <div class="mb-3">
                        <input type="password" class="form-control" name="repeat_password" placeholder="Repeat Password" required>
                    </div>
                    <div class="mb-3">
                        <label for="profile_image" class="form-label">Profile Image</label>
                        <input type="file" class="form-control" id="profile_image" name="profile_image">
                    </div>
                    <div class="mb-3">
                        <input type="submit" class="btn btn-primary w-100" value="Register" name="submit">
                    </div>
                </form>
                <div class="text-center mt-3">
                    <p>Already Registered? <a href="login.php" class="text-primary">Login Here</a></p>
                </div>
            </div>
        </div>
        <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.bundle.min.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var showToast = <?php echo json_encode($showToast); ?>;
                var showErrorToast = <?php echo json_encode($showErrorToast); ?>;

                if (showToast) {
                    var toastEl = document.querySelector('.toast:not(#errorToast)');
                    var toast = new bootstrap.Toast(toastEl, { delay: 3000 });
                    toast.show();
                    setTimeout(function () {
                        window.location.href = 'login.php';
                    }, 3000);
                }

                if (showErrorToast) {
                    var errorToastEl = document.getElementById('errorToast');
                    var errorToast = new bootstrap.Toast(errorToastEl, { delay: 5000 });
                    errorToast.show();
                }
            });
        </script>
    </body>
</html>
