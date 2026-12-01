<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sweet_delights_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form was actually submitted via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = mysqli_real_escape_string($conn, $_POST['password']);

    // Check if email already exists
    $checkEmail = "SELECT * FROM customers WHERE email='$email'";
    $result = $conn->query($checkEmail);

    if ($result->num_rows > 0) {
        echo "<script>alert('Email already registered!'); window.location.href='register.html';</script>";
    } else {
        // Insert new customer
        $sql = "INSERT INTO customers (fullname, email, password) VALUES ('$fullname', '$email', '$pass')";

        if ($conn->query($sql) === TRUE) {
            echo "<script>
                    alert('Registration successful! Please login.');
                    window.location.href = 'login.html';
                  </script>";
        } else {
            echo "Error: " . $conn->error;
        }
    }
} else {
    // If someone tries to visit register.php directly, send them to the form
    header("Location: register.html");
    exit();
}

$conn->close();
?>