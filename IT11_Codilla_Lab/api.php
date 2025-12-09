<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once 'config.php';

$action = $_GET['action'] ?? '';
$conn = getDBConnection();

switch ($action) {
    case 'register':
        $data = json_decode(file_get_contents('php://input'), true);
        
        $firstName = $conn->real_escape_string($data['Name']);
        $lastName = $conn->real_escape_string($data['LastName']);
        $userName = $conn->real_escape_string($data['user_name']);
        $password = password_hash($data['password'], PASSWORD_DEFAULT);
        
        // Check if user already exists
        $check = $conn->query("SELECT * FROM user WHERE UserName = '$userName'");
        if ($check->num_rows > 0) {
            echo json_encode(['success' => false, 'message' => 'Username already exists']);
            break;
        }
        
        $sql = "INSERT INTO user (FirstName, LastName, UserName, Password) VALUES ('$firstName', '$lastName', '$userName', '$password')";
        
        if ($conn->query($sql)) {
            echo json_encode(['success' => true, 'message' => 'Registration successful']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Registration failed: ' . $conn->error]);
        }
        break;
    
    case 'login':
        $data = json_decode(file_get_contents('php://input'), true);
        
        $userName = $conn->real_escape_string($data['user_name']);
        $password = $data['password'];
        
        $result = $conn->query("SELECT * FROM user WHERE UserName = '$userName'");
        
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            
            if (password_verify($password, $user['Password'])) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Login successful',
                    'user' => [
                        'Name' => $user['FirstName'],
                        'LastName' => $user['LastName'],
                        'user_name' => $user['UserName']
                    ]
                ]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Invalid password']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'User not found']);
        }
        break;
    
    case 'sendMessage':
        $data = json_decode(file_get_contents('php://input'), true);
        
        $user = $conn->real_escape_string($data['user']);
        $text = $conn->real_escape_string($data['text']);
        $timestamp = date('Y-m-d H:i:s');
        
        // Create messages table if it doesn't exist
        $conn->query("CREATE TABLE IF NOT EXISTS messages (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user VARCHAR(255),
            text TEXT,
            timestamp DATETIME
        )");
        
        $sql = "INSERT INTO messages (user, text, timestamp) VALUES ('$user', '$text', '$timestamp')";
        
        if ($conn->query($sql)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => $conn->error]);
        }
        break;
    
    case 'getMessages':
        // Create messages table if it doesn't exist
        $conn->query("CREATE TABLE IF NOT EXISTS messages (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user VARCHAR(255),
            text TEXT,
            timestamp DATETIME
        )");
        
        $result = $conn->query("SELECT * FROM messages ORDER BY timestamp ASC");
        $messages = [];
        
        while ($row = $result->fetch_assoc()) {
            $messages[] = [
                'id' => $row['id'],
                'user' => $row['user'],
                'text' => $row['text'],
                'timestamp' => date('h:i A', strtotime($row['timestamp']))
            ];
        }
        
        echo json_encode(['success' => true, 'messages' => $messages]);
        break;
    
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}

$conn->close();
?>