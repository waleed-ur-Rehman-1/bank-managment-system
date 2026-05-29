<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'bank_system';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "<h2>Fixing Passwords for All Users</h2>";

// Method 1: Direct update with correct hash
$correct_hash = password_hash('123456', PASSWORD_DEFAULT);
echo "<p>Generated new hash for '123456': <code>" . $correct_hash . "</code></p>";

// Update all users with the correct password hash
$sql = "UPDATE users SET password = '$correct_hash'";
if ($conn->query($sql)) {
    echo "<p style='color: green'>✓ All user passwords updated successfully!</p>";
} else {
    echo "<p style='color: red'>Error: " . $conn->error . "</p>";
}

// Verify the update
$result = $conn->query("SELECT user_id, email, password FROM users");
echo "<h3>Verification:</h3>";
echo "<table border='1' cellpadding='10'>";
echo "<tr><th>Email</th><th>Password Verified?</th></tr>";

while ($row = $result->fetch_assoc()) {
    $verified = password_verify('123456', $row['password']);
    $status = $verified ? '✅ YES (Correct)' : '❌ NO (Incorrect)';
    $color = $verified ? 'green' : 'red';
    echo "<tr>";
    echo "<td>" . $row['email'] . "</td>";
    echo "<td style='color: $color; font-weight: bold;'>$status</td>";
    echo "</tr>";
}
echo "</table>";

// Test login
echo "<h3>Test Login:</h3>";
$test_email = 'ahmed@example.com';
$test_pass = '123456';

$result = $conn->query("SELECT * FROM users WHERE email = '$test_email'");
if ($user = $result->fetch_assoc()) {
    if (password_verify($test_pass, $user['password'])) {
        echo "<p style='color: green'>✓ Login successful for " . $user['email'] . " with password '123456'</p>";
        echo "<p><a href='login.php' style='background: #1a472a; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Go to Login Page →</a></p>";
    } else {
        echo "<p style='color: red'>✗ Login failed. Something is still wrong.</p>";
    }
}

$conn->close();
?>