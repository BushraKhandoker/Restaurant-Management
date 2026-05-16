<?php
require_once 'config/db.php';
require_once 'config/session.php';

if (!isLoggedIn()) {
  header("Location: login.html");
  exit();
}

$order_id = intval($_GET['order_id'] ?? 0);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Track Order - The Silver Platter</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <link rel="stylesheet" href="style.css">
</head>

<body class="background">
  <nav>
    <div class="flex justify-evenly p-6">
      <div class="text-white">
        <button onclick="history.back()" class="hover:underline cursor-pointer">← Back</button>
      </div>
      <div class="flex items-center gap-2">
        <img src="assets/silverplatterlogo.png" alt="Logo" class="h-10 w-auto">
        <p class="text-white text-xl font-bold">The Silver Platter</p>
      </div>
      <div class="text-white border-2 border-white rounded-full h-10 w-30 text-center pt-1">
        <a href="auth/logout.php">Logout</a>
      </div>
    </div>
  </nav>

  <div class="bg-gray-600 h-auto min-h-100 m-10 mx-20 p-6">
    <h1 class="text-3xl text-white font-bold mb-6">Order Tracking</h1>
    <div id="orderDetails" class="text-white">
      <p>Loading order details...</p>
    </div>
  </div>

  <script>
    const orderId = <?php echo $order_id; ?>;

    function loadOrderStatus() {
      fetch(`api/get_order_status.php?order_id=${orderId}`)
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            const order = data.order;
            const items = data.items;
            const history = data.history;

            let html = `
                <div class="mb-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                  <div>
                    <h2 class="text-2xl font-bold mb-4">Order #${order.id}</h2>
                    <p><strong>Status:</strong> <span class="text-yellow-400">${order.status}</span></p>
                    <p><strong>Payment Status:</strong> <span class="text-yellow-400">${order.payment_status}</span></p>
                    <p><strong>Total Amount:</strong> ${parseFloat(order.total_amount).toFixed(2)} Taka</p>
                    <p><strong>Delivery Method:</strong> ${order.delivery_method}</p>
                    <p><strong>Order Date:</strong> ${new Date(order.created_at).toLocaleString()}</p>
                  </div>
                  <div class="bg-black/20 p-4 rounded-lg">
                    <h3 class="text-xl font-bold mb-2">Customer Details:</h3>
                    <p><strong>Name:</strong> ${order.user_name}</p>
                    <p><strong>Email:</strong> ${order.user_email}</p>
                    <p><strong>Phone:</strong> ${order.phone_number || order.user_phone}</p>
                    <p><strong>Address:</strong> ${order.delivery_address || order.user_address || 'N/A'}</p>
                  </div>
                </div>
                
                <div class="mb-6">
                  <h3 class="text-xl font-bold mb-2">Order Items:</h3>
                  <table class="w-full border-1 border-white">
                    <thead>
                      <tr class="bg-gray-700">
                        <th class="border-1 p-2">Item</th>
                        <th class="border-1 p-2">Quantity</th>
                        <th class="border-1 p-2">Price</th>
                        <th class="border-1 p-2">Total</th>
                      </tr>
                    </thead>
                    <tbody>
              `;

            items.forEach(item => {
              html += `
                  <tr>
                    <td class="border-1 p-2">${item.product_name}</td>
                    <td class="border-1 p-2">${item.quantity}</td>
                    <td class="border-1 p-2">${parseFloat(item.price).toFixed(2)} Taka</td>
                    <td class="border-1 p-2">${(parseFloat(item.price) * item.quantity).toFixed(2)} Taka</td>
                  </tr>
                `;
            });

            html += `
                    </tbody>
                  </table>
                </div>
                
                <div class="mb-6">
                  <h3 class="text-xl font-bold mb-2">Status History:</h3>
                  <ul>
              `;

            history.forEach(entry => {
              html += `
                  <li class="mb-2">
                    <strong>${entry.status}</strong> - ${new Date(entry.created_at).toLocaleString()}
                    ${entry.notes ? '<br><em>' + entry.notes + '</em>' : ''}
                  </li>
                `;
            });

            html += `
                  </ul>
                </div>
                
                <div class="mt-6">
                  <a href="api/generate_invoice.php?order_id=${order.id}" target="_blank" class="bg-[#baa383] text-white px-6 py-2 rounded-full hover:bg-[#9a8a63] inline-block">
                    Download Official Invoice
                  </a>
                </div>
              `;

            document.getElementById('orderDetails').innerHTML = html;
          } else {
            document.getElementById('orderDetails').innerHTML = '<p class="text-red-400">' + data.message + '</p>';
          }
        })
        .catch(error => {
          document.getElementById('orderDetails').innerHTML = '<p class="text-red-400">Error loading order details.</p>';
        });
    }

    loadOrderStatus();
    // Refresh every 30 seconds
    setInterval(loadOrderStatus, 30000);
  </script>
</body>

</html>
<?php $conn->close(); ?>