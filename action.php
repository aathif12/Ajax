<?php
include "Connection/conn.php";

header('Content-Type: application/json');

$action = $_POST['action'] ?? '';

if ($action == 'save') {
    header('Content-Type: text/plain');

    $name = mysqli_real_escape_string($conn, trim($_POST['name'] ?? ''));
    $email = mysqli_real_escape_string($conn, trim($_POST['email'] ?? ''));
    $phone = mysqli_real_escape_string($conn, trim($_POST['phone'] ?? ''));

    if (empty($name) || empty($email) || empty($phone)) {
        echo "All fields are required";
        exit;
    }

    $sql = "INSERT INTO users(name,email,phone) VALUES('$name','$email','$phone')";
    if ($conn->query($sql)) {
        echo "User added successfully";
    } else {
        echo "Error: " . $conn->error;
    }
    exit;
}


if ($action == 'fetch') {
    $sql = "SELECT * FROM users ORDER BY id DESC";
    $result = $conn->query($sql);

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
    $name = mysqli_real_escape_string($conn, trim($_POST['name'] ?? ''));
    $email = mysqli_real_escape_string($conn, trim($_POST['email'] ?? ''));
    $phone = mysqli_real_escape_string($conn, trim($_POST['phone'] ?? ''));

    if (!$id || empty($name) || empty($email) || empty($phone)) {
        echo json_encode(['success' => false, 'message' => 'All fields are required']);
        exit;
    }

    $sql = "UPDATE users SET name='$name', email='$email', phone='$phone' WHERE id=$id";
    if ($conn->query($sql)) {
        echo json_encode(['success' => true, 'message' => 'Record updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => $conn->error]);
    }
    exit;
}
if ($action == 'delete') {
    $id = (int) ($_POST['id'] ?? 0);

    if (!$id) {
        echo json_encode(['success' => false, 'message' => 'Invalid ID']);
        exit;
    }

    $sql = "DELETE FROM users WHERE id=$id";
    if ($conn->query($sql)) {
        echo json_encode(['success' => true, 'message' => 'Record deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => $conn->error]);
    }
    exit;
}


// CREATE DATABASE ajax_demo;

// USE ajax_demo;

// CREATE TABLE users (
//     id INT AUTO_INCREMENT PRIMARY KEY,
//     name VARCHAR(100),
//     email VARCHAR(100),
//     phone int(20),
//     created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
// );
?>