<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Add To Cart Products Now!</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" />
  <style>
        body {
      margin: 0;
      background-color: rgb(240, 237, 237);
      font-family: 'Poppins', sans-serif !important;
    }

    nav {
      background-color: #8BC34A;
      padding: 1rem;
    }

    .navbar-brand {
      font-size: 1.5rem;
      text-align: center;
      font-weight: bold;
      color: white;
    }

    .navbar-nav .nav-link {
      color: white;
      margin-right: 20px;
    }

    .navbar-nav .nav-link:hover {
      color: rgba(115, 114, 114, 0.437);
    }

.custom-btn {
  color: #4CAF50;
  border: 2px solid #4CAF50;
  background-color: transparent;
  transition: background-color 0.3s, color 0.3s;
}

.custom-btn:hover {
  background-color: #45A049; 
  color: white;
}

.card-img-top {
  width: 100%;
  height: 300px;
  object-fit: cover;
}

.footer {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  padding: 20px;
  background-color: #222;
  color: black;
  flex-wrap: wrap;
  border-top: 5px solid green;
  margin-left: calc(-50vw + 50%); 
  margin-right: calc(-50vw + 50%); 
  margin-bottom: calc(-50vw + 50%); 
}

.logoname-container {
  font-size: 1.5rem; 
  font-weight: bold;
  color: #F4FFC3;
}

.web-name {
  font-size: 1.5rem;
  font-weight: bold;
  color: #F4FFC3;
}

.reserved {
  font-size: 0.8rem;
  color: white;
}

.footer div {
  flex: 1;
  min-width: 250px;
  padding: 10px;
}

.footer-links, .social-links {
  display: flex;
  flex-direction: column;
}

.footer-links a, .social-links a {
  color: #F4FFC3;
  text-decoration: none;
  margin-bottom: 8px;
  font-size: 1rem;
  transition: color 0.3s ease, transform 0.2s ease;
}

.footer-links a:hover, .social-links a:hover {
  color: #F4FFC3;
  transform: translateX(5px);
}

.social-links p {
  font-size: 1.2rem;
  font-weight: bold;
  color: #F4FFC3;
  margin-bottom: 10px;
  border-bottom: 2px solid green;
  display: inline-block;
  padding-bottom: 5px;
}

footer {
  background-color: #4CAF50;
  color: white;
  padding: 20px 0;
  text-align: center;
  margin-top: 40px;
}

footer p {
  font-size: 1rem;
}

footer a {
  color: #809D3C;
  text-decoration: none;
  font-weight: bold;
}

footer a:hover {
  text-decoration: none;
}
</style>
</head>

