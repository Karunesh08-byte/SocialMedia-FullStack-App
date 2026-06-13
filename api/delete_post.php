<?php
// Suppress warnings
error_reporting(E_ALL);
ini_set('display_errors', 0);
header('Content-Type: application/json');

// Read incoming JSON request
$input = json_decode(file_get_contents("php://input"), true);

if (!isset($input['post_id'])) {
    echo json_encode(['success' => false, 'message' => 'Post ID missing']);
    exit;
}

$postId = $input['post_id'];
$baseDir = dirname(__DIR__);
$postsFile = $baseDir . '/data/posts.json';

if (!file_exists($postsFile)) {
    echo json_encode(['success' => false, 'message' => 'Database file not found']);
    exit;
}

$postsData = json_decode(file_get_contents($postsFile), true);
$postIndex = -1;

// Locate the index of the post to delete
foreach ($postsData as $index => $post) {
    if ($post['post_id'] === $postId) {
        $postIndex = $index;
        
        // Construct physical path to the image file
        $imagePath = $baseDir . '/' . $post['image_url'];
        
        // Delete the actual image file from the server if it exists
        if (file_exists($imagePath)) {
            @unlink($imagePath);
        }
        break;
    }
}

// If post was found, remove it from the array
if ($postIndex !== -1) {
    array_splice($postsData, $postIndex, 1);
    
    // Save the new array back to the JSON file
    file_put_contents($postsFile, json_encode($postsData, JSON_PRETTY_PRINT));
    echo json_encode(['success' => true, 'message' => 'Post deleted completely']);
} else {
    echo json_encode(['success' => false, 'message' => 'Post not found in database']);
}
?>