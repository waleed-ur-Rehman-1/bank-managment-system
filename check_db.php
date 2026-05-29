<?php
$host = 'localhost';
$user = 'root';
$pass = '';

echo "<h2>Database Check</h2>";

// Check connection
$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo "<p style='color:green'>✓ Connected to MySQL</p>";

// Check if database exists
$result = $conn->query("SHOW DATABASES LIKE 'bank_system'");
if ($result->num_rows > 0) {
    echo "<p style='color:green'>✓ Database 'bank_system' exists</p>";
    $conn->select_db('bank_system');
    
    // Check if users table exists
    $result = $conn->query("SHOW TABLES LIKE 'users'");
    if ($result->num_rows > 0) {
        echo "<p style='color:green'>✓ Users table exists</p>";
        
        // Count users
        $result = $conn->query("SELECT COUNT(*) as count FROM users");
        $row = $result->fetch_assoc();
        echo "<p>Total users: " . $row['count'] . "</p>";
        
        // Show users
        $result = $conn->query("SELECT user_id, email, full_name FROM users");
        if ($result->num_rows > 0) {
            echo "<h3>Users in database:</h3>";
            echo "<table border='1' cellpadding='5'>";
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['user_id'] . "</td>";
                echo "<td>" . $row['email'] . "</td>";
                echo "<td>" . $row['full_name'] . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p style='color:red'>No users found in database!</p>";
        }
    } else {
        echo "<p style='color:red'>✗ Users table does not exist</p>";
    }
} else {
    echo "<p style='color:red'>✗ Database 'bank_system' does not exist</p>";
    echo "<p><a href='setup_db.php'>Click here to setup database</a></p>";
}

$conn->close();
?>