<body>
  <nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand d-flex align-items-center" href="#">
      <img src="../images/Screenshot 2025-04-26 093917.png" alt="AgriByte Logo" style="height: 40px;">
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" href="../homepage_final.html">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="../html_files/featured_products.html">Featured Products</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="../html_files/cart-about.html">About This Page</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

  <header class="container py-4">
    <h1 class="text-center"><strong>Add To Cart</strong></h1>
    <h6 class="text-center">Products by category for you to Checkout!</h6>
  </header>

  <section class="container my-5">
    <h2 class="mb-4">Grains and Cereals</h2>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="card h-100">
          <img src="../product_pics/corn.jpeg" class="card-img-top" alt="Corn">
          <div class="card-body">
            <h5 class="card-title">Corn</h5>
            <p class="card-text">High-quality organic corn harvested locally.</p>
            <p class="text-success fw-bold">₱150 per kg</p>
          </div>
          <div class="card-footer text-center">
            <a href="../html_files/shopping_cart.html" class="btn custom-btn" style="width: 200px;">Add To Cart</a>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card h-100">
          <img src="../product_pics/rice.jpeg" class="card-img-top" alt="Rice">
          <div class="card-body">
            <h5 class="card-title">Rice</h5>
            <p class="card-text">Premium brown rice freshly milled.</p>
            <p class="text-success fw-bold">₱70 per kg</p>
          </div>
          <div class="card-footer text-center">
            <a href="../html_files/shopping_cart.html" class="btn custom-btn" style="width: 200px;">Add To Cart</a>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card h-100">
          <img src="../product_pics/wheat.jpeg" class="card-img-top" alt="Wheat">
          <div class="card-body">
            <h5 class="card-title">Wheat</h5>
            <p class="card-text">Sustainably farmed wheat for baking and more.</p>
            <p class="text-success fw-bold">₱90 per kg</p>
          </div>
          <div class="card-footer text-center">
            <a href="../html_files/shopping_cart.html" class="btn custom-btn" style="width: 200px;">Add To Cart</a>
          </div>
        </div>
      </div>
    </div>

    <div class="text-center mt-4">
      <a href="../html_files/seemore-grains&cereals.html" class="btn btn-outline-success">See more</a>
    </div>
  </section>

  <section class="container my-5">
  <h2 class="mb-4">Herbs and Spices</h2>
  <div class="row g-4">
    <div class="col-md-4">
      <div class="card h-100">
        <img src="../product_pics/ginger.jpg" class="card-img-top" alt="Ginger">
        <div class="card-body">
          <h5 class="card-title">Ginger</h5>
          <p class="card-text">Fresh organic ginger for culinary and medicinal use.</p>
          <p class="text-success fw-bold">₱120 per kg</p>
        </div>
        <div class="card-footer text-center">
          <a href="../html_files/shopping_cart.html" class="btn custom-btn" style="width: 200px;">Add To Cart</a>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card h-100">
        <img src="../product_pics/basil.jpg" class="card-img-top" alt="Basil">
        <div class="card-body">
          <h5 class="card-title">Basil</h5>
          <p class="card-text">Aromatic fresh basil leaves for seasoning dishes.</p>
          <p class="text-success fw-bold">₱50 per bundle</p>
        </div>
        <div class="card-footer text-center">
          <a href="../html_files/shopping_cart.html" class="btn custom-btn" style="width: 200px;">Add To Cart</a>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card h-100">
        <img src="../product_pics/oregano.jpg" class="card-img-top" alt="Oregano">
        <div class="card-body">
          <h5 class="card-title">Oregano</h5>
          <p class="card-text">Locally grown oregano, great for flavor and health.</p>
          <p class="text-success fw-bold">₱60 per bundle</p>
        </div>
        <div class="card-footer text-center">
          <a href="../html_files/shopping_cart.html" class="btn custom-btn" style="width: 200px;">Add To Cart</a>
        </div>
      </div>
    </div>
  </div>

  <div class="text-center mt-4">
    <a href="../html_files/seemore-herbs&spices.html" class="btn btn-outline-success">See more</a>
  </div>
</section>

<section class="container my-5">
  <h2 class="mb-4">Fresh Fruits</h2>
  <div class="row g-4">
    <div class="col-md-4">
      <div class="card h-100">
        <img src="../product_pics/mangoes.jpg" class="card-img-top" alt="Mangoes">
        <div class="card-body">
          <h5 class="card-title">Mangoes</h5>
          <p class="card-text">Sweet and juicy ripe mangoes from local farms.</p>
          <p class="text-success fw-bold">₱100 per kg</p>
        </div>
        <div class="card-footer text-center">
          <a href="../html_files/shopping_cart.html" class="btn custom-btn" style="width: 200px;">Add To Cart</a>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card h-100">
        <img src="../product_pics/bananas.jpg" class="card-img-top" alt="Bananas">
        <div class="card-body">
          <h5 class="card-title">Bananas</h5>
          <p class="card-text">Fresh Lakatan bananas packed with nutrients.</p>
          <p class="text-success fw-bold">₱60 per kg</p>
        </div>
        <div class="card-footer text-center">
          <a href="../html_files/shopping_cart.html" class="btn custom-btn" style="width: 200px;">Add To Cart</a>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card h-100">
        <img src="../product_pics/papaya.jpg" class="card-img-top" alt="Papayas">
        <div class="card-body">
          <h5 class="card-title">Papayas</h5>
          <p class="card-text">Ripe and ready-to-eat papayas, rich in Vitamin C.</p>
          <p class="text-success fw-bold">₱70 per kg</p>
        </div>
        <div class="card-footer text-center">
          <a href="../html_files/shopping_cart.html" class="btn custom-btn" style="width: 200px;">Add To Cart</a>
        </div>
      </div>
    </div>
  </div>

  <div class="text-center mt-4">
    <a href="../html_files/seemore-fruits.html" class="btn btn-outline-success">See more</a>
  </div>
