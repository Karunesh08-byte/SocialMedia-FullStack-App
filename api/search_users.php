<?php
header('Content-Type: application/json');

// Get search query
$q = isset($_GET['q']) ? strtolower($_GET['q']) : '';

// Read users data
$filePath = '../data/users.json';
if (!file_exists($filePath)) {
    echo json_encode([]);
    exit;
}

$users = json_decode(file_get_contents($filePath), true);

// Filter users
$results = [];
if ($q != '') {
    foreach ($users as $user) {
        if (strpos(strtolower($user['user_id']), $q) !== false) {
            $results[] = $user;
        }
    }
}

echo json_encode($results);
?>