<?php
$host = "localhost";
$username = "it67040233118";
$password = "S4D9R0I1";
$db = "it67040233118";

$conn = new mysqli($host, $username, $password, $db);
if ($conn->connect_error) {
die(json_encode([
"status" => 500,
"message" => "Database connection failed"
]));
}
?>