<?php
session_start();

// Database Configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sweet_delights_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Protect against SQL injection
    $type = mysqli_real_escape_string($conn, $_POST['cake_type']);
    $flavor = mysqli_real_escape_string($conn, $_POST['flavor']);
    $msg = mysqli_real_escape_string($conn, $_POST['message']);
    
    // Use session name if available, otherwise "Guest"
    $customer_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : "Guest";

    // Insert into the cake_orders table shown in your database structure
    $sql = "INSERT INTO cake_orders (customer_name, cake_type, flavor, message) 
            VALUES ('$customer_name', '$type', '$flavor', '$msg')";

    if ($conn->query($sql) === TRUE) {
        // Redirect back to the HTML page with a success flag
        header("Location: order.html?status=success");
    } else {
        header("Location: order.html?status=error");
    }
    exit();
}

$conn->close();
?>