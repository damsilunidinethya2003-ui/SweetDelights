<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home | Sweet Delights</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body class="dark-theme">

    <nav class="glass-nav">
        <div class="logo">
            <i class="fas fa-birthday-cake"></i> Sweet Delights
        </div>
        <div class="nav-links">
            <a href="index.php" class="active">Home</a>
            <a href="cakes.php">Cakes</a>
            <a href="about.html"> About Us</a>
            <a href="feedback.html"> Feedback</a>
            <a href="cart.php"><i class="fas fa-shopping-cart"></i> </a>
            <?php if(isset($_SESSION['user_name'])): ?>
                <span class="welcome-text">Hi, <?php echo $_SESSION['user_name']; ?>!</span>
                <a href="logout.php" class="logout-link">Logout</a>
            <?php else: ?>
                <a href="login.html">Login</a>
            <?php endif; ?>
        </div>
    </nav>

    <section class="hero-section fade-in">
        <div class="hero-content">
            <h1>Handcrafted Elegance</h1>
            <p>Welcome back, <span class="highlight"><?php echo $_SESSION['user_name'] ?? 'Guest'; ?></span>. Your next masterpiece is waiting.</p>
            <div class="hero-buttons">
                <a href="cakes.php" class="btn-primary">Explore Cakes</a>
                <a href="order.html" class="btn-secondary">Custom Order</a>
            </div>
        </div>
    </section>

    <script>
        window.onload = () => document.querySelector('.fade-in').classList.add('visible');
    </script>
</body>
</html>