</section>

<section class="container my-5">
  <h2 class="mb-4">Fresh Vegetables</h2>
  <div class="row g-4">
    <div class="col-md-4">
      <div class="card h-100">
        <img src="../product_pics/tomatoes.jpeg" class="card-img-top" alt="Tomatoes">
        <div class="card-body">
          <h5 class="card-title">Tomatoes</h5>
          <p class="card-text">Juicy and flavorful—ideal for salads, sauces, and soups.</p>
          <p class="text-success fw-bold">₱50 per pack</p>
        </div>
        <div class="card-footer text-center">
          <a href="../html_files/shopping_cart.html" class="btn custom-btn" style="width: 200px;">Add To Cart</a>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card h-100">
        <img src="../product_pics/potatoes.jpeg" class="card-img-top" alt="Potatoes">
        <div class="card-body">
          <h5 class="card-title">Potatoes</h5>
          <p class="card-text">Versatile and starchy—perfect for fries, stews, and baking.</p>
          <p class="text-success fw-bold">₱30 per pack</p>
        </div>
        <div class="card-footer text-center">
          <a href="../html_files/shopping_cart.html" class="btn custom-btn" style="width: 200px;">Add To Cart</a>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card h-100">
        <img src="../product_pics/carrot.jpg" class="card-img-top" alt="Carrots">
        <div class="card-body">
          <h5 class="card-title">Carrots</h5>
          <p class="card-text">Crunchy and sweet—great for snacking, juicing, or cooking.</p>
          <p class="text-success fw-bold">₱40 per pack</p>
        </div>
        <div class="card-footer text-center">
          <a href="../html_files/shopping_cart.html" class="btn custom-btn" style="width: 200px;">Add To Cart</a>
        </div>
      </div>
    </div>
  </div>

  <div class="text-center mt-4">
    <a href="../html_files/seemore-vegetables.html" class="btn btn-outline-success">See more</a>
  </div>
</section>

  <section class="container my-5">
  <h2 class="mb-4">Natural and Processed Products</h2>
  <div class="row g-4">
    <div class="col-md-4">
      <div class="card h-100">
        <img src="../product_pics/honey.jpg" class="card-img-top" alt="Honey">
        <div class="card-body">
          <h5 class="card-title">Honey</h5>
          <p class="card-text">Pure, raw honey harvested from local beekeepers.</p>
          <p class="text-success fw-bold">₱250 per bottle</p>
        </div>
        <div class="card-footer text-center">
          <a href="../html_files/shopping_cart.html" class="btn custom-btn" style="width: 200px;">Add To Cart</a>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card h-100">
        <img src="../product_pics/brownsugar.jpg" class="card-img-top" alt="Brown Sugar">
        <div class="card-body">
          <h5 class="card-title">Brown Sugar</h5>
          <p class="card-text">Locally produced unrefined brown sugar.</p>
          <p class="text-success fw-bold">₱80 per kg</p>
        </div>
        <div class="card-footer text-center">
          <a href="../html_files/shopping_cart.html" class="btn custom-btn" style="width: 200px;">Add To Cart</a>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card h-100">
        <img src="../product_pics/muscovadosugar.jpg" class="card-img-top" alt="Muscovado Sugar">
        <div class="card-body">
          <h5 class="card-title">Muscovado Sugar</h5>
          <p class="card-text">Dark, rich muscovado sugar for baking and more.</p>
          <p class="text-success fw-bold">₱90 per kg</p>
        </div>
        <div class="card-footer text-center">
          <a href="../html_files/shopping_cart.html" class="btn custom-btn" style="width: 200px;">Add To Cart</a>
        </div>
      </div>
    </div>

  </div>

  <div class="text-center mt-4">
    <a href="../html_files/seemore-processedfoods.html" class="btn btn-outline-success">See more</a>
  </div>
