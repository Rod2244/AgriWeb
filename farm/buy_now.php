<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <title>Agribyte: Buy Now</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #F2F5F1;
      color: #333;
      margin: 0;
      padding: 0;
    }

    .buy-now-container {
      max-width: 600px;
      margin: 60px auto;
      background-color: #fff;
      padding: 30px;
      border-radius: 16px;
      box-shadow: 0 0 10px rgba(0,0,0,0.08);
      border: 1px solid #d0e6d2;
    }

    .buy-now-container h2 {
      color: #3A7D44;
      margin-bottom: 20px;
      text-align: center;
    }

    .product-summary {
      display: flex;
      align-items: center;
      gap: 20px;
      margin-bottom: 20px;
    }

    .product-summary img {
      width: 100px;
      height: 100px;
      object-fit: cover;
      border-radius: 8px;
      border: 2px solid #A8D5BA;
    }

    .product-details h3 {
      margin: 0 0 8px;
      color: #2F5D35;
    }

    .quantity-section {
      margin: 20px 0;
    }

    .quantity-section label {
      font-weight: bold;
    }

    .quantity-section input {
      width: 60px;
      padding: 6px;
      margin-left: 10px;
      font-size: 16px;
      border-radius: 5px;
      border: 1px solid #ccc;
    }

    .total-price {
      font-size: 18px;
      font-weight: bold;
      margin-top: 10px;
      color: #2F5D35;
    }

    .buy-now-btn {
      display: block;
      width: 100%;
      padding: 12px;
      background-color: #3A7D44;
      color: #fff;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
      margin-top: 25px;
      transition: background 0.3s ease;
    }

    .buy-now-btn:hover {
      background-color: #2F5D35;
    }
  </style>
</head>
<body>
  <div class="buy-now-container">
    <h2>Buy Now</h2>

    <div class="product-summary">
      <img src="../product_pics/carrot.jpg" alt="Carrots">
      <div class="product-details">
        <h3>Carrots</h3>
        <p>Price: ₱100.00 per kg</p>
      </div>
    </div>

    <div class="quantity-section">
      <label for="quantity">Quantity:</label>
      <input type="number" id="quantity" name="quantity" value="1" min="1" onchange="updateTotal()">
      <div class="total-price" id="totalPrice">Total: ₱100.00</div>
    </div>

    <button class="buy-now-btn" onclick="confirmPurchase()">Confirm Purchase</button>

    <div id="confirmationMessage" style="margin-top: 20px; font-weight: 600; color: #3A7D44; text-align: center;"></div>
  </div>

  <script>
    function updateTotal() {
      const quantity = document.getElementById('quantity').value;
      const pricePerKg = 100;
      const total = pricePerKg * quantity;
      document.getElementById('totalPrice').textContent = 'Total: ₱' + total.toFixed(2);
    }

    function updateTotal() {
        const quantity = document.getElementById('quantity').value;
        const pricePerKg = 100;
        const total = pricePerKg * quantity;
        document.getElementById('totalPrice').textContent = 'Total: ₱' + total.toFixed(2);
    }

    function confirmPurchase() {
        const quantity = parseInt(document.getElementById('quantity').value);
        if (isNaN(quantity) || quantity < 1) {
        alert('Please enter a valid quantity.');
        return;
        }

        const total = quantity * 100;
        const message = `✅ Thank you for purchasing ${quantity} kg of Carrots! Total: ₱${total.toFixed(2)}.`;
        document.getElementById('confirmationMessage').textContent = message;
    }
    </script>
</body>
</html>
