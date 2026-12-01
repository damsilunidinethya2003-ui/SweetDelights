<?php
$conn = new mysqli("localhost", "root", "", "sweet_delights_db");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $message = $conn->real_escape_string($_POST['message']);

    $sql = "INSERT INTO feedback (user_name, user_email, message) VALUES ('$name', '$email', '$message')";

    if ($conn->query($sql)) {
        echo "<script>alert('Feedback sent successfully!'); window.location.href='feedback.php';</script>";
    }
}
$conn->close();
?>