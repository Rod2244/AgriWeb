<?php session_start();
include 'db.php';
// Check if the consumer is logged in.  It's good practice to do this check early.
if (isset($_SESSION['consumer_id']) && isset($_SESSION['email'])) {
    $loggedInEmail = $_SESSION['email'];
    $consumer_id = $_SESSION['consumer_id']; // Get the consumer ID
} else {
    // If the user is not logged in, you might want to set these to null
    $consumer_id = null; // Or some other default/error value.
}



// Initialize $profile_image to a default value in case the query fails or no image is found.

if ($consumer_id !== null) { // only attempt query if consumer_id is set
    $query = "SELECT profile_image FROM consumer WHERE consumer_id = ?";
    $stmt = $conn->prepare($query);
    if ($stmt) { // Check if prepare was successful
        $stmt->bind_param("i", $consumer_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result) { // Check if get_result was successful
            $consumer = $result->fetch_assoc();
            if ($consumer && isset($consumer['profile_image']) && !empty($consumer['profile_image'])) {
                $profile_image = $consumer['profile_image']; // Get the current image filename
            }
            $result->free_result(); //free memory associated with the result
        } else {
             error_log("Error getting result: " . $stmt->error);
        }
        $stmt->close();
    } else {
        error_log("Error preparing statement: " . $conn->error);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AgriByte: Look for Agri-Products and Shop Now!</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="product_style.css">
    <link rel="stylesheet" href="homepage.css">
    <link rel="stylesheet" href="./css/style.css">
    <style>
        /* Ensure the profile image is displayed correctly */
        #profile-pic {
            width: 50px;
            /* Adjust as needed */
            height: 50px;
            border-radius: 50%;
            /* Make it a circle */
            object-fit: cover;
            /* Maintain aspect ratio and fill container */
            cursor: pointer;
            /* Indicate it's clickable */
        }

        .dropdown-menu {
            position: absolute;
            top: 100%;
            right: 0;
            background-color: #fff;
            border: 1px solid rgba(0, 0, 0, .15);
            border-radius: .25rem;
            padding: .5rem 0;
            z-index: 1000;
            display: none;
            /* Initially hidden */
            min-width: 200px;
        }

        .dropdown-menu a {
            display: block;
            padding: .25rem 1.5rem;
            clear: both;
            font-weight: 400;
            color: #212529;
            text-align: inherit;
            white-space: nowrap;
            background-color: transparent;
            border: 0;
            text-decoration: none;
            /* Remove underline */
        }

        .dropdown-menu a:hover,
        .dropdown-menu a:focus {
            color: #fff;
            background-color: #007bff;
            /* Bootstrap's primary color for hover */
            text-decoration: none;
            /* Keep no underline on hover */
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="top-bar-container"> 
            <div class="top-left">
                <a href="SELLER CENTER.php">Seller Centre</a>
            </div>
            <div class="top-right">
                <?php if (isset($consumer_id)):  ?>
                    
                        <img src="<?php echo  $profile_image; ?>" alt='Account Profile Picture' id='profile-pic' onclick='toggleDropdown()' />
                    
                    <div class="dropdown-menu" id="dropdown">
                        <a href="consumer_profile.php"><i class="fas fa-user"></i> Edit Consumer Profile</a>
                        <a href="help.php"><i class="fas fa-question-circle"></i> Help</a>
                        <a href="index.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                    </div>
                <?php else: ?>
                    <a href="LOGIN.php">Login</a>
                    <a href="SIGNUP.php">Sign Up</a>
                    <img src="<?php echo $profile_image; ?>" alt="Account Profile Picture" id="profile-pic" onclick="toggleDropdown()" />
                    <div class="dropdown-menu" id="dropdown">
                        <a href="consumer_profile.php"><i class="fas fa-user"></i> Edit Consumer Profile</a>
                        <a href="help.php"><i class="fas fa-question-circle"></i> Help</a>
                        <a href="login.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="main-header">
            <div class="logo-container">
                <div class="logo-pic">
                    <a href="consumer_page.php"><img src="./images/Screenshot 2025-04-26 093917.png" alt="AgriByte Logo"></a>
                </div>
            </div>

            <div class="search-cart-wrapper">
                <div class="search-container">
                    <input type="text" placeholder="Search here">
                    <button class="search-btn">Search</button>
                </div>
                <div class="cart-container">
                    <a href="shopping_cart.php"><i class="fas fa-shopping-cart"></i></a>
                </div>
            </div>
        </div>
    </header>

    <div class="slideshow-menu-border">
        <section class="slideshow-container">
            <div class="slide active">
                <img src="./images/headerimg1.jpg" alt="Agriculture Picture">
            </div>
            <div class="slide">
                <img src="./images/headerimg2.jpg" alt="Farming">
            </div>
            <div class="slide">
                <img src="./images/headerimg3.jpg" alt="Field">
            </div>
            <div class="slide">
                <img src="./images/cash_crops.jpeg" alt="Cash Crops">
            </div>
            <div class="slide">
                <img src="./images/organic_products.jpeg" alt="Organic Products">
            </div>
        </section>

        

        
    </div>

    <main class="main-content-border">
        <div class="categories-grid">
            <div class="category-section">
                <div class="section-header">
                    <h2>Add to Cart</h2>
                    <a href="shopping_cart.php" class="see-more-btn">See More</a>
                </div>
                <div class="checkout-category">
                    <div class="checkout">
                        <img src="./category_cover_pics/grains_&_cereals.jpeg" alt="Image of various crops">
                        <p>Grains and Cereals</p>
                    </div>
                    <div class="checkout">
                        <img src="./category_cover_pics/herb&spices.jpeg" alt="Image of livestock and animal products">
                        <p>Herbs and Spices</p>
                    </div>
                    <div class="checkout">
                        <img src="./category_cover_pics/processed_foods.jpg" alt="Image of cash crops">
                        <p>Natural and Processed Products</p>
                    </div>
                    <div class="checkout">
                        <img src="./category_cover_pics/aquaculture.jpg" alt="Image of organic products">
                        <p>Aquaculture and Fisheries</p>
                    </div>
                </div>
            </div>

            <div class="category-section">
                <div class="section-header">
                    <h2>Featured Products</h2>
                    <a href="./html_files/featured_products.html" class="see-more-btn">See More</a>
                </div>
                <div class="featured-category">
                    <div class="featured">
                        <img src="./product_pics/tomatoes.jpeg" alt="Tomatoes">
                        <p>Tomatoes</p>
                        <p>₱500.00</p>
                    </div>
                    <div class="featured">
                        <img src="./product_pics/cornoil.jpg" alt="Corn Oil">
                        <p>Corn Oil</p>
                        <p>₱500.00</p>
                    </div>
                    <div class="featured">
                        <img src="./product_pics/tealeaves.jpg" alt="Tea Leaves">
                        <p>Tea Leaves</p>
                        <p>₱500.00</p>
                    </div>
                    <div class="featured">
                        <img src="./product_pics/ricecorn_seeds.jpg" alt="Rice/Corn Seeds">
                        <p>Rice/Corn Seeds</p>
                        <p>₱500.00</p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <div class="carousel-container">
        <div class="carousel-grid">
            <h2>Agri-Products Gallery</h2>
            <div class="carousel-top-images">
                <img src="./product_pics/basil.jpg" alt="Basil">
                <img src="./product_pics/cilantro.jpg" alt="Cilantro">
                <img src="./product_pics/quinoa.jpg" alt="Quinoa">
                <img src="./product_pics/millet.jpg" alt="Millet">
                <img src="./product_pics/greenbeans.jpg" alt="Green Beans">
                <img src="./product_pics/okra.jpeg" alt="Okra">
                <img src="./product_pics/starfruit.jpg" alt="Starfruit">
                <img src="./product_pics/guavas.jpg" alt="Guavas">
                <img src="./product_pics/sugarcane.jpg" alt="Sugarcane">
                <img src="./product_pics/tobacco.jpg" alt="Tobacco">
            </div>
            <div class="carousel-bottom-images">
                <img src="./product_pics/sunfloweroil.jpg" alt="Sunflower Oil">
                <img src="./product_pics/sesameoil.jpg" alt="Sesame Oil">
                <img src="./product_pics/cocopeat.jpg" alt="Cocopeat">
                <img src="./product_pics/seedlingtrays.jpg" alt="Seedling Trays">
                <img src="./product_pics/shellfish.jpg" alt="Shellfish">
                <img src="./product_pics/fishfeed.jpeg" alt="Fish Feed">
                <img src="./product_pics/pruningshears.jpeg" alt="Pruning Shears">
                <img src="./product_pics/wateringcan.jpg" alt="Watering Can">
                <img src="./product_pics/compostfertilizer.jpg" alt="Compost Fertilizer">
                <img src="./product_pics/muscovadosugar.jpg" alt="Muscovado Sugar">
            </div>
        </div>
    </div>
<?php 
    require_once('db.php');

    function get_products() {
        global $conn;
            $query = "SELECT product_id, product_name, price, image_url, description FROM product";
            $result = mysqli_query($conn, $query);
                if (!$result) {
                    die("Query failed: " . mysqli_error($conn)); // Handle query errors
                }
                $products = mysqli_fetch_all($result, MYSQLI_ASSOC);
                return $products;
    }

$products = get_products(); 
?>
  <div class="discover-products-container">
        <div class="discover-header">
          <h2>Discover and Buy Now!</h2>
        </div>
          <div class="discover-products-grid">
                <?php if (empty($products)): ?>
                    <p>No products available.</p>
                <?php else: ?>
                    <?php foreach ($products as $product): ?>
                        <div class="product-item">
                            <a href="consumer_product.php?product_id=<?php echo htmlspecialchars($product['product_id']); ?>">
                                <?php if (!empty($product['image_url'])): ?>
                                    <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['product_name']); ?>">
                                <?php else: ?>
                                    <img id="page-product" src="./product_pics/placeholder.jpg" alt="No Image" >
                                <?php endif; ?>
                                </a>
                                <p><?php echo htmlspecialchars($product['product_name']); ?></p>
                                <p>₱<?php echo htmlspecialchars(number_format($product['price'], 2)); ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
          </div>
   </div>

    

    <div class="promo-border">
        <div class="promo-content">
            <h2>Buy and Sell Agricultural Products Online on AgriByte Philippines</h2>
            <p>
                AgriByte is a trusted, user-friendly, and convenient way to buy and sell agricultural products online. As a digital marketplace built for Filipino farmers, agri-entrepreneurs, and consumers, AgriByte brings you the best selection of agricultural tools, seeds, fertilizers, livestock feeds, and more—all in one platform. Whether you're buying essential supplies for your farm or selling freshly harvested produce, AgriByte is your go-to online agri-market.
                <br>
                Join the growing community of AgriByte users today and start buying or selling agricultural goods with ease. With AgriByte Guarantee, we make sure you either get your item or your money back. Listing products is free—no hidden fees, no hassle. Experience modern farming the smart way with AgriByte!
            </p>
            <h2>Empowering Filipino Farmers and the Agricultural Community</h2>
            <p>
                AgriByte is dedicated to improving the lives of Filipino farmers by providing an accessible online marketplace for everything agriculture-related. From monthly deals and exclusive offers to delivery support and educational content, we aim to make online agri-shopping enjoyable and meaningful for everyone.
                <br>
                We offer a variety of tools to support both new and seasoned farmers. Whether you’re buying for a small backyard farm or managing large-scale operations, AgriByte is here to help you grow.
            </p>
            <h2>Experience Seamless Shopping at AgriByte</h2>
            <p>
                Shop with confidence on AgriByte! Compare prices, check seller ratings and reviews, and discover new farming innovations right at your fingertips. Find high-quality tools and supplies like:
                <ul>
                    <li>Organic and hybrid seeds</li>
                    <li>Fertilizers and soil enhancers</li>
                    <li>Pesticides</li>
                    <li>Farming tools and heavy equipment</li>
                    <li>Livestock and poultry feeds</li>
                    <li>Hydroponics and aquaponics kits</li>
                    <li>Gardening tools and supplies</li>
                    <li>Organic Products</li>
                </ul>
                <br>
                Got a great find? Share your favorite products with fellow farmers using social media sharing tools. The best part? Free shipping promos and flexible payment methods await you.
            </p>
            <h2>Don’t Miss Our Seasonal Sales and Farming Festivals</h2>
            <p>
                AgriByte makes online agri-shopping fun with AgriFest Deals during key planting and harvest seasons. Watch out for monthly flash sales, bundle offers, and seed starter packs at discounted prices. We also offer AgriByte New User Vouchers for first-time shoppers!
                <br>
                Whether it’s planting season or time to stock up on livestock supplies, you’ll always find something useful and affordable at AgriByte.
            </p>
            <h2>Want to Start Selling?</h2>
            <p>
                It’s easy with AgriByte! Upload your farm products or tools in under a minute. Reach thousands of potential buyers nationwide. Use the AgriByte Seller Center to manage your listings, track orders, chat with customers, and monitor performance. Promote your shop through our campaigns or share your listings on social media to gain more exposure.
            </p>
            <h2>Download the AgriByte App or Visit Our Website</h2>
            <p>
                Whether you're buying seeds for planting or selling organic produce, AgriByte is here to serve the Philippine agricultural community. Start shopping or selling on our website or through the AgriByte mobile app—available for download now.
            </p>
        </div>
    </div>

    <footer class="footer">
        <div class="logoname-container">
            <p class="web-name">AgriByte</p>
            <p class="reserved">&copy; All Rights Reserved | AgriByte 2025</p>
        </div>

        <div class="footer-links">
            <a href="./html_files/about.html">About</a>
            <a href="./html_files/terms.html">Terms of Service</a>
            <a href="./html_files/FAQs.html">FAQs</a>
        </div>

        <div class="social-links">
            <p>Follow Us:</p>
            <a href="https://agribyte_official.com.ph" target="_blank">AgriByteOfficialPage</a>
            <a href="https://facebook.com/agribyte_official" target="_blank">Facebook</a>
            <a href="https://instagram.com/agribyteofficial" target="_blank">Instagram</a>
            <a href="https://twitter.com/agribyteofficial" target="_blank">X</a>
            <a href="https://tiktok.com/@agribyteofficialtiktok" target="_blank">TikTok</a>
        </div>
    </footer>
    <script>
        function toggleDropdown() {
            const dropdown = document.getElementById("dropdown");
            dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
        }

        window.addEventListener("click", function (e) {
            const profilePic = document.getElementById("profile-pic");
            const dropdown = document.getElementById("dropdown");

            if (!profilePic.contains(e.target) && !dropdown.contains(e.target)) {
                dropdown.style.display = "none";
            }
        });     
    </script>

    <script src="./js_files/homepage_slideshow.js"></script>

</body>
</html>
