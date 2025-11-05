<?php
session_start();

// Database connection
$servername = "localhost";
$username = "root";  
$password = "";      
$dbname = "sportswear_store"; 

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle Registration
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['register-btn'])) {
    $name = $_POST['register-name'];
    $email = $_POST['register-email'];
    $password = password_hash($_POST['register-password'], PASSWORD_DEFAULT);

    // Prepared Statement to prevent SQL injection
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $register_error = "Email already registered!";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $password);
        if ($stmt->execute()) {
            $register_success = "Registration successful!";
        } else {
            $register_error = "Error: " . $stmt->error;
        }
    }
    $stmt->close();
}

// Handle Login
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login-btn'])) {
    $email = $_POST['login-email'];
    $password = $_POST['login-password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['user'] = $row['full_name'];
            $_SESSION['email'] = $row['email'];
            $_SESSION['loggedin'] = true; // ✅ Ensure session is set

            echo "<script>alert('Login successful'); window.location.href = 'index.php';</script>";
        } else {
            $login_error = "Invalid password!";
        }
    } else {
        $login_error = "No user found with this email!";
    }
    $stmt->close();
}

// Handle Logout
if (isset($_POST['logout-btn'])) {
    session_destroy();
    echo "<script>window.location.href = 'index.php';</script>";
}

$conn->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login & Register - Online Sportswear Store</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .auth-container {
            background-color: white;
            width: 400px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .tabs {
            display: flex;
            background-color: #007bff;
            color: white;
        }

        .tab-button {
            flex: 1;
            padding: 15px;
            text-align: center;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .tab-button:hover {
            background-color: #0056b3;
        }

        .active-tab {
            background-color: #0056b3;
        }

        .tab-content {
            padding: 20px;
        }

        .tab-content h2 {
            text-align: center;
            color: #333;
        }

        .form-row {
            margin-bottom: 20px;
        }

        .form-row label {
            display: block;
            font-size: 14px;
            margin-bottom: 5px;
            color: #555;
        }

        .form-row input {
            width: 100%;
            padding: 10px;
            font-size: 14px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .btn {
            width: 100%;
            padding: 12px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .btn:hover {
            background-color: #0056b3;
        }

        .toggle-link {
            text-align: center;
            margin-top: 10px;
        }

        .toggle-link a {
            color: #007bff;
            text-decoration: none;
        }

        .toggle-link a:hover {
            text-decoration: underline;
        }

    </style>
</head>
<body>
    <div class="auth-container">
        <!-- Tabs for Login/Register -->
        <div class="tabs">
            <div class="tab-button active-tab" id="login-tab">Login</div>
            <div class="tab-button" id="register-tab">Register</div>
        </div>

        <!-- Login Form -->
        <div class="tab-content" id="login-form">
            <h2>Login</h2>
            <form action="" method="POST">
                <div class="form-row">
                    <label for="login-email">Email Address</label>
                    <input type="email" id="login-email" name="login-email" placeholder="Enter your email" required>
                </div>
                <div class="form-row">
                    <label for="login-password">Password</label>
                    <input type="password" id="login-password" name="login-password" placeholder="Enter your password" required>
                </div>
                <button class="btn" type="submit" name="login-btn">Login</button>
            </form>

            <!-- Display login error or success -->
            <?php if (isset($login_error)) { echo "<p class='error'>$login_error</p>"; } ?>
            <?php if (isset($login_success)) { echo "<p class='success'>$login_success</p>"; } ?>

            <div class="toggle-link">
                <p>Don't have an account? <a href="#" id="switch-to-register">Register here</a></p>
            </div>
        </div>

        <!-- Register Form -->
        <div class="tab-content hidden" id="register-form">
            <h2>Register</h2>
            <form action="" method="POST">
                <div class="form-row">
                    <label for="register-name">Full Name</label>
                    <input type="text" id="register-name" name="register-name" placeholder="Enter your full name" required>
                </div>
                <div class="form-row">
                    <label for="register-email">Email Address</label>
                    <input type="email" id="register-email" name="register-email" placeholder="Enter your email" required>
                </div>
                <div class="form-row">
                    <label for="register-password">Password</label>
                    <input type="password" id="register-password" name="register-password" placeholder="Create a password" required>
                </div>
                <div class="form-row">
                    <label for="confirm-password">Confirm Password</label>
                    <input type="password" id="confirm-password" name="confirm-password" placeholder="Confirm your password" required>
                </div>
                <button class="btn" type="submit" name="register-btn">Register</button>
            </form>

            <!-- Display register error or success -->
            <?php if (isset($register_error)) { echo "<p class='error'>$register_error</p>"; } ?>
            <?php if (isset($register_success)) { echo "<p class='success'>$register_success</p>"; } ?>

            <div class="toggle-link">
                <p>Already have an account? <a href="#" id="switch-to-login">Login here</a></p>
            </div>
        </div>
    </div>

    <script>
         // Tab Switch Functionality
         const loginTab = document.getElementById('login-tab');
        const registerTab = document.getElementById('register-tab');
        const loginForm = document.getElementById('login-form');
        const registerForm = document.getElementById('register-form');

        loginTab.addEventListener('click', () => {
            loginTab.classList.add('active-tab');
            registerTab.classList.remove('active-tab');
            loginForm.classList.remove('hidden');
            registerForm.classList.add('hidden');
        });

        registerTab.addEventListener('click', () => {
            registerTab.classList.add('active-tab');
            loginTab.classList.remove('active-tab');
            registerForm.classList.remove('hidden');
            loginForm.classList.add('hidden');
        });

        // Switch to Register from Login and Vice Versa
        const switchToRegister = document.getElementById('switch-to-register');
        const switchToLogin = document.getElementById('switch-to-login');

        switchToRegister.addEventListener('click', () => {
            registerTab.click();
        });

        switchToLogin.addEventListener('click', () => {
            loginTab.click();
        });

        // Simple Form Validation and Submission (for demo purposes)
        document.getElementById('login-btn').addEventListener('click', function() {
            const email = document.getElementById('login-email').value;
            const password = document.getElementById('login-password').value;
            if (email && password) {
                alert('Login Successful');
            } else {
                alert('Please fill in all fields');
            }
        });

        document.getElementById('register-btn').addEventListener('click', function() {
            const name = document.getElementById('register-name').value;
            const email = document.getElementById('register-email').value;
            const password = document.getElementById('register-password').value;
            const confirmPassword = document.getElementById('confirm-password').value;

            if (name && email && password && confirmPassword) {
                if (password === confirmPassword) {
                    alert('Registration Successful');
                } else {
                    alert('Passwords do not match');
                }
            } else {
                alert('Please fill in all fields');
            }
        });

    </script>
</body>
</html>
