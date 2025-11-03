<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>My Income | Seller Center</title>
  <link rel="stylesheet" href="MyIncome.css"/>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
  <header class="header">
    <div class="logo"><h1>AgriByte</h1> <span><h1>Seller Centre</h1></span></div>
  </header>

  <div class="container">
    <aside class="sidebar">
      <h3>Order</h3>
      <ul>
        <li><a href="seller-dashbord.php">Dashboard</a></li>
        <li><a href="MyOrdersALL.php">Consumer Orders</a></li>
      
      </ul>

      <h3>Product</h3>
      <ul>
        <li><a href="MyProducts.php">My Products</a></li>
        <li><a href="MyProductaddnewproduct.html">Add New Product</a></li>
      </ul>

      <h3>Finance</h3>
      <ul>
        <li class="active">My Income</li>
        
      </ul>

      <h3>Settings</h3>
      <ul>
        <li><a href="seller-account.php">My Account</a></li>
        <li><a href="SELLER CENTER.php">Log Out</a></li>
      </ul>
    </aside>

    <main class="main-content">
      <section class="income-section">
        <div class="overview">
          <h3>Income Overview</h3>
          <div class="overview-values">
            <div>
              <h4>To Release</h4>
              <p>₱200.00</p>
            </div>
            <div>
              <h4>Released</h4>
              <p>₱0.00</p>
              <span>This Week / This Month</span>
            </div>
          </div>
          <p>My Bank Account: **** 6789</p>
        </div>

        <div class="statements">
          <h3>Income Statements</h3>
          <ul>
            <li>1-30 Sept 2022</li>
            <li>17 Oct - 23 Oct 2022</li>
            <li>10 Oct - 16 Oct 2022</li>
            <li>3 Oct - 9 Oct 2022</li>
          </ul>

          <h3>My Tax Invoices</h3>
          <p>30 Apr 2021</p>
        </div>
      </section>

      <!-- 🎯 Monthly Sales Chart Section -->
      <section class="sales-chart-section" style="margin-top: 40px;">
        <h3>Monthly Sales Chart</h3>
        <canvas id="salesChart" style="max-width: 100%; background: #fff; border-radius: 10px; padding: 20px;"></canvas>
      </section>

      <section class="income-details">
        <div class="tabs">
          <button class="active">To Release</button>
          <button>Released</button>
        </div>

        <table>
          <thead>
            <tr>
              <th>Order</th>
              <th>Estimate Release Date</th>
              <th>Status</th>
              <th>Payment Method</th>
              <th>Payout Amount</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td colspan="5">No Data</td>
            </tr>
          </tbody>
        </table>
      </section>
    </main>
  </div>
  

  <script>
    fetch('get-monthly-sales.php')
      .then(res => res.json())
      .then(data => {
        const labels = data.map(item => item.month);
        const values = data.map(item => parseFloat(item.total_sales));

        const ctx = document.getElementById('salesChart').getContext('2d');
        new Chart(ctx, {
          type: 'bar',
          data: {
            labels: labels,
            datasets: [{
              label: 'Monthly Income (₱)',
              data: values,
              backgroundColor: 'rgba(46, 125, 50, 0.6)',
              borderColor: 'rgba(46, 125, 50, 1)',
              borderWidth: 2,
              borderRadius: 5
            }]
          },
          options: {
            responsive: true,
            scales: {
              y: {
                beginAtZero: true,
                ticks: {
                  callback: (val) => '₱' + val
                }
              }
            },
            plugins: {
              tooltip: {
                callbacks: {
                  label: ctx => '₱' + ctx.raw.toFixed(2)
                }
              },
              legend: {
                labels: {
                  color: '#2e7d32'
                }
              }
            }
          }
        });
      });
  </script>
</body>
</html>
