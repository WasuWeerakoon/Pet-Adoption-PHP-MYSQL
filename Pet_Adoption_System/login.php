<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            background: #f0f0f0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: white;
        }
        .login-container {
            display: flex;
            align-items: center;
            height: 400px;
            max-width: 1000px;
            width: max-content;
            box-shadow: 7px 11px 15px 3px rgb(0 0 0 / 20%);
            border-radius: 8px ;
        }
        .login-image {
            width: 400px;
            flex: 1;
            border-radius: 8px 0 0 8px;
            overflow: hidden;
        }
        .login-card {
            background: #f0f3f8;
            padding: 40px;
            width: 450px;
            color: black;
            height: 400px;
            max-width: 450px;
            flex: 1;
            position: relative;
            border-radius: 0 8px 8px 0;
        }
        .login-card h2 {
            margin-bottom: 20px;
        }
        .input-group {
            position: relative;
        }
        .form-control {
            background: #fdfdfd;
            border: 1px solid #eef1f5;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            color: black;
            padding-left: 60px;
        }
        .form-control:focus {
            background: #fdfdfd;
            border: 1px solid #58a6ff;
            box-shadow: none;
        }
        .form-control::placeholder {
            color: #999;
            font-size: 14px;
        }
        .input-group-text {
            background: transparent;
            border: none;
            color: #30363d;
            position: absolute;
            top: 55%;
            transform: translateY(-50%);
            z-index: 1; /* Ensure it's above the input field */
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
        @media(max-width: 700px) {
            .login-container {
                display: flex;
                align-items: center;
                height: max-content;
                max-width: 1000px;
                width: max-content;
                flex-direction: column;
            }
            .login-image {
                width: 400px;
                flex: 1;
            }
            
            .login-card {
                background: #f0f3f8;
                padding: 40px;
                width: 100%;
                color: black;
                height: 400px;
                max-width: 400px;
                flex: 1;
            }
        }
    </style>
</head>
<body>
    <?php
    $showToast = false;
    $error_message = "";
   
    if (isset($_POST["login"])) {
        $email = $_POST["email"];
        $password = $_POST["password"];

        require_once "DbConnector.php";
        $db = new DbConnector();
        $conn = $db->getConnection();

        $sql = "SELECT * FROM users WHERE email = :email";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            if (password_verify($password, $user["password"])) {
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['profile_image'] = $user['profile_image'];

                if (isset($_POST["rememberMe"])) {
                    setcookie("user_id", $user['user_id'], time() + 3600, '/');
                }
              
                
                $showToast = true;
            } else {
                $error_message = "Password does not match.";
            }
        } else {
            $error_message = "Email does not match.";
        }
    }
    ?>
     <div class="toast-container">
        <div class="toast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header">
                <strong class="me-auto">Login</strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body">
                You are Login successfully.
            </div>
            <div class="toast-progress"></div>
        </div>
    </div>
    <div class="login-container">
        <div class="login-image">
            <img src="background_image/loginpage.jpg" style="height: 400px; width: 450px;">
        </div>
        <div class="login-card">
            <h2 class="text-center">Login</h2>
            <?php if (!empty($error_message)): ?>
                <div class="alert alert-danger"><?php echo $error_message; ?></div>
            <?php endif; ?>
           

            <form action="login.php" method="post">
                <div class="mb-3 input-group">
                    <span class="input-group-text"><i class="fa fa-envelope" aria-hidden="true"></i></span>
                    <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" required>
                </div>
                <div class="mb-3 input-group">
                    <span class="input-group-text"><i class="fa fa-lock" aria-hidden="true"></i></span>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
                </div>
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" name="rememberMe" id="rememberMe">
                    <label class="form-check-label" for="rememberMe">Remember me</label>
                </div>
                <button type="submit" name="login" class="btn btn-primary w-100">Login Now</button>
            </form>
            <div class="text-center mt-3">
                <p>Not registered yet? <a href="registration.php" class="text-primary">Signup Now</a></p>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var showToast = <?php echo json_encode($showToast); ?>;
            if (showToast) {
                var toastEl = document.querySelector('.toast');
                var toast = new bootstrap.Toast(toastEl, { delay: 3000 });
                toast.show();
                setTimeout(function() {
                    <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == 1): ?>
                        window.location.href = 'Admin_page.php';
                    <?php else: ?>
                        window.location.href = 'petlist.php';
                    <?php endif; ?>
                }, 3000); 
            }
        });
    </script>
</body>
</html>