</section>

<section class="container my-5">
  <h2 class="mb-4">Plantation Crops</h2>
  <div class="row g-4">
    <div class="col-md-4">
      <div class="card h-100">
        <img src="../product_pics/coffeebeans.jpg" class="card-img-top" alt="Coffee Beans">
        <div class="card-body">
          <h5 class="card-title">Coffee Beans</h5>
          <p class="card-text">Aromatic roasted coffee beans from local growers.</p>
          <p class="text-success fw-bold">₱300 per 250g</p>
        </div>
        <div class="card-footer text-center">
          <a href="../html_files/shopping_cart.html" class="btn custom-btn" style="width: 200px;">Add To Cart</a>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card h-100">
        <img src="../product_pics/cacaobeans.jpg" class="card-img-top" alt="Cacao Beans">
        <div class="card-body">
          <h5 class="card-title">Cacao Beans</h5>
          <p class="card-text">High-quality cacao beans perfect for chocolate making.</p>
          <p class="text-success fw-bold">₱280 per 250g</p>
        </div>
        <div class="card-footer text-center">
          <a href="../html_files/shopping_cart.html" class="btn custom-btn" style="width: 200px;">Add To Cart</a>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card h-100">
        <img src="../product_pics/tealeaves.jpg" class="card-img-top" alt="Tea Leaves">
        <div class="card-body">
          <h5 class="card-title">Tea Leaves</h5>
          <p class="card-text">Freshly dried tea leaves for a refreshing brew.</p>
          <p class="text-success fw-bold">₱150 per pack</p>
        </div>
        <div class="card-footer text-center">
          <a href="../html_files/shopping_cart.html" class="btn custom-btn" style="width: 200px;">Add To Cart</a>
        </div>
      </div>
    </div>
  </div>

  <div class="text-center mt-4">
    <a href="../html_files/seemore-plantationcrops.html" class="btn btn-outline-success">See more</a>
  </div>
</section>

<section class="container my-5">
  <h2 class="mb-4">Oils & Oil Products</h2>
  <div class="row g-4">
    <div class="col-md-4">
      <div class="card h-100">
        <img src="../product_pics/coconutoil.jpg" class="card-img-top" alt="Coconut Oil">
        <div class="card-body">
          <h5 class="card-title">Coconut Oil</h5>
          <p class="card-text">Cold-pressed virgin coconut oil for cooking and skincare.</p>
          <p class="text-success fw-bold">₱200 per bottle</p>
        </div>
        <div class="card-footer text-center">
          <a href="../html_files/shopping_cart.html" class="btn custom-btn" style="width: 200px;">Add To Cart</a>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card h-100">
        <img src="../product_pics/cornoil.jpg" class="card-img-top" alt="Corn Oil">
        <div class="card-body">
          <h5 class="card-title">Corn Oil</h5>
          <p class="card-text">Heart-healthy corn oil ideal for frying and baking.</p>
          <p class="text-success fw-bold">₱180 per bottle</p>
        </div>
        <div class="card-footer text-center">
          <a href="../html_files/shopping_cart.html" class="btn custom-btn" style="width: 200px;">Add To Cart</a>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card h-100">
        <img src="../product_pics/palmoil.jpg" class="card-img-top" alt="Palm Oil">
        <div class="card-body">
          <h5 class="card-title">Palm Oil</h5>
          <p class="card-text">Locally sourced palm oil for multipurpose use.</p>
          <p class="text-success fw-bold">₱160 per bottle</p>
        </div>
        <div class="card-footer text-center">
          <a href="../html_files/shopping_cart.html" class="btn custom-btn" style="width: 200px;">Add To Cart</a>
        </div>
      </div>
    </div>
  </div>

  <div class="text-center mt-4">
    <a href="../html_files/seemore-oilproducts.html" class="btn btn-outline-success">See more</a>
  </div>
