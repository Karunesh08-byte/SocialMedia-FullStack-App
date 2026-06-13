<?php
// Output Buffering Start
ob_start();

$baseDir = dirname(__DIR__); 
$uploadDir = $baseDir . '/uploads/';
$postsFile = $baseDir . '/data/posts.json';


if (!is_dir($uploadDir)) {
    @mkdir($uploadDir, 0777, true);
}

$response = []; 

if (isset($_FILES['photo']) && isset($_POST['caption'])) {
    $photo = $_FILES['photo'];
    $caption = $_POST['caption'];
    
    $postId = 'p_' . time(); 
    $fileName = $postId . '_' . basename($photo['name']);
    $targetFilePath = $uploadDir . $fileName;

    if (@move_uploaded_file($photo['tmp_name'], $targetFilePath)) {
        
        $postsData = [];
        if (file_exists($postsFile)) {
            $jsonString = file_get_contents($postsFile);
            $postsData = json_decode($jsonString, true);
            

            if (!is_array($postsData)) {
                $postsData = is_object($postsData) ? array_values((array)$postsData) : []; 
            }
        }
        
        array_unshift($postsData, [
            'post_id' => $postId,
            'user_id' => isset($_POST['username']) ? htmlspecialchars($_POST['username']) : 'unknown', 
            'image_url' => 'uploads/' . $fileName,
            'caption' => htmlspecialchars($caption),
            'timestamp' => date('Y-m-d H:i:s'),
            'likes' => [],
            'comments' => []
        ]);

        file_put_contents($postsFile, json_encode($postsData, JSON_PRETTY_PRINT));
        $response = ['success' => true, 'message' => 'Post uploaded successfully'];

    } else {
        $errorObj = error_get_last();
        $phpError = $errorObj ? $errorObj['message'] : 'Permission or Path missing';
        $folderStatus = is_dir($uploadDir) ? "Irukku" : "Illa";
        
        $response = [
            'success' => false, 
            'message' => "Upload failed. Folder: $folderStatus | Error: $phpError"
        ];
    }
} else {
    $response = ['success' => false, 'message' => 'Missing data (Photo or Caption)'];
}

// Clear buffer and send pure JSON
ob_end_clean();
header('Content-Type: application/json');
echo json_encode($response);
?>