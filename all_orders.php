<?php
require_once 'config/db.php';
require_once 'config/session.php';

if (!isLoggedIn() || (getUserRole() != 'employee' && getUserRole() != 'admin')) {
    header("Location: login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Order History - The Silver Platter</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="./style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" />
</head>

<body class="Employee">
    <nav>
        <div class="flex justify-between items-center p-6 text-white">
            <a href="<?php echo getUserRole() == 'admin' ? './admin.php' : './employee.php'; ?>" class="hover:text-[#baa383]">← Back to Dashboard</a>
            <div class="flex items-center gap-2">
                <img src="assets/silverplatterlogo.png" alt="Logo" class="h-10 w-auto">
                <span class="text-xl font-bold">The Silver Platter</span>
            </div>
            <a href="auth/logout.php" class="hover:text-[#baa383]">Logout</a>
        </div>
    </nav>
    <hr class="border-1 border-white" />
    <div class="bg-gray-600 h-auto min-h-100 m-10 mx-20 p-6">
        <p class="extra text-center text-3xl text-white font-bold pt-4 mb-6">
            Full Order History
        </p>

        <div class="mb-6 flex space-x-4 justify-center">
            <select id="statusFilter" class="text-black p-2 rounded w-48" onchange="loadOrders()">
                <option value="all">All Statuses</option>
                <option value="pending">Pending</option>
                <option value="accepted">Accepted</option>
                <option value="preparing">Preparing</option>
                <option value="out_for_delivery">Out for Delivery</option>
                <option value="completed">Completed</option>
                <option value="rejected">Rejected</option>
                <option value="cancelled">Cancelled</option>
            </select>
        </div>

        <div id="ordersTable" class="flex justify-evenly pt-1 mt-6">
            <p class="text-white text-center w-full">Loading orders...</p>
        </div>
    </div>

    <script>
        function loadOrders() {
            const status = document.getElementById('statusFilter').value;
            const listDiv = document.getElementById('ordersTable');

            listDiv.innerHTML = '<p class="text-white text-center w-full">Loading...</p>';

            fetch(`api/employee/get_all_orders.php?status=${status}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        if (data.orders.length === 0) {
                            listDiv.innerHTML = '<p class="text-white text-center w-full">No orders found.</p>';
                            return;
                        }

                        let html = `
                <table class="text-white border-1 w-full">
                  <thead>
                    <tr class="bg-gray-700">
                      <th class="border-1 p-3">ID</th>
                      <th class="border-1 p-3">Customer</th>
                      <th class="border-1 p-3">Items</th>
                      <th class="border-1 p-3">Method</th>
                      <th class="border-1 p-3">Info</th>
                      <th class="border-1 p-3">Status</th>
                      <th class="border-1 p-3">Payment</th>
                      <th class="border-1 p-3">Total</th>
                      <th class="border-1 p-3">Date</th>
                    </tr>
                  </thead>
                  <tbody>
              `;

                        data.orders.forEach((order) => {
                            const date = new Date(order.created_at).toLocaleString();
                            html += `
                  <tr class="hover:bg-gray-500">
                    <td class="border-1 p-3 text-center">#${order.id}</td>
                    <td class="border-1 p-3 text-center">${order.user_name}</td>
                    <td class="border-1 p-3 text-center text-sm">
                      ${order.order_items.map(item => item.product_name + ' (x' + item.quantity + ')').join('<br>')}
                    </td>
                    <td class="border-1 p-3 text-center font-bold capitalize">${order.delivery_method.replace('_', ' ')}</td>
                    <td class="border-1 p-3 text-center text-xs">
                        ${order.delivery_address ? `<strong>Address:</strong> ${order.delivery_address}<br>` : ''}
                        ${order.phone_number ? `<strong>Phone:</strong> ${order.phone_number}` : ''}
                        ${(!order.delivery_address && !order.phone_number) ? '-' : ''}
                    </td>
                    <td class="border-1 p-3 text-center">
                      <span class="px-2 py-1 rounded capitalize font-bold ${order.status === 'completed' ? 'bg-green-600' :
                                    order.status === 'rejected' || order.status === 'cancelled' ? 'bg-red-600' : 'bg-blue-600'
                                }">${order.status.replace('_', ' ')}</span>
                    </td>
                    <td class="border-1 p-3 text-center capitalize">
                        <span class="${order.payment_status === 'completed' ? 'text-green-400' : 'text-yellow-400'}">${order.payment_status}</span>
                    </td>
                    <td class="border-1 p-3 text-center font-bold">${parseFloat(order.total_amount).toFixed(2)}</td>
                    <td class="border-1 p-3 text-center text-xs">${date}</td>
                  </tr>
                `;
                        });

                        html += `</tbody></table>`;
                        listDiv.innerHTML = html;
                    }
                })
                .catch(error => {
                    listDiv.innerHTML = '<p class="text-red-400 text-center w-full">Error loading orders.</p>';
                });
        }

        loadOrders();
    </script>
</body>

</html>