</section>

<section class="container my-5">
  <h2 class="mb-4">Seeds & Planting Materials</h2>
  <div class="row g-4">
    <div class="col-md-4">
      <div class="card h-100">
        <img src="../product_pics/ricecorn_seeds.jpg" class="card-img-top" alt="Rice/Corn Seeds">
        <div class="card-body">
          <h5 class="card-title">Rice/Corn Seeds</h5>
          <p class="card-text">Certified high-yield seeds for better harvest.</p>
          <p class="text-success fw-bold">₱150 per pack</p>
        </div>
        <div class="card-footer text-center">
          <a href="../html_files/shopping_cart.html" class="btn custom-btn" style="width: 200px;">Add To Cart</a>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card h-100">
        <img src="../product_pics/organiccompost.jpeg" class="card-img-top" alt="Organic Compost">
        <div class="card-body">
          <h5 class="card-title">Organic Compost</h5>
          <p class="card-text">Eco-friendly compost to enrich your soil naturally.</p>
          <p class="text-success fw-bold">₱100 per bag</p>
        </div>
        <div class="card-footer text-center">
          <a href="../html_files/shopping_cart.html" class="btn custom-btn" style="width: 200px;">Add To Cart</a>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card h-100">
        <img src="../product_pics/vermicast.jpg" class="card-img-top" alt="Vermicast">
        <div class="card-body">
          <h5 class="card-title">Vermicast</h5>
          <p class="card-text">Organic fertilizer produced from worm castings.</p>
          <p class="text-success fw-bold">₱120 per bag</p>
        </div>
        <div class="card-footer text-center">
          <a href="../html_files/shopping_cart.html" class="btn custom-btn" style="width: 200px;">Add To Cart</a>
        </div>
      </div>
    </div>
  </div>

  <div class="text-center mt-4">
    <a href="../html_files/seemore-seeds.html" class="btn btn-outline-success">See more</a>
  </div>
