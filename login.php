<?php 
session_start();
include("db_config.php");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Redirect if already logged in
if (isset($_SESSION["user_id"])) {
    echo "<p>You are already logged in. Please <a href='profile.php'>log out</a> from your profile.</p>";
    exit();
}

$success_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["register"])) {
        $name = trim($_POST["name"]);
        $mobile = trim($_POST["mobile"]);
        $email = trim($_POST["email"]);
        $password = trim($_POST["password"]);
        $age = intval($_POST["age"]);
        $gender = trim($_POST["gender"]);

        // Validate input
        if (!preg_match("/^[a-zA-Z ]*$/", $name)) {
            echo "<script>alert('Name should only contain characters.');</script>";
        } elseif (!preg_match("/^[0-9]{10}$/", $mobile)) {
            echo "<script>alert('Mobile number must be 10 digits.');</script>";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo "<script>alert('Invalid email format.');</script>";
        } elseif (!preg_match("/^(?=.*[A-Z])(?=.*\W).{6,}$/", $password)) {
            echo "<script>alert('Password must be at least 6 characters long, contain at least one uppercase letter and one special character.');</script>";
        } elseif ($age < 18 || $age > 100) {
            echo "<script>alert('Age must be between 18 and 100.');</script>";
        } elseif (!in_array($gender, ['male', 'female', 'other'])) {
            echo "<script>alert('Please select a valid gender.');</script>";
        } else {
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);
            
            // Check if email or mobile already exists
            $stmt = $conn->prepare("SELECT email, mobile FROM users WHERE email = ? OR mobile = ?");
            $stmt->bind_param("ss", $email, $mobile);
            $stmt->execute();
            $stmt->store_result();
            
            if ($stmt->num_rows > 0) {
                echo "<script>alert('Email or mobile number already exists. Try logging in.');</script>";
            } else {
                // Insert new user with age and gender
                $stmt = $conn->prepare("INSERT INTO users (name, mobile, email, password, age, gender) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("ssssis", $name, $mobile, $email, $hashed_password, $age, $gender);
                
                if ($stmt->execute()) {
                    $success_message = "Registration successful! You can now login.";
                } else {
                    echo "<script>alert('Error in registration. Try again.');</script>";
                }
            }
            $stmt->close();
        }
    }

    if (isset($_POST["login"])) {
        $email = trim($_POST["email"]);
        $password = $_POST["password"];

        $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        $stmt->bind_result($id, $name, $hashed_password);
        $stmt->fetch();

        if ($stmt->num_rows > 0) {
            if (password_verify($password, $hashed_password)) {
                session_regenerate_id(true);
                $_SESSION["user_id"] = $id;
                $_SESSION["user_name"] = $name;
                $success_message = "Login successful!";
                header("refresh:2;url=index.php");
                exit();
            } else {
                echo "<script>alert('Incorrect password.');</script>";
            }
        } else {
            echo "<script>alert('User not found. Please register.');</script>";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Authentication - GemAura</title>
    <link rel="stylesheet" href="login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600&family=Lora:wght@400;500&display=swap" rel="stylesheet">
</head>
<body>
<?php include 'includes/header.php'; ?>

<div class="auth-container">
    <div class="auth-box">
        <div class="form-container" id="loginForm">
            <h2><i class="fas fa-user-circle"></i> User Login</h2>
            <form action="login.php" method="POST">
                <div class="input-group">
                    <i class="fa-solid fa-envelope"></i>
                    <input type="email" name="email" placeholder="Enter your email" required>
                </div>
                <div class="input-group">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" name="password" placeholder="Enter your password" required>
                    <i class="fa-solid fa-eye toggle-password" onclick="togglePasswordVisibility(this)"></i>
                </div>
                <button type="submit" name="login" class="gradient-btn">
                    <i class="fas fa-sign-in-alt"></i> Login
                </button>
            </form>
            <p>New User? <a href="#" onclick="toggleForms('registerForm')" class="toggle-link">Register Here</a></p>
            
            <div class="admin-login-section">
                <div class="divider">
                    <span>or</span>
                </div>
                <button onclick="window.location.href='admin/admin_login.php'" class="admin-btn">
                    <i class="fas fa-user-shield"></i> Login as Administrator
                </button>
                <p class="admin-note">
                    <i class="fas fa-info-circle"></i> 
                    For administrative access only. If you're a customer, please use the login form above.
                </p>
            </div>
        </div>

        <div class="form-container" id="registerForm" style="display:none;">
            <h2><i class="fas fa-user-plus"></i> Register</h2>
            <form action="login.php" method="POST">
                <div class="input-group">
                    <i class="fa-solid fa-user"></i>
                    <input type="text" name="name" placeholder="Full Name" required>
                </div>
                <div class="input-row">
                    <div class="input-group">
                        <i class="fa-solid fa-venus-mars"></i>
                        <select name="gender" required>
                            <option value="">Select Gender</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="input-group">
                        <i class="fa-solid fa-calendar"></i>
                        <input type="number" name="age" placeholder="Age" min="18" max="100" required>
                    </div>
                </div>
                <div class="input-group">
                    <i class="fa-solid fa-phone"></i>
                    <input type="text" name="mobile" placeholder="Mobile Number" required>
                </div>
                <div class="input-group">
                    <i class="fa-solid fa-envelope"></i>
                    <input type="email" name="email" placeholder="Email Address" required>
                </div>
                <div class="input-group">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" name="password" placeholder="Create Password" required>
                    <i class="fa-solid fa-eye toggle-password" onclick="togglePasswordVisibility(this)"></i>
                </div>
                <button type="submit" name="register" class="gradient-btn">
                    <i class="fas fa-user-plus"></i> Create Account
                </button>
            </form>
            <p>Already have an account? <a href="#" onclick="toggleForms('loginForm')" class="toggle-link">Login Here</a></p>
        </div>
    </div>
</div>

<script>
function toggleForms(formToShow) {
    const loginForm = document.getElementById('loginForm');
    const registerForm = document.getElementById('registerForm');
    
    if (formToShow === 'registerForm') {
        loginForm.style.display = 'none';
        registerForm.style.display = 'block';
    } else {
        loginForm.style.display = 'block';
        registerForm.style.display = 'none';
    }
}

function togglePasswordVisibility(icon) {
    const passwordInput = icon.previousElementSibling;
    if (passwordInput.type === "password") {
        passwordInput.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
    } else {
        passwordInput.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
    }
}

function showForm(formId) {
    const userLogin = document.getElementById('userLogin');
    const adminLogin = document.getElementById('adminLogin');
    const registerForm = document.getElementById('registerForm');
    const options = document.querySelectorAll('.option-btn');

    options.forEach(btn => btn.classList.remove('active'));

    if (formId === 'userLogin') {
        userLogin.style.display = 'block';
        adminLogin.style.display = 'none';
        registerForm.style.display = 'none';
        options[0].classList.add('active');
    } else if (formId === 'adminLogin') {
        userLogin.style.display = 'none';
        adminLogin.style.display = 'block';
        registerForm.style.display = 'none';
        options[1].classList.add('active');
    } else if (formId === 'registerForm') {
        userLogin.style.display = 'none';
        adminLogin.style.display = 'none';
        registerForm.style.display = 'block';
    }
}
</script>

<?php include 'includes/footer.php'; ?>
</body>
</html>
