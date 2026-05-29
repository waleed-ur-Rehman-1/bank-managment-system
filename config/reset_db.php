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

// Drop and recreate database
$sql = "DROP DATABASE IF EXISTS $db";
if ($conn->query($sql) === TRUE) {
    echo "✓ Database dropped successfully<br>";
}

$sql = "CREATE DATABASE $db";
if ($conn->query($sql) === TRUE) {
    echo "✓ Database created successfully<br>";
}

// Select the database
$conn->select_db($db);

// SQL to create tables and insert data
$createTables = "
CREATE TABLE users (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(100) NOT NULL,
    cnic VARCHAR(15) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(15) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('customer', 'admin', 'manager') DEFAULT 'customer',
    status ENUM('active', 'inactive', 'frozen') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE accounts (
    account_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    account_number VARCHAR(20) UNIQUE NOT NULL,
    account_type ENUM('savings', 'current', 'business') DEFAULT 'savings',
    balance DECIMAL(15,2) DEFAULT 0.00,
    status ENUM('active', 'inactive', 'frozen') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

CREATE TABLE transactions (
    transaction_id INT PRIMARY KEY AUTO_INCREMENT,
    sender_account VARCHAR(20),
    receiver_account VARCHAR(20),
    amount DECIMAL(15,2) NOT NULL,
    transaction_type ENUM('deposit', 'withdrawal', 'transfer', 'easypaisa', 'bill_payment') NOT NULL,
    status ENUM('pending', 'completed', 'failed', 'reversed') DEFAULT 'pending',
    description TEXT,
    reference_id VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE easypaisa_payments (
    payment_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    phone_number VARCHAR(15) NOT NULL,
    amount DECIMAL(15,2) NOT NULL,
    status ENUM('pending', 'completed', 'failed') DEFAULT 'pending',
    transaction_ref VARCHAR(50),
    payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

CREATE TABLE bill_payments (
    bill_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    bill_type ENUM('electricity', 'gas', 'water', 'internet', 'mobile') NOT NULL,
    consumer_number VARCHAR(50) NOT NULL,
    amount DECIMAL(15,2) NOT NULL,
    status ENUM('pending', 'paid', 'failed') DEFAULT 'pending',
    transaction_ref VARCHAR(50),
    due_date DATE,
    paid_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

INSERT INTO users (full_name, cnic, email, phone, password, role, status) VALUES
('HBL User', '12345-6789012-3', 'hbluser@example.com', '03001234567', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer', 'active'),
('Allied User', '12345-6789012-4', 'allieduser@example.com', '03007654321', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer', 'active'),
('Admin User', '12345-6789012-5', 'admin@bank.com', '03001112222', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'active');

INSERT INTO accounts (user_id, account_number, account_type, balance, status) VALUES
(1, 'HBL100001', 'savings', 50000.00, 'active'),
(1, 'HBL100002', 'current', 25000.00, 'active'),
(2, 'ABL100003', 'savings', 75000.00, 'active'),
(3, 'ADM100004', 'current', 100000.00, 'active');

INSERT INTO transactions (sender_account, receiver_account, amount, transaction_type, status, description, created_at) VALUES
('HBL100001', 'ABL100003', 5000.00, 'transfer', 'completed', 'Payment for services', NOW()),
(NULL, 'HBL100001', 10000.00, 'deposit', 'completed', 'Salary deposit', NOW()),
('HBL100001', NULL, 2000.00, 'withdrawal', 'completed', 'ATM withdrawal', NOW()),
('ABL100003', 'HBL100001', 3000.00, 'transfer', 'completed', 'Bill payment', NOW());
";

// Execute multi query
if ($conn->multi_query($createTables)) {
    do {
        // Consume all results
        while ($conn->more_results() && $conn->next_result()) {
            if ($result = $conn->store_result()) {
                $result->free();
            }
        }
    } while ($conn->next_result());
    echo "✓ Tables created and data inserted successfully!<br>";
} else {
    echo "Error: " . $conn->error . "<br>";
}

echo "<hr>";
echo "<h3>Setup Complete!</h3>";
echo "<p><strong>Demo Login Credentials:</strong></p>";
echo "<ul>";
echo "<li>HBL User: hbluser@example.com / 123456</li>";
echo "<li>Allied User: allieduser@example.com / 123456</li>";
echo "<li>Admin User: admin@bank.com / 123456</li>";
echo "</ul>";
echo "<p><a href='login.php' style='background: #1a472a; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Go to Login Page →</a></p>";

$conn->close();
?>