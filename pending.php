<?php
require_once 'config/db.php';
require_once 'config/session.php';

if (!isLoggedIn() || (getUserRole() != 'employee' && getUserRole() != 'admin')) {
  header("Location: login.html");
  exit();
}

$userRole = getUserRole();
$backLink = ($userRole === 'admin') ? './admin.php' : './employee.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pending Orders - The Silver Platter</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <link rel="stylesheet" href="./style.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" />
</head>

<body class="Employee">
  <nav>
    <div class="flex justify-between items-center p-6 text-white">
      <a href="<?php echo htmlspecialchars($backLink); ?>" class="hover:text-[#baa383]">← Back to Dashboard</a>
      <div class="flex items-center gap-2">
        <img src="assets/silverplatterlogo.png" alt="Logo" class="h-10 w-auto">
        <span class="text-xl font-bold">The Silver Platter</span>
      </div>
      <a href="auth/logout.php" class="hover:text-[#baa383]">Logout</a>
    </div>
  </nav>
  <hr class="border-1 border-white" />
  <div class="bg-gray-600 h-auto min-h-100 m-10 mx-20 p-6">
    <p class="extra text-center text-2xl text-white font-bold pt-4">
      Pending Orders
    </p>
    <div id="ordersTable" class="flex justify-evenly pt-1 mt-6">
      <p class="text-white">Loading orders...</p>
    </div>
  </div>

  <script>
    function loadPendingOrders() {
      fetch('api/employee/get_pending_orders.php')
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            if (data.orders.length === 0) {
              document.getElementById('ordersTable').innerHTML = '<p class="text-white">No pending orders.</p>';
              return;
            }

            let html = `
                <table class="text-white border-1 rounded-l w-full">
                  <thead>
                    <tr>
                      <th class="border-1 p-3 text-center">SL</th>
                      <th class="border-1 p-3 text-center">Customer Name</th>
                      <th class="border-1 p-3 text-center">Food</th>
                      <th class="border-1 p-3 text-center">Requirements</th>
                      <th class="border-1 p-3 text-center">Delivery</th>
                      <th class="border-1 p-3 text-center">Status</th>
                      <th class="border-1 p-3 text-center">Payment</th>
                      <th class="border-1 p-3 text-center">Actions</th>
                      <th class="border-1 p-3 text-center">Print</th>
                    </tr>
                  </thead>
                  <tbody>
              `;

            data.orders.forEach((order, index) => {
              html += `
                  <tr class="hover:bg-gray-500">
                    <td class="border-1 p-3 text-center">${index + 1}</td>
                    <td class="border-1 p-3 text-center">${order.user_name}</td>
                    <td class="border-1 p-3 text-center">
                      ${order.order_items.map(item => item.product_name + ' (x' + item.quantity + ')').join(', ')}
                    </td>
                    <td class="border-1 p-3 text-center">
                      ${order.order_items.map(item => item.preferences || 'None').join(', ')}
                    </td>
                    <td class="border-1 p-3 text-center">${order.delivery_method}</td>
                    <td class="border-1 p-3 text-center">
                      <select onchange="updateOrderStatus(${order.id}, this.value)" class="text-black">
                        <option value="pending" ${order.status === 'pending' ? 'selected' : ''}>Pending</option>
                        <option value="accepted" ${order.status === 'accepted' ? 'selected' : ''}>Accepted</option>
                        <option value="preparing" ${order.status === 'preparing' ? 'selected' : ''}>Preparing</option>
                        <option value="out_for_delivery" ${order.status === 'out_for_delivery' ? 'selected' : ''}>Out for Delivery</option>
                        <option value="completed" ${order.status === 'completed' ? 'selected' : ''}>Completed</option>
                        <option value="rejected" ${order.status === 'rejected' ? 'selected' : ''}>Rejected</option>
                      </select>
                    </td>
                    <td class="border-1 p-3 text-center">
                      <select onchange="updatePaymentStatus(${order.id}, this.value)" class="text-black">
                        <option value="pending" ${order.payment_status === 'pending' ? 'selected' : ''}>Pending</option>
                        <option value="completed" ${order.payment_status === 'completed' ? 'selected' : ''}>Paid</option>
                      </select>
                    </td>
                    <td class="border-1 p-3 text-center">
                      <button onclick="viewOrderDetails(${order.id})" class="text-[#baa383] hover:underline">View</button>
                    </td>
                    <td class="border-1 p-3 text-center">
                      <a href="api/generate_invoice.php?order_id=${order.id}" target="_blank" class="text-[#baa383] hover:text-white">
                        <i class="fa-solid fa-print"></i>
                      </a>
                    </td>
                  </tr>
                `;
            });

            html += `
                  </tbody>
                </table>
              `;

            document.getElementById('ordersTable').innerHTML = html;
          }
        })
        .catch(error => {
          document.getElementById('ordersTable').innerHTML = '<p class="text-red-400">Error loading orders.</p>';
        });
    }

    function updateOrderStatus(orderId, status) {
      const formData = new FormData();
      formData.append('order_id', orderId);
      formData.append('status', status);

      fetch('api/employee/update_order_status.php', {
        method: 'POST',
        body: formData
      })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            alert('Order status updated successfully');
            loadPendingOrders();
          } else {
            alert(data.message);
          }
        });
    }

    function updatePaymentStatus(orderId, status) {
      const formData = new FormData();
      formData.append('order_id', orderId);
      formData.append('payment_status', status);

      fetch('api/update_payment_status.php', {
        method: 'POST',
        body: formData
      })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            alert('Payment status updated successfully');
            loadPendingOrders();
          } else {
            alert(data.message);
          }
        });
    }

    function viewOrderDetails(orderId) {
      window.location.href = 'order_tracking.php?order_id=' + orderId;
    }

    loadPendingOrders();
    setInterval(loadPendingOrders, 30000); // Refresh every 30 seconds
  </script>
</body>

</html>