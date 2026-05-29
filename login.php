<?php
session_start();

$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'bank_system';

// Create connection
$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}

$error = '';

// Handle login
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    // Prepare statement to prevent SQL injection
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        // Verify password
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['user_id'];
            $_SESSION['user_name'] = $row['full_name'];
            $_SESSION['user_email'] = $row['email'];
            $_SESSION['user_role'] = $row['role'];
            
            // Redirect to dashboard
            header('Location: dashboard.php');
            exit();
        } else {
            $error = "Invalid password! Please use '123456'";
        }
    } else {
        $error = "User not found! Please run setup_db.php first.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - HBL Bank</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1a472a, #2d6a4f);
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Segoe UI', sans-serif;
        }
        .login-box {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            max-width: 450px;
            margin: auto;
        }
        .btn-login {
            background: #1a472a;
            color: white;
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 10px;
            font-weight: bold;
        }
        .btn-login:hover {
            background: #2d6a4f;
        }
        h2 {
            color: #1a472a;
            text-align: center;
            margin-bottom: 30px;
        }
        .user-btn {
            cursor: pointer;
            transition: all 0.3s;
            border: 2px solid #dee2e6;
            margin-bottom: 10px;
        }
        .user-btn:hover {
            border-color: #1a472a;
            background: #f8f9fa;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>HBL Digital Bank</h2>
        
        <?php if($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <div class="mb-4">
            <label class="form-label fw-bold">Quick Login (Click any user):</label>
            <div class="row g-2">
                <div class="col-6">
                    <div class="user-btn p-2 text-center border rounded" onclick="setLogin('ahmed@example.com')">
                        <strong>Ahmed Khan</strong>
                    </div>
                </div>
                <div class="col-6">
                    <div class="user-btn p-2 text-center border rounded" onclick="setLogin('fatima@example.com')">
                        <strong>Fatima Ali</strong>
                    </div>
                </div>
                <div class="col-6">
                    <div class="user-btn p-2 text-center border rounded" onclick="setLogin('omar@example.com')">
                        <strong>Omar Riaz</strong>
                    </div>
                </div>
                <div class="col-6">
                    <div class="user-btn p-2 text-center border rounded" onclick="setLogin('admin@bank.com')">
                        <strong>Admin User</strong>
                    </div>
                </div>
            </div>
        </div>
        
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" id="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" id="password" class="form-control" value="123456" required>
                <small class="text-muted">All demo users use password: <strong class="text-success">123456</strong></small>
            </div>
            <button type="submit" class="btn-login">Login</button>
        </form>
        
        <div class="mt-3 text-center">
            <small class="text-muted">Don't have an account? Contact your branch manager.</small>
        </div>
    </div>
    
    <script>
        function setLogin(email) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = '123456';
        }
    </script>
</body>
</html>