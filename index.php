
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>AutoMarket | Find Your Next Car</title>

    <link rel="stylesheet" href="assests/css/style.css">
</head>

<body>

    <!-- Navigation Bar -->
    <header>
        <nav class="navbar">
            <a href="index.php" class="logo">
                Auto<span>Market</span>
            </a>

            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="#cars">Browse Cars</a></li>
                <li><a href="#how-it-works">How It Works</a></li>
                <li><a href="#about">About Us</a></li>
            </ul>

            <div class="nav-buttons">
                <a href="login.php" class="login-btn">Login</a>
                <a href="register.php" class="register-btn">Sign Up</a>
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <p class="subtitle">YOUR TRUSTED CAR MARKETPLACE</p>

            <h1>Find the Car That <br>
                <span>Moves You.</span>
            </h1>

            <p class="hero-text">
                Discover quality cars advertised by individuals.
                Compare prices, explore vehicles and contact sellers directly.
            </p>

            <a href="#cars" class="primary-btn">
                Explore Cars
            </a>
        </div>
    </section>

    <!-- Search Section -->
    <section class="search-section">
        <h2>Find Your Perfect Car</h2>

        <form id="search-form" class="search-form">

            <input type="text"
                   id="brand-search"
                   placeholder="Enter car brand or model">

            <select id="price-search">
                <option value="">Any price</option>
                <option value="50000">Below GH₵50,000</option>
                <option value="100000">Below GH₵100,000</option>
                <option value="200000">Below GH₵200,000</option>
            </select>

            <button type="submit">Search Cars</button>

        </form>
    </section>

    <!-- Featured Cars -->
    <section class="cars-section" id="cars">

        <div class="section-heading">
            <div>
                <p class="subtitle">EXPLORE OUR MARKETPLACE</p>
                <h2>Featured Vehicles</h2>
            </div>

            <a href="cars.php" class="view-all">View All Cars →</a>
        </div>

        <div class="car-grid">

            <article class="car-card"
                     data-brand="toyota camry"
                     data-price="85000">

                <div class="car-photo car-one">
                    <span>Featured</span>
                </div>

                <div class="car-info">
                    <h3>Toyota Camry</h3>
                    <p>2018 • Automatic • Petrol</p>
                    <h3 class="price">GH₵85,000</h3>
                    <a href="car-details.php" class="contact-btn">
                        View Details
                    </a>
                </div>
            </article>

            <article class="car-card"
                     data-brand="mercedes benz c class"
                     data-price="150000">

                <div class="car-photo car-two">
                    <span>Featured</span>
                </div>

                <div class="car-info">
                    <h3>Mercedes-Benz C-Class</h3>
                    <p>2020 • Automatic • Petrol</p>
                    <h3 class="price">GH₵150,000</h3>
                    <a href="car-details.php" class="contact-btn">
                        View Details
                    </a>
                </div>
            </article>

            <article class="car-card"
                     data-brand="hyundai tucson"
                     data-price="110000">

                <div class="car-photo car-three">
                    <span>Featured</span>
                </div>

                <div class="car-info">
                    <h3>Hyundai Tucson</h3>
                    <p>2019 • Automatic • Petrol</p>
                    <h3 class="price">GH₵110,000</h3>
                    <a href="car-details.php" class="contact-btn">
                        View Details
                    </a>
                </div>
            </article>

        </div>

        <p id="no-results" class="no-results" hidden>
            No matching cars found.
        </p>

    </section>

    <!-- How It Works -->
    <section class="how-section" id="how-it-works">

        <p class="subtitle">SIMPLE AND CONVENIENT</p>
        <h2>How AutoMarket Works</h2>

        <div class="steps">

            <div class="step">
                <h3>01. Find a Car</h3>
                <p>Browse available vehicles and compare prices.</p>
            </div>

            <div class="step">
                <h3>02. Contact Seller</h3>
                <p>Contact the vehicle owner to ask questions and negotiate.</p>
            </div>

            <div class="step">
                <h3>03. Complete Your Deal</h3>
                <p>Arrange an inspection and complete the purchase directly.</p>
            </div>

        </div>
    </section>

    <!-- About Section -->
    <section class="about-section" id="about">
        <h2>About AutoMarket</h2>

        <p>
            AutoMarket connects people who want to sell their cars
            with people looking to buy vehicles. We make discovering
            and advertising cars simple and convenient.
        </p>
    </section>

    <!-- Footer -->
    <footer>
        <h2>AutoMarket</h2>

        <p>Find your next car. Connect with the right seller.</p>

        <p>&copy; 2026 AutoMarket. All rights reserved.</p>
    </footer>

    <script src="assets/js/script.js"></script>

</body>
</html>

