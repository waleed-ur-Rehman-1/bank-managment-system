<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'bank_system';

// Create connection
$conn = new mysqli($host, $user, $pass);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database if not exists
$sql = "CREATE DATABASE IF NOT EXISTS $db";
if ($conn->query($sql) === TRUE) {
    // Database created or already exists
} else {
    die("Error creating database: " . $conn->error);
}

// Select the database
$conn->select_db($db);

// Check if tables exist and create if needed
$table_check = $conn->query("SHOW TABLES LIKE 'users'");
if ($table_check->num_rows == 0) {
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
    
    // Insert demo users (password = 123456 for all)
    $conn->query("INSERT INTO users (full_name, cnic, email, phone, password, role, status) VALUES
        ('Ahmed Khan', '12345-6789012-1', 'ahmed@example.com', '03001234567', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer', 'active'),
        ('Fatima Ali', '12345-6789012-2', 'fatima@example.com', '03007654321', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer', 'active'),
        ('Omar Riaz', '12345-6789012-3', 'omar@example.com', '03009876543', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer', 'active'),
        ('Admin User', '12345-6789012-9', 'admin@bank.com', '03001112222', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'active')");
    
    // Insert accounts for users
    $conn->query("INSERT INTO accounts (user_id, account_number, account_type, balance) VALUES
        (1, 'HBL100001', 'savings', 50000.00),
        (1, 'HBL100002', 'current', 25000.00),
        (2, 'HBL200001', 'savings', 75000.00),
        (2, 'HBL200002', 'current', 35000.00),
        (3, 'HBL300001', 'savings', 100000.00)");
}

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function getConnection() {
    global $conn;
    return $conn;
}

function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
?>