<?php
require_once 'config/db.php';
require_once 'config/session.php';

if (!isLoggedIn() || (getUserRole() != 'employee' && getUserRole() != 'admin')) {
    header("Location: login.html");
    exit();
}

// Get completed orders
$stmt = $conn->prepare("SELECT o.*, u.name as user_name FROM orders o JOIN users u ON o.user_id = u.id WHERE o.status = 'completed' ORDER BY o.created_at DESC");
$stmt->execute();
$result = $stmt->get_result();
$orders = [];
while ($row = $result->fetch_assoc()) {
    $orders[] = $row;
}
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Completed Orders</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="./style.css" />
  </head>
  <body class="Employee">
    <nav>
      <div class="flex justify-evenly p-6">
        <div class="text-white">
          <a href="./employee.php">Back to main page</a>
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
    <hr class="border-1 border-white" />
    <div class="bg-gray-600 h-auto min-h-100 m-10 mx-20 p-6">
      <p class="extra text-center text-2xl text-white font-bold pt-4">
        Completed Orders
      </p>
      <div class="flex justify-evenly pt-1 mt-6">
        <table class="text-white border-1 rounded-l w-full">
          <thead>
            <tr>
              <th class="border-1 p-3 text-center">Order ID</th>
              <th class="border-1 p-3 text-center">Customer</th>
              <th class="border-1 p-3 text-center">Total</th>
              <th class="border-1 p-3 text-center">Date</th>
              <th class="border-1 p-3 text-center">Payment</th>
              <th class="border-1 p-3 text-center">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if (count($orders) == 0): ?>
            <tr>
              <td colspan="6" class="border-1 p-3 text-center">No completed orders</td>
            </tr>
            <?php else: ?>
            <?php foreach ($orders as $order): ?>
            <tr class="hover:bg-gray-500">
              <td class="border-1 p-3 text-center">#<?php echo $order['id']; ?></td>
              <td class="border-1 p-3 text-center"><?php echo htmlspecialchars($order['user_name']); ?></td>
              <td class="border-1 p-3 text-center"><?php echo number_format($order['total_amount'], 2); ?> Taka</td>
              <td class="border-1 p-3 text-center"><?php echo date('Y-m-d H:i', strtotime($order['created_at'])); ?></td>
              <td class="border-1 p-3 text-center"><?php echo htmlspecialchars($order['payment_status']); ?></td>
              <td class="border-1 p-3 text-center">
                <a href="order_tracking.php?order_id=<?php echo $order['id']; ?>" class="text-[#baa383] hover:underline">View</a> |
                <a href="api/generate_invoice.php?order_id=<?php echo $order['id']; ?>" target="_blank" class="text-[#baa383] hover:underline">Invoice</a>
              </td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </body>
</html>
<?php $conn->close(); ?>

