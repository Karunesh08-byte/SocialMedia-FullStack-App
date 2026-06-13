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

if (empty($username) || empty($password)) {
    echo json_encode(['success' => false, 'message' => 'Fields cannot be empty']);
    exit;
}

$baseDir = dirname(__DIR__);
$usersFile = $baseDir . '/data/users.json';

// Auto-initialize users.json if it doesn't exist
if (!file_exists($usersFile)) {
    file_put_contents($usersFile, json_encode([]));
}

$usersData = json_decode(file_get_contents($usersFile), true);

// Check if username is already taken
foreach ($usersData as $user) {
    if ($user['username'] === $username) {
        echo json_encode(['success' => false, 'message' => 'Username already taken. Try another.']);
        exit;
    }
}

// Generate new user profile
$newUser = [
    'user_id' => 'u_' . time(),
    'username' => htmlspecialchars($username),
    'password' => password_hash($password, PASSWORD_DEFAULT), // Secure password hashing
    'joined_at' => date('Y-m-d H:i:s')
];

// Add user and save to JSON
array_push($usersData, $newUser);
if (file_put_contents($usersFile, json_encode($usersData, JSON_PRETTY_PRINT))) {
    echo json_encode([
        'success' => true, 
        'user_id' => $newUser['user_id'], 
        'username' => $newUser['username']
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to save user data']);
}
?>