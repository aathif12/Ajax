<?php
$localhost = "localhost";
$username = "root";
$password = "";
$dbname = "ajax_demo";

$conn = new mysqli($localhost, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection Failed");
}

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$sql = "INSERT INTO users(name,email,phone) VALUES('$name','$email','$phone')";

if ($conn->query($sql)) {
    echo "Data inserted successfully";
} else {
    echo "Error";
}

$conn->close();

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