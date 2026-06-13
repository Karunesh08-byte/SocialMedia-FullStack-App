<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);
header('Content-Type: application/json');

// Get JSON payload
$input = json_decode(file_get_contents("php://input"), true);

if (!isset($input['post_id'])) {
    echo json_encode(['success' => false, 'message' => 'Post ID missing']);
    exit;
}

$postId = $input['post_id'];
$userId = isset($input['username']) ? $input['username'] : 'unknown';

$baseDir = dirname(__DIR__);
$postsFile = $baseDir . '/data/posts.json';

if (!file_exists($postsFile)) {
    echo json_encode(['success' => false, 'message' => 'Data file not found']);
    exit;
}

$postsData = json_decode(file_get_contents($postsFile), true);
$newLikeCount = 0;
$postFound = false;

// Loop and update likes
foreach ($postsData as &$post) {
    if ($post['post_id'] === $postId) {
        $postFound = true;
        
       
        if (!isset($post['likes']) || !is_array($post['likes'])) {
            $post['likes'] = [];
        }
        
        // Like / Unlike logic
        $likeIndex = array_search($userId, $post['likes']);
        if ($likeIndex !== false) {
            array_splice($post['likes'], $likeIndex, 1); // Unlike
        } else {
            $post['likes'][] = $userId; // Like
        }
        
        $newLikeCount = count($post['likes']);
        break;
    }
}

if ($postFound) {
    file_put_contents($postsFile, json_encode($postsData, JSON_PRETTY_PRINT));
    echo json_encode(['success' => true, 'likes' => $newLikeCount]);
} else {
    echo json_encode(['success' => false, 'message' => 'Post idhuvarai database-la illai']);
}
?>