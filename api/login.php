<?php
// Suppress warnings to maintain pure JSON output
error_reporting(E_ALL);
ini_set('display_errors', 0);
header('Content-Type: application/json');

// Read frontend JSON payload
$input = json_decode(file_get_contents("php://input"), true);

if (!isset($input['username']) || !isset($input['password'])) {
    echo json_encode(['success' => false, 'message' => 'Missing username or password']);
    exit;
}

$username = trim($input['username']);
$password = trim($input['password']);

$baseDir = dirname(__DIR__);
$usersFile = $baseDir . '/data/users.json';

// Ensure database exists
if (!file_exists($usersFile)) {
    echo json_encode(['success' => false, 'message' => 'No users found. Please register first.']);
    exit;
}

$usersData = json_decode(file_get_contents($usersFile), true);

// Search for user and verify password
foreach ($usersData as $user) {
    if ($user['username'] === $username) {
        // Compare raw input password with stored hash
        if (password_verify($password, $user['password'])) {
            echo json_encode([
                'success' => true, 
                'user_id' => $user['user_id'], 
                'username' => $user['username']
            ]);
            exit;
        } else {
            echo json_encode(['success' => false, 'message' => 'Incorrect password']);
            exit;
        }
    }
}

echo json_encode(['success' => false, 'message' => 'Username not found']);
?>