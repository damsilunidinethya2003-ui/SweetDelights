<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Story | Sweet Delights</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body class="dark-theme about-page">

    <nav class="main-nav">
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="cakes.html">Cakes</a>
            <a href="about.php" class="active">Our Story</a>
            <a href="feedback.html">Feedback</a>
            <a href="cart.html">Cart</a>
            
            <?php if(isset($_SESSION['logged_in'])): ?>
                <span class="user-greet" style="color: #d63384; margin-left: 20px;">
                    <i class="fas fa-user-check"></i> Hi, <?php echo $_SESSION['user_name']; ?>!
                </span>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.html">Login</a>
            <?php endif; ?>
        </div>
    </nav>

    <header class="about-hero fade-in">
        <div class="hero-content">
            <span class="sub-title">ESTABLISHED 2025</span>
            <h1>Crafting Sweet Memories</h1>
            <p>Your journey with Sweet Delights began with a passion for perfection and a whisk in a small kitchen.</p>
        </div>
    </header>

    <section class="container about-flex fade-in">
        <div class="about-text">
            <h2 class="section-title">The Heritage of the Oven</h2>
            <p>What began as a small-batch sanctuary has evolved into a premier luxury cake shop. We combine traditional fermentation with modern cake physics to create the perfect crumb.</p>
            <div class="stats-grid">
                <div class="stat-item">
                    <h3>100%</h3>
                    <p>Organic Ingredients</p>
                </div>
                <div class="stat-item">
                    <h3>24h</h3>
                    <p>Fresh Delivery</p>
                </div>
            </div>
        </div>
        <div class="about-visual">
            <div class="img-stack">
                <img src="bakingProcess.jpg" width="800px" height="400px" alt="Baking Process" class="floating-img">
                <div class="img-border-box"></div>
            </div>
        </div>
    </section>

    <section class="bakers-section fade-in">
        <div class="container">
            <h2 class="center-title">The Hands Behind the Craft</h2>
            <div class="baker-grid">
                <div class="baker-card">
                    <img src="Clara.jpg" alt="Clara Montgomery">
                    <div class="baker-info">
                        <h3>Clara Montgomery</h3>
                        <p class="role">Founder & Head Designer</p>
                    </div>
                </div>
                <div class="baker-card">
                    <img src="julian.jpg" alt="Julian Veron">
                    <div class="baker-info">
                        <h3>Julian Veron</h3>
                        <p class="role">Head of Bread & Crust</p>
                    </div>
                </div>
                <div class="baker-card">
                    <img src="elina.jpg" alt="Elena Rossi">
                    <div class="baker-info">
                        <h3>Elena Rossi</h3>
                        <p class="role">Lead Cake Artist</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="gallery-section fade-in">
        <div class="container">
            <h2 class="section-title">Signature Creations</h2>
            <div class="gallery-mosaic">
                <div class="mosaic-item large"><img src="wedding.jpg" alt="Cake 1"></div>
                <div class="mosaic-item"><img src="birthday.jpg" alt="Cake 2"></div>
                <div class="mosaic-item"><img src="cup.jpg" alt="Cake 3"></div>
                <div class="mosaic-item"><img src="paper.jpg" alt="Cake 4"></div>
                <div class="mosaic-item"><img src="choco.jpg" alt="Cake 5"></div>
            </div>
        </div>
    </section>

    <footer class="footer-luxury">
        <div class="container">
            <p>&copy; 2026 Sweet Delights Cake Shop | Handcrafted Excellence</p>
        </div>
    </footer>

    <script>
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.fade-in').forEach(section => observer.observe(section));
    </script>
</body>
</html>