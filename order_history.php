<?php
require_once 'config/db.php';
require_once 'config/session.php';

if (!isLoggedIn()) {
    header("Location: login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order History</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="style.css">
</head>
<body class="background">
    <nav>
      <div class="flex justify-evenly p-6">
        <div class="text-white">
          <a href="./index.php" class="hover:underline">Home</a>
        </div>
        <div>
          <p class="text-white text-center">Resturant Name</p>
        </div>
        <div class="text-white border-2 border-white rounded-full h-10 w-30 text-center pt-1">
          <a href="auth/logout.php">Logout</a>
        </div>
      </div>
    </nav>
    
    <div class="bg-gray-600 h-auto min-h-100 m-10 mx-20 p-6">
      <h1 class="text-3xl text-white font-bold mb-6">Order History</h1>
      <div id="ordersList" class="text-white">
        <p>Loading orders...</p>
      </div>
    </div>
    
    <script>
      function loadOrders() {
        fetch('api/get_user_orders.php')
          .then(response => response.json())
          .then(data => {
            if (data.success) {
              if (data.orders.length === 0) {
                document.getElementById('ordersList').innerHTML = '<p>No orders found.</p>';
                return;
              }
              
              let html = `
                <table class="w-full border-1 border-white">
                  <thead>
                    <tr class="bg-gray-700">
                      <th class="border-1 p-3">Order ID</th>
                      <th class="border-1 p-3">Date</th>
                      <th class="border-1 p-3">Total</th>
                      <th class="border-1 p-3">Status</th>
                      <th class="border-1 p-3">Payment</th>
                      <th class="border-1 p-3">Actions</th>
                    </tr>
                  </thead>
                  <tbody>
              `;
              
              data.orders.forEach(order => {
                html += `
                  <tr class="hover:bg-gray-500">
                    <td class="border-1 p-3">#${order.id}</td>
                    <td class="border-1 p-3">${new Date(order.created_at).toLocaleString()}</td>
                    <td class="border-1 p-3">${parseFloat(order.total_amount).toFixed(2)} Taka</td>
                    <td class="border-1 p-3">${order.status}</td>
                    <td class="border-1 p-3">${order.payment_status}</td>
                    <td class="border-1 p-3">
                      <a href="order_tracking.php?order_id=${order.id}" class="text-[#baa383] hover:underline">Track</a> |
                      <a href="api/generate_invoice.php?order_id=${order.id}" target="_blank" class="text-[#baa383] hover:underline">Invoice</a>
                    </td>
                  </tr>
                `;
              });
              
              html += `
                  </tbody>
                </table>
              `;
              
              document.getElementById('ordersList').innerHTML = html;
            }
          })
          .catch(error => {
            document.getElementById('ordersList').innerHTML = '<p class="text-red-400">Error loading orders.</p>';
          });
      }
      
      loadOrders();
    </script>
</body>
</html>
<?php $conn->close(); ?>

