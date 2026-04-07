<?php
$conn = new mysqli("localhost", "root", "", "job_portal");

$name = $_POST['name'];
$email = $_POST['email'];
$message = $_POST['message'];

$conn->query("INSERT INTO contact (name,email,message) VALUES ('$name','$email','$message')");

echo "Message Sent!";
?>