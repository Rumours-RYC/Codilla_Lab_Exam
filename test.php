<?php
require_once 'config.php';

$conn = getDBConnection();

if ($conn) {
    echo "✅ Database connection successful!<br>";
    
    // Test if user table exists
    $result = $conn->query("SHOW TABLES LIKE 'user'");
    if ($result->num_rows > 0) {
        echo "✅ User table exists!<br>";
    } else {
        echo "❌ User table not found!<br>";
    }
    
    // Test if messages table exists
    $result = $conn->query("SHOW TABLES LIKE 'messages'");
    if ($result->num_rows > 0) {
        echo "✅ Messages table exists!<br>";
    } else {
        echo "❌ Messages table not found!<br>";
    }
    
    $conn->close();
}
?>