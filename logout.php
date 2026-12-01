<?php
session_start();
session_destroy(); // Throw away the "ID card"
header("Location: index.php"); // Send them back to the home page

// Redirect to login page
header("Location: index.html");
exit();
?>