</section>

  <section class="container my-5">
    <h2 class="mb-4">Fertilizers</h2>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="card h-100">
          <img src="../product_pics/organicfertilizer.jpg" class="card-img-top" alt="Organic Fertilizer">
          <div class="card-body">
            <h5 class="card-title">Organic Fertilizer</h5>
            <p class="card-text">100% organic fertilizer for plant growth.</p>
            <p class="text-success fw-bold">₱150 per kg</p>
          </div>
          <div class="card-footer text-center">
            <a href="../html_files/shopping_cart.html" class="btn custom-btn" style="width: 200px;">Add To Cart</a>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card h-100">
          <img src="../product_pics/npkfertilizer.jpg" class="card-img-top" alt="NPK Fertilizer">
          <div class="card-body">
            <h5 class="card-title">NPK Fertilizer</h5>
            <p class="card-text">Perfect balance of nutrients for healthy growth.</p>
            <p class="text-success fw-bold">₱120 per kg</p>
          </div>
          <div class="card-footer text-center">
           <a href="../html_files/shopping_cart.html" class="btn custom-btn" style="width: 200px;">Add To Cart</a>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card h-100">
          <img src="../product_pics/compostfertilizer.jpg" class="card-img-top" alt="Compost Fertilizer">
          <div class="card-body">
            <h5 class="card-title">Compost Fertilizer</h5>
            <p class="card-text">Natural compost to boost plant health and soil quality.</p>
            <p class="text-success fw-bold">₱100 per kg</p>
          </div>
          <div class="card-footer text-center">
           <a href="../html_files/shopping_cart.html" class="btn custom-btn" style="width: 200px;">Add To Cart</a>
          </div>
        </div>
      </div>
    </div>

    <div class="text-center mt-4">
      <a href="../html_files/seemore-fertilizers.html" class="btn btn-outline-success">See more</a>
    </div>
  </section>

  <section class="container my-5">
    <h2 class="mb-4">Tools</h2>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="card h-100">
          <img src="../product_pics/gardenshovels.jpeg" class="card-img-top" alt="Garden Shovel">
          <div class="card-body">
            <h5 class="card-title">Garden Shovel</h5>
            <p class="card-text">Heavy-duty garden shovel for planting and digging.</p>
            <p class="text-success fw-bold">₱300</p>
          </div>
          <div class="card-footer text-center">
            <a href="../html_files/shopping_cart.html" class="btn custom-btn" style="width: 200px;">Add To Cart</a>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card h-100">
          <img src="../product_pics/pruningshears.jpeg" class="card-img-top" alt="Pruning Shears">
          <div class="card-body">
            <h5 class="card-title">Pruning Shears</h5>
            <p class="card-text">For trimming and shaping plants and bushes.</p>
            <p class="text-success fw-bold">₱250</p>
          </div>
          <div class="card-footer text-center">
            <a href="../html_files/shopping_cart.html" class="btn custom-btn" style="width: 200px;">Add To Cart</a>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card h-100">
          <img src="../product_pics/wateringcan.jpg" class="card-img-top" alt="Watering Can">
          <div class="card-body">
            <h5 class="card-title">Watering Can</h5>
            <p class="card-text">Plastic watering can with an easy-to-hold handle.</p>
            <p class="text-success fw-bold">₱180</p>
          </div>
          <div class="card-footer text-center">
           <a href="../html_files/shopping_cart.html" class="btn custom-btn" style="width: 200px;">Add To Cart</a>
          </div>
        </div>
      </div>
    </div>

    <div class="text-center mt-4">
      <a href="../html_files/seemore-tools.html" class="btn btn-outline-success">See more</a>
    </div>
  </section>

  <section class="container my-5">
    <h2 class="mb-4">Aquaculture and Fisheries</h2>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="card h-100">
          <img src="../product_pics/fishfeed.jpeg" class="card-img-top" alt="Fish Feed">
          <div class="card-body">
            <h5 class="card-title">Fish Feed</h5>
            <p class="card-text">Nutritious feed for fish farming.</p>
            <p class="text-success fw-bold">₱200 per kg</p>
          </div>
          <div class="card-footer text-center">
            <a href="../html_files/shopping_cart.html" class="btn custom-btn" style="width: 200px;">Add To Cart</a>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card h-100">
          <img src="../product_pics/aquariumpump.jpg" class="card-img-top" alt="Aquarium Pump">
          <div class="card-body">
            <h5 class="card-title">Aquarium Pump</h5>
            <p class="card-text">High-quality pump for maintaining water flow in aquariums.</p>
            <p class="text-success fw-bold">₱850</p>
          </div>
          <div class="card-footer text-center">
           <a href="../html_files/shopping_cart.html" class="btn custom-btn" style="width: 200px;">Add To Cart</a>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card h-100">
          <img src="../product_pics/watertank.jpg" class="card-img-top" alt="Water Tank">
          <div class="card-body">
            <h5 class="card-title">Water Tank</h5>
            <p class="card-text">Durable water tank for aquaculture needs.</p>
            <p class="text-success fw-bold">₱1,500</p>
          </div>
          <div class="card-footer text-center">
            <a href="../html_files/shopping_cart.html" class="btn custom-btn" style="width: 200px;">Add To Cart</a>
          </div>
        </div>
      </div>
    </div>

    <div class="text-center mt-4">
      <a href="../html_files/seemore-aquaculture.html" class="btn btn-outline-success">See more</a>
    </div>
  </section>

  <footer class="footer">
  <div class="logoname-container">
    <p class="web-name">AgriByte</p>
    <p class="reserved">&copy; All Rights Reserved | AgriByte 2025</p>
  </div>

    <div class="footer-links">
      <a href="../html_files/about.html">About</a>
      <a href="../html_files/terms.html">Terms of Service</a>
      <a href="../html_files/FAQs.html">FAQs</a>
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

</body>
</html>
