<!DOCTYPE html>
<?php/*
session_start(); 
if (isset($_SESSION['consumer_id']) && isset($_SESSION['email'])) {
    $loggedInEmail = $_SESSION['email'];
} else {
    header("Location: login.php");
    exit();
}*/
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// 1. Include your database connection

?>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>AgriByte: Look for Agri-Products and Shop Now!</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="product_style.css">
  <link rel="stylesheet" href="homepage.css">
</head>

<body>
  <header class="header">
    <div class="top-bar-container">
      <div class="top-left">
        <a href="SELLER CENTER.php">Seller Centre</a>
        
      </div>
      <div class="top-right">
        <a href="help.php"><i class="fas fa-question-circle"></i> Help</a>
        <a href="login.php">Login</a>
        <a href="sign_up.php">Sign Up</a>
      </div>
    </div>
  
    <div class="main-header">
      <div class="logo-container">
        <div class="logo-pic">
          <img src="./images/Screenshot 2025-04-26 093917.png" alt="AgriByte Logo">
        </div>
      </div>
  
      <div class="search-cart-wrapper">
        <div class="search-container">
          <input type="text" placeholder="Search here">
          <button class="search-btn">Search</button>
        </div>
        <div class="cart-container">
          <a href="LOGIN.php"><i class="fas fa-shopping-cart"></i></a>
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

  <div class="slideshow-indicators">
    <span class="indicator active" onclick="currentSlide(1)"></span>
    <span class="indicator" onclick="currentSlide(2)"></span>
    <span class="indicator" onclick="currentSlide(3)"></span>
    <span class="indicator" onclick="currentSlide(4)"></span>
    <span class="indicator" onclick="currentSlide(5)"></span>
  </div>

  <div class="other_menus">
    <a href="./html_files/VOUCHER.html">Vouchers</a>
    <a href="./html_files/Deals.html">Deals</a>
    <a href="./html_files/FREE SHIPPING.html">Free Shipping</a>
    <a href="./html_files/Reward.html">Rewards</a>
  </div>
  </div>

<main class="main-content-border">
  <div class="categories-grid">
    <div class="category-section">
      <div class="section-header">
        <h2>Add to Cart</h2>
        <a href="./html_files/add-to-cart.html" class="see-more-btn">See More</a>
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
                            <a href="product-details.php?product_id=<?php echo htmlspecialchars($product['product_id']); ?>">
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
       

    <div style="text-align: center; margin-top: 2rem;">
      <a href="login.php" class="login-to-see-more">Login To See More</a>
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

  <script src="js/home_page.js"></script>
  <script>
document.addEventListener('DOMContentLoaded', () => {
  const addToCartButtons = document.querySelectorAll('.add-to-cart-btn');

  addToCartButtons.forEach(button => {
    button.addEventListener('click', (event) => {
      const productId = event.target.dataset.productId;
      // Implement your add to cart logic here.  This is client-side JS.
      // You'll likely want to send an AJAX request to your server
      // to add the product to the user's cart in the database/session.
      console.log(`Add product ${productId} to cart`);
      alert(`Product ${productId} added to cart! (Simulated)`);

      // You can add some visual feedback to the user, like:
      // 1. Changing the button text to "Added!"
      // 2. Briefly highlighting the button.
      event.target.textContent = "Added!";
      event.target.classList.add('added-to-cart'); // Add a CSS class
      setTimeout(() => {
        event.target.textContent = "Add to Cart"; // Change it back
        event.target.classList.remove('added-to-cart');
      }, 2000);
    });
  });
});
</script>

</body>
</html>


