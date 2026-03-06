<?php
$localhost = "localhost";
$username = "root";
$password = "";
$dbname = "ajax_demo";

$conn = new mysqli($localhost, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection Failed");
}
?>