<?php
$host = 'localhost';
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "<h2>Complete System Reset</h2>";

// Drop database if exists
$conn->query("DROP DATABASE IF EXISTS bank_system");
echo "<p>✓ Old database dropped</p>";

// Create new database
$conn->query("CREATE DATABASE bank_system");
echo "<p>✓ New database created</p>";

// Select database
$conn->select_db('bank_system');

// Create users table
$conn->query("CREATE TABLE users (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(100) NOT NULL,
    cnic VARCHAR(15) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(15) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('customer', 'admin', 'manager') DEFAULT 'customer',
    status ENUM('active', 'inactive', 'frozen') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");
echo "<p>✓ Users table created</p>";

// Create accounts table
$conn->query("CREATE TABLE accounts (
    account_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    account_number VARCHAR(20) UNIQUE NOT NULL,
    account_type ENUM('savings', 'current', 'business') DEFAULT 'savings',
    balance DECIMAL(15,2) DEFAULT 10000.00,
    status ENUM('active', 'inactive', 'frozen') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
)");
echo "<p>✓ Accounts table created</p>";

// Create transactions table
$conn->query("CREATE TABLE transactions (
    transaction_id INT PRIMARY KEY AUTO_INCREMENT,
    sender_account VARCHAR(20),
    receiver_account VARCHAR(20),
    amount DECIMAL(15,2) NOT NULL,
    transaction_type VARCHAR(50) NOT NULL,
    status VARCHAR(20) DEFAULT 'completed',
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");
echo "<p>✓ Transactions table created</p>";

// Generate correct password hash for '123456'
$password_hash = password_hash('123456', PASSWORD_DEFAULT);
echo "<p>Password hash for '123456': <code>" . $password_hash . "</code></p>";

// Insert users with correct password
$conn->query("INSERT INTO users (full_name, cnic, email, phone, password, role, status) VALUES
    ('Ahmed Khan', '12345-6789012-1', 'ahmed@example.com', '03001234567', '$password_hash', 'customer', 'active'),
    ('Fatima Ali', '12345-6789012-2', 'fatima@example.com', '03007654321', '$password_hash', 'customer', 'active'),
    ('Omar Riaz', '12345-6789012-3', 'omar@example.com', '03009876543', '$password_hash', 'customer', 'active'),
    ('Admin User', '12345-6789012-9', 'admin@bank.com', '03001112222', '$password_hash', 'admin', 'active')");
echo "<p>✓ Users inserted (4 users)</p>";

// Insert accounts
$conn->query("INSERT INTO accounts (user_id, account_number, account_type, balance) VALUES
    (1, 'HBL100001', 'savings', 50000.00),
    (1, 'HBL100002', 'current', 25000.00),
    (2, 'HBL200001', 'savings', 75000.00),
    (2, 'HBL200002', 'current', 35000.00),
    (3, 'HBL300001', 'savings', 100000.00),
    (4, 'ADM400001', 'current', 500000.00)");
echo "<p>✓ Accounts inserted (6 accounts)</p>";

// Insert sample transactions
$conn->query("INSERT INTO transactions (sender_account, receiver_account, amount, transaction_type, description) VALUES
    ('HBL100001', 'HBL200001', 5000.00, 'transfer', 'Payment to Fatima'),
    ('HBL200001', 'HBL100001', 3000.00, 'transfer', 'Payment to Ahmed'),
    (NULL, 'HBL100001', 10000.00, 'deposit', 'Salary deposit'),
    ('HBL100001', NULL, 2000.00, 'withdrawal', 'ATM withdrawal')");
echo "<p>✓ Sample transactions inserted</p>";

// Verify passwords
echo "<hr>";
echo "<h3>Verification:</h3>";

$result = $conn->query("SELECT email, password FROM users");
while ($row = $result->fetch_assoc()) {
    $verify = password_verify('123456', $row['password']);
    $status = $verify ? '✅ Works' : '❌ Fails';
    $color = $verify ? 'green' : 'red';
    echo "<p>" . $row['email'] . ": <span style='color: $color; font-weight: bold;'>$status</span></p>";
}

echo "<hr>";
echo "<h3 style='color: green'>Setup Complete!</h3>";
echo "<p><strong>Login Credentials (ALL users use the same password):</strong></p>";
echo "<ul>";
echo "<li><strong>Email:</strong> ahmed@example.com</li>";
echo "<li><strong>Email:</strong> fatima@example.com</li>";
echo "<li><strong>Email:</strong> omar@example.com</li>";
echo "<li><strong>Email:</strong> admin@bank.com</li>";
echo "<li><strong>Password for ALL:</strong> 123456</li>";
echo "</ul>";
echo "<p><a href='login.php' style='background: #1a472a; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; margin-top: 10px;'>Go to Login Page →</a></p>";

$conn->close();
?>