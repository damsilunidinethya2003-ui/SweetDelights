<?php
session_start();

// 1. Database connection settings
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sweet_delights_db";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2. Process login when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = mysqli_real_escape_string($conn, $_POST['password']);

    // Query to find the customer
    $sql = "SELECT id, fullname FROM customers WHERE email = '$email' AND password = '$pass'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        // Save user info to Session
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['user_name'] = $row['fullname'];
        $_SESSION['logged_in'] = true;

        // Success Alert and Redirect
        echo "<script>
                alert('Login successful! Welcome back, " . $row['fullname'] . "');
                window.location.href = 'index.php';
              </script>";
    } else {
        // Error Alert and Redirect back to login
        echo "<script>
                alert('Invalid Email or Password. Please try again.');
                window.location.href = 'login.html';
              </script>";
    }
} else {
    // If someone tries to access login.php directly without posting
    header("Location: login.html");
}

$conn->close();
?>