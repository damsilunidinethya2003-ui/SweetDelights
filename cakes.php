<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cakes Collection | Sweet Delights</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body class="dark-theme cake-page">

    <nav class="main-nav">
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="cakes.php" class="active">Cakes</a>
            <a href="about.php">Our Story</a>
            <a href="feedback.html">Feedback</a>
            <a href="cart.html">
                <i class="fas fa-shopping-cart"></i> Cart 
                <span id="cart-count" style="background:#d63384; color:white; padding:2px 6px; border-radius:50%; font-size:0.8rem;">0</span>
            </a>
            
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

    <header class="cake-hero fade-in">
        <div class="hero-content">
            <h1>Signature Cakes</h1>
            <p>Explore our 20 unique handcrafted masterpieces.</p>
        </div>
    </header>

     <section class="container">
        <div class="product-grid">
            
            <div class="cake-card fade-in">
                <div class="cake-img-container">
                    <img src="royalFloral.jpg" alt="Royal Floral">
                    <div class="overlay"><button class="add-to-cart" onclick="addToCart('Royal Floral', 8500)">Add to Cart</button></div>
                </div>
                <div class="cake-info">
                    <h3>Royal Floral</h3>
                    <p class="price">Rs. 8,500</p>
                </div>
            </div>

            <div class="cake-card fade-in">
                <div class="cake-img-container">
                    <img src="Chocolate Truffle.jpg" alt="Chocolate Truffle">
                    <div class="overlay"><button class="add-to-cart" onclick="addToCart('Chocolate Truffle', 4200)">Add to Cart</button></div>
                </div>
                <div class="cake-info">
                    <h3>Chocolate Truffle</h3>
                    <p class="price">Rs. 4,200</p>
                </div>
            </div>

            <div class="cake-card fade-in">
                <div class="cake-img-container">
                    <img src="velvetcup.jpg" alt="Velvet Cupcakes">
                    <div class="overlay"><button class="add-to-cart" onclick="addToCart('Velvet Cupcakes', 1800)">Add to Cart</button></div>
                </div>
                <div class="cake-info">
                    <h3>Velvet Cupcakes</h3>
                    <p class="price">Rs. 1,800</p>
                </div>
            </div>

            <div class="cake-card fade-in">
                <div class="cake-img-container">
                    <img src="golden.jpg" alt="Golden Marble">
                    <div class="overlay"><button class="add-to-cart" onclick="addToCart('Golden Marble', 6000)">Add to Cart</button></div>
                </div>
                <div class="cake-info">
                    <h3>Golden Marble</h3>
                    <p class="price">Rs. 6,000</p>
                </div>
            </div>

            <div class="cake-card fade-in">
                <div class="cake-img-container">
                    <img src="Crimson Velvet.jpg" alt="Crimson Velvet">
                    <div class="overlay"><button class="add-to-cart" onclick="addToCart('Crimson Velvet', 4500)">Add to Cart</button></div>
                </div>
                <div class="cake-info">
                    <h3>Crimson Velvet</h3>
                    <p class="price">Rs. 4,500</p>
                </div>
            </div>

            <div class="cake-card fade-in">
                <div class="cake-img-container">
                    <img src="vanilla_dream.jpg" alt="Vanilla Bean Dream">
                    <div class="overlay"><button class="add-to-cart" onclick="addToCart('Vanilla Bean Dream', 3800)">Add to Cart</button></div>
                </div>
                <div class="cake-info">
                    <h3>Vanilla Bean Dream</h3>
                    <p class="price">Rs. 3,800</p>
                </div>
            </div>

            <div class="cake-card fade-in">
                <div class="cake-img-container">
                    <img src="strawberry_bliss.jpg" alt="Strawberry Bliss">
                    <div class="overlay"><button class="add-to-cart" onclick="addToCart('Strawberry Bliss', 4000)">Add to Cart</button></div>
                </div>
                <div class="cake-info">
                    <h3>Strawberry Bliss</h3>
                    <p class="price">Rs. 4,000</p>
                </div>
            </div>

            <div class="cake-card fade-in">
                <div class="cake-img-container">
                    <img src="lemon_zest.jpg" alt="Lemon Zest Gateau">
                    <div class="overlay"><button class="add-to-cart" onclick="addToCart('Lemon Zest Gateau', 3500)">Add to Cart</button></div>
                </div>
                <div class="cake-info">
                    <h3>Lemon Zest Gateau</h3>
                    <p class="price">Rs. 3,500</p>
                </div>
            </div>

            <div class="cake-card fade-in">
                <div class="cake-img-container">
                    <img src="coffee_opera.jpg" alt="Coffee Opera">
                    <div class="overlay"><button class="add-to-cart" onclick="addToCart('Coffee Opera', 5200)">Add to Cart</button></div>
                </div>
                <div class="cake-info">
                    <h3>Coffee Opera</h3>
                    <p class="price">Rs. 5,200</p>
                </div>
            </div>

            <div class="cake-card fade-in">
                <div class="cake-img-container">
                    <img src="hazelnut_praline.jpg" alt="Hazelnut Praline">
                    <div class="overlay"><button class="add-to-cart" onclick="addToCart('Hazelnut Praline', 5800)">Add to Cart</button></div>
                </div>
                <div class="cake-info">
                    <h3>Hazelnut Praline</h3>
                    <p class="price">Rs. 5,800</p>
                </div>
            </div>

            <div class="cake-card fade-in">
                <div class="cake-img-container">
                    <img src="blueberry_cheesecake.jpg" alt="Blueberry Luxe">
                    <div class="overlay"><button class="add-to-cart" onclick="addToCart('Blueberry Luxe', 4800)">Add to Cart</button></div>
                </div>
                <div class="cake-info">
                    <h3>Blueberry Luxe</h3>
                    <p class="price">Rs. 4,800</p>
                </div>
            </div>

            <div class="cake-card fade-in">
                <div class="cake-img-container">
                    <img src="matcha_zen.jpg" alt="Matcha Zen">
                    <div class="overlay"><button class="add-to-cart" onclick="addToCart('Matcha Zen', 4600)">Add to Cart</button></div>
                </div>
                <div class="cake-info">
                    <h3>Matcha Zen</h3>
                    <p class="price">Rs. 4,600</p>
                </div>
            </div>

            <div class="cake-card fade-in">
                <div class="cake-img-container">
                    <img src="white_forest.jpg" alt="White Forest Silk">
                    <div class="overlay"><button class="add-to-cart" onclick="addToCart('White Forest Silk', 4100)">Add to Cart</button></div>
                </div>
                <div class="cake-info">
                    <h3>White Forest Silk</h3>
                    <p class="price">Rs. 4,100</p>
                </div>
            </div>

            <div class="cake-card fade-in">
                <div class="cake-img-container">
                    <img src="dark_knight.jpg" alt="The Dark Knight">
                    <div class="overlay"><button class="add-to-cart" onclick="addToCart('The Dark Knight', 4900)">Add to Cart</button></div>
                </div>
                <div class="cake-info">
                    <h3>The Dark Knight</h3>
                    <p class="price">Rs. 4,900</p>
                </div>
            </div>

            <div class="cake-card fade-in">
                <div class="cake-img-container">
                    <img src="rainbow_fantasy.jpg" alt="Rainbow Fantasy">
                    <div class="overlay"><button class="add-to-cart" onclick="addToCart('Rainbow Fantasy', 5500)">Add to Cart</button></div>
                </div>
                <div class="cake-info">
                    <h3>Rainbow Fantasy</h3>
                    <p class="price">Rs. 5,500</p>
                </div>
            </div>

            <div class="cake-card fade-in">
                <div class="cake-img-container">
                    <img src="caramel_crunch.jpg" alt="Salted Caramel Crunch">
                    <div class="overlay"><button class="add-to-cart" onclick="addToCart('Salted Caramel', 4400)">Add to Cart</button></div>
                </div>
                <div class="cake-info">
                    <h3>Salted Caramel</h3>
                    <p class="price">Rs. 4,400</p>
                </div>
            </div>

            <div class="cake-card fade-in">
                <div class="cake-img-container">
                    <img src="pistachio_rose.jpg" alt="Pistachio Rose">
                    <div class="overlay"><button class="add-to-cart" onclick="addToCart('Pistachio Rose', 6200)">Add to Cart</button></div>
                </div>
                <div class="cake-info">
                    <h3>Pistachio Rose</h3>
                    <p class="price">Rs. 6,200</p>
                </div>
            </div>

            <div class="cake-card fade-in">
                <div class="cake-img-container">
                    <img src="mango_tango.jpg" alt="Mango Tango">
                    <div class="overlay"><button class="add-to-cart" onclick="addToCart('Mango Tango', 3900)">Add to Cart</button></div>
                </div>
                <div class="cake-info">
                    <h3>Mango Tango</h3>
                    <p class="price">Rs. 3,900</p>
                </div>
            </div>

            <div class="cake-card fade-in">
                <div class="cake-img-container">
                    <img src="tiramisu_classico.jpg" alt="Tiramisu Classico">
                    <div class="overlay"><button class="add-to-cart" onclick="addToCart('Tiramisu Classico', 5000)">Add to Cart</button></div>
                </div>
                <div class="cake-info">
                    <h3>Tiramisu Classico</h3>
                    <p class="price">Rs. 5,000</p>
                </div>
            </div>

            <div class="cake-card fade-in">
                <div class="cake-img-container">
                    <img src="black_magic.jpg" alt="Black Magic">
                    <div class="overlay"><button class="add-to-cart" onclick="addToCart('Black Magic', 4700)">Add to Cart</button></div>
                </div>
                <div class="cake-info">
                    <h3>Black Magic</h3>
                    <p class="price">Rs. 4,700</p>
                </div>
            </div>

        </div>
    </section>

    <footer class="footer-luxury">
        <p>&copy; 2026 Sweet Delights Cake Shop</p>
    </footer>

    <script src="cart.js"></script>
    <script>
        // Smooth appearance animation
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) entry.target.classList.add('visible');
            });
        }, { threshold: 0.1 });
        document.querySelectorAll('.fade-in').forEach(el => observer.observe(el));
    </script>
</body>
</html>