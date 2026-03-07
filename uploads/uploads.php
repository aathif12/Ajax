<?php

error_reporting(E_ALL);
ini_set('display_errors', 0);

include "../Connection/conn.php";
header("Content-Type: application/json");

$action = $_POST["action"] ?? '';

if (empty($action)) {
    echo json_encode(['success' => false, 'message' => 'No action specified.']);
    exit;
}

function convertToWebP($tmpPath, $mimeType, $savePath)
{
    switch ($mimeType) {
        case 'image/jpeg':
            $image = imagecreatefromjpeg($tmpPath);
            break;
        case 'image/png':
            $image = imagecreatefrompng($tmpPath);
            break;
        case 'image/gif':
            $image = imagecreatefromgif($tmpPath);
            break;
        default:
            return false;
    }

    if (in_array($mimeType, ['image/gif', 'image/png'])) {
        imagepalettetotruecolor($image);
        imagealphablending($image, true);
        imagesavealpha($image, true);
    }

    $result = imagewebp(($image), $savePath, 80);
    imagedestroy($image);
    return $result;

}
function validateImage($file)
{
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/bmp'];
    $maxSize = 5 * 1024 * 1024;


    if ($file['error'] !== UPLOAD_ERR_OK) {
        return 'File upload error. Please try again.';
    }


    $mimeType = mime_content_type($file['tmp_name']);
    if (!in_array($mimeType, $allowedTypes)) {
        return 'Only image files are allowed (JPG, PNG, GIF, BMP, WEBP).';
    }


    if ($file['size'] > $maxSize) {
        return 'File size must be under 5MB.';
    }

    return null;
}

function generateFilename($extension = 'webp')
{
    return time() . '_' . mt_rand(1000, 9999) . '.' . $extension;
}


function saveUploadedImageAsWebP($file)
{
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/bmp'];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'File upload error.'];
    }

    $mimeType = mime_content_type($file['tmp_name']);
    if (!in_array($mimeType, $allowedTypes)) {
        return ['success' => false, 'message' => 'Only image files are allowed.'];
    }

    if ($file['size'] > 5 * 1024 * 1024) {
        return ['success' => false, 'message' => 'File size must be under 5MB.'];
    }

    // Ensure uploads directory exists
    $uploadDir = './uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $filename = generateFilename('webp');
    $savePath = $uploadDir . $filename;


    if (!convertToWebP($file['tmp_name'], $mimeType, $savePath)) {
        return ['success' => false, 'message' => 'Failed to convert image to WebP.'];
    }

    return ['success' => true, 'filename' => $filename];
}

if ($action == 'upload') {

    $title = trim($_POST['title'] ?? '');

    if (empty($title)) {
        echo json_encode(['success' => false, 'message' => 'Title is required.']);
        exit;
    }

    if (!isset($_FILES['image'])) {
        echo json_encode(['success' => false, 'message' => 'No image file received.']);
        exit;
    }


    $uploadResult = saveUploadedImageAsWebP($_FILES['image']);

    if (!$uploadResult['success']) {
        echo json_encode($uploadResult);
        exit;
    }

    $filename = $uploadResult['filename'];
    $titleEscaped = mysqli_real_escape_string($conn, $title);
    $sql = "INSERT INTO images (title, filename) VALUES ('$titleEscaped', '$filename')";

    if ($conn->query($sql)) {
        echo json_encode([
            'success' => true,
            'message' => 'Image uploaded and converted to WebP successfully!',
            'filename' => $filename,
            'id' => $conn->insert_id
        ]);
    } else {

        unlink('./uploads/' . $filename);
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
    }
    exit;
}
if ($action == 'fetch') {

    $result = $conn->query("SELECT * FROM images ORDER BY id DESC");

    $rows = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
    }

    echo json_encode($rows);
    exit;
}
if ($action == 'update') {

    $id = (int) ($_POST['id'] ?? 0);
    $title = trim($_POST['title'] ?? '');

    if (!$id || empty($title)) {
        echo json_encode(['success' => false, 'message' => 'ID and title are required.']);
        exit;
    }


    $existing = $conn->query("SELECT filename FROM images WHERE id=$id")->fetch_assoc();
    if (!$existing) {
        echo json_encode(['success' => false, 'message' => 'Record not found.']);
        exit;
    }

    $filename = $existing['filename']; // Default: keep old filename


    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {

        $uploadResult = saveUploadedImageAsWebP($_FILES['image']);

        if (!$uploadResult['success']) {
            echo json_encode($uploadResult);
            exit;
        }

        $filename = $uploadResult['filename'];

        // Delete old file
        $oldPath = './uploads/' . $existing['filename'];
        if (file_exists($oldPath)) {
            unlink($oldPath);
        }
    }


    $titleEscaped = mysqli_real_escape_string($conn, $title);
    $sql = "UPDATE images SET title='$titleEscaped', filename='$filename' WHERE id=$id";

    if ($conn->query($sql)) {
        echo json_encode([
            'success' => true,
            'message' => 'Image updated successfully.',
            'filename' => $filename
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
    }
    exit;
}
if ($action == 'delete') {

    $id = (int) ($_POST['id'] ?? 0);

    if (!$id) {
        echo json_encode(['success' => false, 'message' => 'Invalid ID.']);
        exit;
    }


    $result = $conn->query("SELECT filename FROM images WHERE id=$id");

    if (!$result || $result->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Record not found.']);
        exit;
    }

    $row = $result->fetch_assoc();
    $filePath = './uploads/' . $row['filename'];

    if ($conn->query("DELETE FROM images WHERE id=$id")) {
        if (file_exists($filePath)) {
            unlink($filePath); // Delete the physical .webp file
        }
        echo json_encode(['success' => true, 'message' => 'Image deleted successfully.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
    }
    exit;
}

// If no action matched
echo json_encode(['success' => false, 'message' => 'Invalid action: ' . $action]);
exit;

// CREATE TABLE images (
//     id INT AUTO_INCREMENT PRIMARY KEY,
//     title VARCHAR(255) NOT NULL,
//     filename VARCHAR(255) NOT NULL,
//     created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
// );
?>