<?php
require_once 'db_connect.php';

// Check if admin exists
$check = "SELECT id FROM users WHERE email = 'admin@globetrek.com'";
$result = mysqli_query($conn, $check);

if (mysqli_num_rows($result) == 0) {
    // Hashed password for 'admin123'
    $hashed_password = '$2y$10$r0Q8IMlhGYi93Xik.cWW1OJzjs5UU8AlcrNfGi2biD4m4Z25N2LKa';
    
    $query = "INSERT INTO users (full_name, email, password, phone, role) 
              VALUES ('Administrator', 'admin@globetrek.com', '$hashed_password', '0771234567', 'admin')";
    
    if (mysqli_query($conn, $query)) {
        echo "<h2 style='color: green;'>✅ Admin user created successfully!</h2>";
    } else {
        echo "<h2 style='color: red;'>❌ Error: " . mysqli_error($conn) . "</h2>";
    }
} else {
    echo "<h2 style='color: orange;'>⚠️ Admin user already exists!</h2>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Setup Admin - GlobeTrek</title>
    <style>
        body { font-family: Arial; text-align: center; padding: 50px; }
        .info { background: #f0f0f0; padding: 20px; display: inline-block; border-radius: 10px; text-align: left; }
        strong { color: #FFA500; }
    </style>
</head>
<body>
    <div class="info">
        <h2>🔐 Login Credentials</h2>
        <p><strong>Email:</strong> admin@globetrek.com</p>
        <p><strong>Password:</strong> admin123</p>
        <hr>
        <a href="login.php" style="background: #FFA500; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">Go to Login →</a>
    </div>
</body>
</html>