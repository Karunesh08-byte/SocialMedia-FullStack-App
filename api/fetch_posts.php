<?php
// Secure absolute path pointing to /data/posts.json
$jsonFilePath = dirname(__DIR__) . '/data/posts.json';

if (file_exists($jsonFilePath)) {
    $jsonData = file_get_contents($jsonFilePath);
    $posts = json_decode($jsonData, true);

    // Error checking for broken JSON formatting
    if (json_last_error() !== JSON_ERROR_NONE) {
        echo json_encode(["error" => "JSON parsing failed: " . json_last_error_msg()]);
        exit;
    }

    // Output your posts data (for JS fetch processing)
    header('Content-Type: application/json');
    echo json_encode($posts);
} else {
    echo json_encode(["error" => "posts.json file not found."]);
}
?>