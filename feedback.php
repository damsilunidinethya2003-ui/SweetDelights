<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback | Sweet Delights</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body class="dark-theme feedback-page">

    <nav class="main-nav">
        <div class="logo">
            <i class="fas fa-birthday-cake"></i> Sweet Delights
        </div>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="cakes.php">Cakes</a>
            <a href="about.php">Our Story</a>
            <a href="feedback.php" class="active">Feedback</a>
            <a href="cart.php">Cart</a>
            <?php if(isset($_SESSION['user_name'])): ?>
                <span class="user-greet" style="color: #d63384; margin-left: 20px;">
                    <i class="fas fa-user-circle"></i> Hi, <?php echo $_SESSION['user_name']; ?>!
                </span>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.html">Login</a>
            <?php endif; ?>
        </div>
    </nav>

    <header class="feedback-hero fade-in">
        <div class="hero-content">
            <h1>Contact & Feedback</h1>
            <p>Help us make Sweet Delights your favorite destination.</p>
        </div>
    </header>

    <section class="container feedback-wrapper fade-in">
        <div class="feedback-info">
            <h2 class="section-title">Get in Touch</h2>
            <div class="shop-image-container">
                <img src="shop-interior.jpg" alt="Our Shop Interior" class="shop-img">
            </div>
            
            <div class="info-details">
                <div class="info-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <div>
                        <h4>Location</h4>
                        <p>123 Bakery Lane, Colombo, Sri Lanka</p>
                    </div>
                </div>
                
                <div class="info-item">
                    <i class="fas fa-phone-alt"></i>
                    <div>
                        <h4>Call Us</h4>
                        <p>+94 11 234 5678</p>
                    </div>
                </div>

                <div class="info-item">
                    <i class="fas fa-envelope"></i>
                    <div>
                        <h4>Email</h4>
                        <p>sweetdelights@gmail.com</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="feedback-form-card">
            <form action="process_feedback.php" method="POST" class="neat-form">
                <div class="input-group">
                    <label>Full Name</label>
                    <input type="text" name="name" placeholder="Your Name" 
                           value="<?php echo isset($_SESSION['user_name']) ? $_SESSION['user_name'] : ''; ?>" required>
                </div>
                
                <div class="input-group">
                    <label>Email Address</label>
                    <input type="email" name="email" placeholder="Your Email" required>
                </div>

                <div class="input-group">
                    <label>How was your experience?</label>
                    <textarea name="message" placeholder="Write your feedback here..." rows="5" required></textarea>
                </div>

                <button type="submit" class="submit-btn">
                    <span>Send Feedback</span>
                    <i class="fas fa-paper-plane"></i>
                </button>
            </form>
        </div>
    </section>

    <footer class="footer-luxury">
        <p>&copy; 2026 Sweet Delights Cake Shop | Handcrafted Excellence</p>
    </footer>

    <script>
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) entry.target.classList.add('visible');
            });
        }, { threshold: 0.1 });
        document.querySelectorAll('.fade-in').forEach(el => observer.observe(el));
    </script>
</body>
</html>