<?php
// Suppress warnings to prevent JSON corruption
error_reporting(E_ALL);
ini_set('display_errors', 0);
header('Content-Type: application/json');

// Get raw JSON payload from frontend
$input = json_decode(file_get_contents("php://input"), true);

if (!isset($input['post_id']) || !isset($input['comment_text'])) {
    echo json_encode(['success' => false, 'message' => 'Required fields missing']);
    exit;
}

$postId = $input['post_id'];
// Sanitize input to prevent XSS attacks
$commentText = htmlspecialchars(trim($input['comment_text']));
$userId = isset($input['username']) ? htmlspecialchars($input['username']) : 'unknown';

if (empty($commentText)) {
    echo json_encode(['success' => false, 'message' => 'Comment cannot be empty']);
    exit;
}

$baseDir = dirname(__DIR__);
$postsFile = $baseDir . '/data/posts.json';

if (!file_exists($postsFile)) {
    echo json_encode(['success' => false, 'message' => 'Database file not found']);
    exit;
}

$postsData = json_decode(file_get_contents($postsFile), true);
$postFound = false;

// Search for the post and append the new comment
foreach ($postsData as &$post) {
    if ($post['post_id'] === $postId) {
        $postFound = true;
        
        $newComment = [
            'user_id' => $userId,
            'text' => $commentText,
            'timestamp' => date('Y-m-d H:i:s')
        ];
        
        // Push to comments array
        $post['comments'][] = $newComment;
        break;
    }
}

if ($postFound) {
    // Save updated data back to JSON
    file_put_contents($postsFile, json_encode($postsData, JSON_PRETTY_PRINT));
    echo json_encode(['success' => true, 'message' => 'Comment added successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Target post not found']);
}
?>