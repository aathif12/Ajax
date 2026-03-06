<?php
include "Connection/conn.php";

$action = $_POST['action'] ?? '';

if ($action == 'save') {
    $name = mysqli_real_escape_string($conn, trim($_POST['name'] ?? ''));
    $email = mysqli_real_escape_string($conn, trim($_POST['email'] ?? ''));
    $phone = mysqli_real_escape_string($conn, trim($_POST['phone'] ?? ''));

    if (empty($name) || empty($email) || empty($phone)) {
        echo "All fields are required";
        exit;
    }

    $sql = "INSERT INTO users(name,email,phone) VALUES('$name','$email','$phone')";

    if ($conn->query($sql)) {
        echo "Data inserted successfully";
    } else {
        echo "Error: " . $conn->error;
    }
}

if ($action == "fetch") {
    header('Content-Type: application/json');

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