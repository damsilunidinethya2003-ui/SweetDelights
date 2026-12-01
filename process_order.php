<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sweet_delights_db";

// 1. Connect to MySQL
$conn = new mysqli($servername, $username, $password);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2. Ensure Database exists
$conn->query("CREATE DATABASE IF NOT EXISTS $dbname");
$conn->select_db($dbname);

/**
 * 3. Ensure Table exists 
 * Note: Added 'customer_name' to match your database structure
 */
$tableSql = "CREATE TABLE IF NOT EXISTS cake_orders (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100),
    cake_type VARCHAR(50),
    flavor VARCHAR(50),
    message VARCHAR(100),
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if (!$conn->query($tableSql)) {
    die("Error creating table: " . $conn->error);
}

// 4. Handle the data insertion
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Sanitize Inputs for security
    $type = mysqli_real_escape_string($conn, $_POST['cake_type']);
    $flavor = mysqli_real_escape_string($conn, $_POST['flavor']);
    $msg = mysqli_real_escape_string($conn, $_POST['message']);
    
    // Identify the user
    $customer_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : "Guest";

    // Insert logic
    $sql = "INSERT INTO cake_orders (customer_name, cake_type, flavor, message) 
            VALUES ('$customer_name', '$type', '$flavor', '$msg')";

    if ($conn->query($sql) === TRUE) {
        // Option A: Visual Confirmation Page
        echo "<div style='text-align:center; margin-top:100px; font-family:sans-serif; background:#121212; color:white; height:100vh;'>";
        echo "<h1 style='color:#d63384;'>🍰 Order Placed Successfully!</h1>";
        echo "<p>Thank you, <b>$customer_name</b>. Your <b>$flavor $type</b> is being prepared.</p>";
        echo "<p>Message on cake: <i>$msg</i></p>";
        echo "<br><br>";
        echo "<a href='order.html' style='padding:12px 25px; background:#d63384; color:#fff; text-decoration:none; border-radius:5px;'>Back to Shop</a>";
        echo "</div>";
        
        /* Option B: If you prefer a silent redirect back to the form with a status, 
           uncomment the lines below and comment out the 'echo' lines above:
           
           header("Location: order.html?status=success");
           exit(); 
        */
    } else {
        echo "<div style='color:red;'>Error inserting data: " . $conn->error . "</div>";
    }
}

$conn->close();
?>