<?php
$host = 'localhost';
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "<h1>Bank System Database Setup</h1>";

// Create database
if ($conn->query("CREATE DATABASE IF NOT EXISTS bank_system")) {
    echo "<p style='color:green'>✓ Database 'bank_system' created</p>";
} else {
    echo "<p style='color:red'>Error creating database: " . $conn->error . "</p>";
}

// Select database
$conn->select_db('bank_system');

// Drop existing tables to start fresh
$conn->query("SET FOREIGN_KEY_CHECKS = 0");
$conn->query("DROP TABLE IF EXISTS transactions");
$conn->query("DROP TABLE IF EXISTS accounts");
$conn->query("DROP TABLE IF EXISTS users");
$conn->query("SET FOREIGN_KEY_CHECKS = 1");
echo "<p>✓ Old tables dropped</p>";

// Create users table
$sql = "CREATE TABLE users (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(100) NOT NULL,
    cnic VARCHAR(15) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(15) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('customer', 'admin', 'manager') DEFAULT 'customer',
    status ENUM('active', 'inactive', 'frozen') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql)) {
    echo "<p style='color:green'>✓ Users table created</p>";
} else {
    echo "<p style='color:red'>Error: " . $conn->error . "</p>";
}

// Create accounts table
$sql = "CREATE TABLE accounts (
    account_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    account_number VARCHAR(20) UNIQUE NOT NULL,
    account_type ENUM('savings', 'current', 'business') DEFAULT 'savings',
    balance DECIMAL(15,2) DEFAULT 10000.00,
    status ENUM('active', 'inactive', 'frozen') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
)";

if ($conn->query($sql)) {
    echo "<p style='color:green'>✓ Accounts table created</p>";
} else {
    echo "<p style='color:red'>Error: " . $conn->error . "</p>";
}

// Create transactions table
$sql = "CREATE TABLE transactions (
    transaction_id INT PRIMARY KEY AUTO_INCREMENT,
    sender_account VARCHAR(20),
    receiver_account VARCHAR(20),
    amount DECIMAL(15,2) NOT NULL,
    transaction_type VARCHAR(50) NOT NULL,
    status VARCHAR(20) DEFAULT 'completed',
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql)) {
    echo "<p style='color:green'>✓ Transactions table created</p>";
} else {
    echo "<p style='color:red'>Error: " . $conn->error . "</p>";
}

// Insert users with password '123456'
$password_hash = password_hash('123456', PASSWORD_DEFAULT);
echo "<p>Password hash for '123456': <code>" . $password_hash . "</code></p>";

$sql = "INSERT INTO users (full_name, cnic, email, phone, password, role, status) VALUES
    ('Ahmed Khan', '12345-6789012-1', 'ahmed@example.com', '03001234567', '$password_hash', 'customer', 'active'),
    ('Fatima Ali', '12345-6789012-2', 'fatima@example.com', '03007654321', '$password_hash', 'customer', 'active'),
    ('Omar Riaz', '12345-6789012-3', 'omar@example.com', '03009876543', '$password_hash', 'customer', 'active'),
    ('Admin User', '12345-6789012-9', 'admin@bank.com', '03001112222', '$password_hash', 'admin', 'active')";

if ($conn->query($sql)) {
    echo "<p style='color:green'>✓ 4 Users inserted successfully</p>";
} else {
    echo "<p style='color:red'>Error inserting users: " . $conn->error . "</p>";
}

// Insert accounts
$sql = "INSERT INTO accounts (user_id, account_number, account_type, balance) VALUES
    (1, 'HBL100001', 'savings', 50000.00),
    (1, 'HBL100002', 'current', 25000.00),
    (2, 'HBL200001', 'savings', 75000.00),
    (2, 'HBL200002', 'current', 35000.00),
    (3, 'HBL300001', 'savings', 100000.00),
    (4, 'ADM400001', 'current', 500000.00)";

if ($conn->query($sql)) {
    echo "<p style='color:green'>✓ 6 Accounts inserted successfully</p>";
} else {
    echo "<p style='color:red'>Error inserting accounts: " . $conn->error . "</p>";
}

// Insert sample transactions
$sql = "INSERT INTO transactions (sender_account, receiver_account, amount, transaction_type, description) VALUES
    ('HBL100001', 'HBL200001', 5000.00, 'transfer', 'Payment to Fatima'),
    ('HBL200001', 'HBL100001', 3000.00, 'transfer', 'Payment to Ahmed'),
    (NULL, 'HBL100001', 10000.00, 'deposit', 'Salary deposit'),
    ('HBL100001', NULL, 2000.00, 'withdrawal', 'ATM withdrawal')";

if ($conn->query($sql)) {
    echo "<p style='color:green'>✓ Sample transactions inserted</p>";
} else {
    echo "<p style='color:red'>Error inserting transactions: " . $conn->error . "</p>";
}

// Verify everything
echo "<hr>";
echo "<h3>Verification:</h3>";

$result = $conn->query("SELECT COUNT(*) as count FROM users");
$row = $result->fetch_assoc();
echo "<p>Total users: " . $row['count'] . "</p>";

$result = $conn->query("SELECT COUNT(*) as count FROM accounts");
$row = $result->fetch_assoc();
echo "<p>Total accounts: " . $row['count'] . "</p>";

// Test password verification
echo "<h3>Password Test:</h3>";
$result = $conn->query("SELECT email, password FROM users");
while ($row = $result->fetch_assoc()) {
    if (password_verify('123456', $row['password'])) {
        echo "<p style='color:green'>✓ " . $row['email'] . " - Password '123456' works</p>";
    } else {
        echo "<p style='color:red'>✗ " . $row['email'] . " - Password '123456' FAILS</p>";
    }
}

echo "<hr>";
echo "<h2 style='color:green'>Setup Complete!</h2>";
echo "<p><strong>Login Credentials:</strong></p>";
echo "<ul>";
echo "<li><strong>Email:</strong> ahmed@example.com</li>";
echo "<li><strong>Email:</strong> fatima@example.com</li>";
echo "<li><strong>Email:</strong> omar@example.com</li>";
echo "<li><strong>Email:</strong> admin@bank.com</li>";
echo "<li><strong>Password for ALL:</strong> 123456</li>";
echo "</ul>";
echo "<p><a href='login.php' style='background: #1a472a; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Go to Login Page →</a></p>";

$conn->close();
?>