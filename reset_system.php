<?php
$host = 'localhost';
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Drop and recreate database
$conn->query("DROP DATABASE IF EXISTS bank_system");
$conn->query("CREATE DATABASE bank_system");

echo "<h2 style='color: green'>✓ Database reset successfully!</h2>";

$conn->select_db('bank_system');

// Create tables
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

echo "✓ Tables created<br>";

// Insert users with correct password (123456)
$conn->query("INSERT INTO users (full_name, cnic, email, phone, password, role, status) VALUES
    ('Ahmed Khan', '12345-6789012-1', 'ahmed@example.com', '03001234567', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer', 'active'),
    ('Fatima Ali', '12345-6789012-2', 'fatima@example.com', '03007654321', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer', 'active'),
    ('Omar Riaz', '12345-6789012-3', 'omar@example.com', '03009876543', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer', 'active'),
    ('Admin User', '12345-6789012-9', 'admin@bank.com', '03001112222', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'active')");

echo "✓ Users inserted<br>";

// Insert accounts
$conn->query("INSERT INTO accounts (user_id, account_number, account_type, balance) VALUES
    (1, 'HBL100001', 'savings', 50000.00),
    (1, 'HBL100002', 'current', 25000.00),
    (2, 'HBL200001', 'savings', 75000.00),
    (2, 'HBL200002', 'current', 35000.00),
    (3, 'HBL300001', 'savings', 100000.00),
    (4, 'ADM400001', 'current', 500000.00)");

echo "✓ Accounts inserted<br>";

echo "<hr>";
echo "<h3>Setup Complete!</h3>";
echo "<p><strong>Login Credentials (Password for ALL: 123456):</strong></p>";
echo "<ul>";
echo "<li>Ahmed Khan: ahmed@example.com</li>";
echo "<li>Fatima Ali: fatima@example.com</li>";
echo "<li>Omar Riaz: omar@example.com</li>";
echo "<li>Admin: admin@bank.com</li>";
echo "</ul>";
echo "<p><a href='login.php' style='background: #1a472a; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Go to Login →</a></p>";

$conn->close();
?>