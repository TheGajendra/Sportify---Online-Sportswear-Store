<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Sportswear Store</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <!-- Navigation Bar -->
    <header>
        <nav>
            <ul>
                <li><a href="#home">Home</a></li>
                <li><a href="#categories">Products</a></li>
                <li><a href="about.html">About Us</a></li>
                <li><a href="contact.html">Contact</a></li>
                <li>
                <li><a href="#cart" id="cart-link">Cart (0)</a></li> 

                <?php if (isset($_SESSION['user'])): ?>
                    <li><a href="#"><?php echo htmlspecialchars($_SESSION['user']); ?></a></li>
                    <li><a href="logout.php" style="color:white;">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <!-- Home Page Section with Background Image -->
    <section id="home">
        <div class="home-text">
            <h1>Welcome to Our Sportswear Store</h1>
            <p>Explore the best sportswear collection</p>
            <a href="#categories" class="btn">Shop Now</a>
        </div>
    </section>
    <section id="intro-before-categories">
        <div class="intro-text">
            <h2 class="unique-font">Step Into Style with Our Premium Sportswear</h2>
        </div>
        <div class="intro-image">
            <img src="sportswear.jpg" alt="Premium Sportswear">
        </div>
    </section>

    <!-- Categories Section -->
    <section id="categories">
        <h2>Browse Categories</h2>
        <div class="category-grid">
            <div class="category-item" data-category="man">
                <img src="man.jpg" alt="Man's Sportswear">
                <h3>Men</h3>
            </div>
            <div class="category-item" data-category="women">
                <img src="woman.jpg" alt="Women's Sportswear">
                <h3>Women</h3>
            </div>
            <div class="category-item" data-category="kids">
                <img src="kids.jpg" alt="Kids' Sportswear">
                <h3>Kids</h3>
            </div>
        </div>
    </section>

    <!-- Product Section (Initially hidden) -->
    <section id="products" class="hidden">
        <h2 id="product-title"></h2>
        <div class="product-grid" id="product-list"></div>
    </section>
    <div id="cart-modal" class="cart-modal">
        <div class="cart-modal-content">
            <span class="close-btn">&times;</span>
            <h2>Your Shopping Cart</h2>
            <div id="cart-list"></div>
            <p>Total: $<span id="cart-total">0.00</span></p>
            <button class="btn" id="checkout-button">Checkout</button>
        </div>
    </div>
    <section id="intro-after-categories">
        <div class="intro-image">
            <img src="sportswear1.jpg" alt="Top Sportswear Collection">
        </div>
        <div class="intro-text">
            <h2 class="unique-font">Unleash Your Potential with Top-Quality Sportswear</h2>
        </div>
    </section>

    <!-- Footer -->
   <!-- Footer -->
<footer>
    <div class="footer-container">
        <!-- Footer Top Section (Quick Links & Contact Info) -->
        <div class="footer-top">
            <div class="footer-column">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="#home">Home</a></li>
                    <li><a href="#categories">Products</a></li>
                    <li><a href="about.html">About Us</a></li>
                    <li><a href="#">Contact</a></li>
                    
                </ul>
            </div>

            <div class="footer-column">
                <h3>Contact Us</h3>
                <p>Email: support@sportswearstore.com</p>
                <p>Phone: +123 456 7890</p>
                <p>Address: 123 Sporty Avenue, City, Country</p>
            </div>

            <div class="footer-column">
                <h3>Follow Us</h3>
                <div class="social-icons">
                    <a href="#" class="social-icon"><img src="facebook.png" alt="Facebook"></a>
                    <a href="#" class="social-icon"><img src="twitter.png" alt="Twitter"></a>
                    <a href="#" class="social-icon"><img src="insta.jpg" alt="Instagram"></a>
                    <a href="#" class="social-icon"><img src="youtube.png" alt="YouTube"></a>
                </div>
            </div>
        </div>

        <!-- Footer Bottom Section (Copyright & Design Credits) -->
        <div class="footer-bottom">
            <p>&copy; 2025 Online Sportswear Store. All Rights Reserved.</p>
            <p>Designed with ❤️ by POOJA</p>
        </div>
    </div>
</footer>


    <script src="script.js"></script>
</body>
</html>
