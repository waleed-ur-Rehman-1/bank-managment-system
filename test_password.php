<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'bank_system';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "<h2>Password Test</h2>";

// Get all users
$result = $conn->query("SELECT user_id, email, password FROM users");

echo "<table border='1' cellpadding='10'>";
echo "<tr><th>Email</th><th>Password Hash</th><th>Verify '123456'</th></tr>";

while ($row = $result->fetch_assoc()) {
    $verify = password_verify('123456', $row['password']);
    $status = $verify ? '✅ CORRECT' : '❌ INCORRECT';
    $color = $verify ? 'green' : 'red';
    
    echo "<tr>";
    echo "<td>" . $row['email'] . "</td>";
    echo "<td><small>" . substr($row['password'], 0, 30) . "...</small></td>";
    echo "<td style='color: $color; font-weight: bold;'>$status</td>";
    echo "</tr>";
}
echo "</table>";

echo "<br>";
echo "<h3>Test Login:</h3>";

// Test login with correct password
$test_email = 'ahmed@example.com';
$test_password = '123456';

$result = $conn->query("SELECT * FROM users WHERE email = '$test_email'");
if ($user = $result->fetch_assoc()) {
    if (password_verify($test_password, $user['password'])) {
        echo "<p style='color: green'>✓ Login successful for $test_email with password '123456'</p>";
    } else {
        echo "<p style='color: red'>✗ Login failed for $test_email</p>";
    }
}

$conn->close();
?>