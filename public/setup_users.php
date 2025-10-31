<?php
require_once '../config/database.php';

$db = new Database();
$conn = $db->connect();

// First, check if roles exist
$check_roles = $conn->query("SELECT COUNT(*) as count FROM roles");
$roles_count = $check_roles->fetch_assoc()['count'];

if ($roles_count == 0) {
    // Insert roles if they don't exist
    $sql_roles = "INSERT INTO roles (name, permissions) VALUES 
    ('admin', 'create,read,update,delete,manage_users'),
    ('rh', 'create,read,update,archive')";
    
    if ($conn->query($sql_roles) === TRUE) {
        echo "<p style='color: green;'>✓ Rôles créés avec succès</p>";
    } else {
        echo "<p style='color: red;'>✗ Erreur lors de la création des rôles : " . $conn->error . "</p>";
    }
}

// Delete existing test users to avoid duplicates
$conn->query("DELETE FROM users WHERE username IN ('admin', 'rh_user', 'rh_manager')");

// Add users with proper BCRYPT hashing
$users = [
    ['username' => 'admin', 'email' => 'admin@example.com', 'password' => 'admin123', 'role_id' => 1],
    ['username' => 'rh_user', 'email' => 'rh@example.com', 'password' => 'rh123', 'role_id' => 2],
    ['username' => 'rh_manager', 'email' => 'manager@example.com', 'password' => 'password123', 'role_id' => 2]
];

foreach ($users as $user) {
    // Hash password with BCRYPT (same as User model)
    $hashed_password = password_hash($user['password'], PASSWORD_BCRYPT);
    
    $sql = "INSERT INTO users (username, email, password, role_id, created_at) 
            VALUES (?, ?, ?, ?, NOW())";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $user['username'], $user['email'], $hashed_password, $user['role_id']);
    
    if ($stmt->execute()) {
        echo "<p style='color: green;'>✓ Utilisateur '{$user['username']}' créé avec succès</p>";
    } else {
        echo "<p style='color: red;'>✗ Erreur : " . $conn->error . "</p>";
    }
}

// Display all users
echo "<h2>Utilisateurs dans la base de données :</h2>";
$result = $conn->query("SELECT u.id, u.username, u.email, r.name as role FROM users u JOIN roles r ON u.role_id = r.id");

if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>ID</th><th>Username</th><th>Email</th><th>Rôle</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr><td>" . $row['id'] . "</td><td>" . $row['username'] . "</td><td>" . $row['email'] . "</td><td>" . $row['role'] . "</td></tr>";
    }
    echo "</table>";
} else {
    echo "<p>Aucun utilisateur trouvé</p>";
}

$conn->close();
?>
