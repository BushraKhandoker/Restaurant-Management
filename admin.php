<?php
require_once 'config/db.php';
require_once 'config/session.php';

if (!isLoggedIn() || getUserRole() != 'admin') {
  header("Location: login.html");
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Dashboard - The Silver Platter</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <link rel="stylesheet" href="./style.css" />
</head>

<body class="Employee">
  <nav>
    <div class="flex justify-between items-center p-6 text-white">
      <div></div>
      <div class="flex items-center gap-2">
        <img src="assets/silverplatterlogo.png" alt="Logo" class="h-10 w-auto">
        <span class="text-xl font-bold">The Silver Platter</span>
      </div>
      <a href="auth/logout.php" class="hover:text-[#baa383]">Logout</a>
    </div>
  </nav>
  <hr class="border-1 border-white" />
  <div class="container flex p-3">
    <div class="sidebar w-80 h-130 bg-gray-500 rounded-full text-center flex flex-col items-center">
      <div class="border-b pt-10">
        <p class="text-xl text-white font-bold hover:scale-105 py-3">
          <a href="./Yourprofile.php" target="_main">Your Profile</a>
        </p>
      </div>
      <div class="border-b">
        <p class="text-xl text-white font-bold hover:scale-105 py-3">
          <a href="./pending.php" target="_main">Pending Orders</a>
        </p>
      </div>
      <div class="border-b">
        <p class="text-xl text-white font-bold hover:scale-105 py-3">
          <a href="./all_orders.php" target="_main">All Order History</a>
        </p>
      </div>
      <div class="border-b">
        <p class="text-xl text-white font-bold hover:scale-105 py-3">
          <a href="./admin_problem_reports.php" target="_main">Problem Reports</a>
        </p>
      </div>
      <div class="border-b">
        <p class="text-xl text-white font-bold hover:scale-105 py-3">
          <a href="./admin_inventory_requests.php" target="_main">Inventory Requests</a>
        </p>
      </div>
      <!-- <div class="border-b">
        <p class="text-xl text-white font-bold hover:scale-105 py-3">
          <a href="./admin_messages.php?type=all" target="_main">View Responses</a>
        </p>
      </div> -->
      <div class="border-b hover:scale-105 py-3">
        <a href="./admin_menu.php" class="text-xl text-white font-bold">Update Menu or Price</a>
      </div>
      <div class="border-b hover:scale-105 py-3">
        <a href="./admin_inventory.php" class="text-xl text-white font-bold">Manage Inventory</a>
      </div>
      <div class="border-b hover:scale-105 py-3">
        <a href="./admin_reservations.php" class="text-xl text-white font-bold">See Reservations</a>
      </div>
      <!-- <div class="border-b hover:scale-105 py-3">
        <a href="./admin_reports.php" class="text-xl text-white font-bold">Get Reports</a>
      </div> -->
    </div>

    <div class="content h-90 mt-20 ml-4 grid grid-cols-3 gap-6">
      <div class="pl-3 border-2 text-center border-white rounded-xl hover:text-white hover:bg-black hover:scale-105">
        <p class="text-white text-l p-10" id="totalTransactions">Total Online Transactions: Loading...</p>
      </div>

      <div class="pl-3 border-2 text-center border-white rounded-xl hover:text-white hover:bg-black hover:scale-105">
        <p class="text-white text-l p-10">
          <a href="./admin_menu.php" target="_main">Update Menu or Price</a>
        </p>
      </div>

      <div class="border-2 text-center border-white rounded-xl hover:text-white hover:bg-black hover:scale-105">
        <p class="text-white text-l p-10" id="todaysSales">Todays Sales: Loading...</p>
      </div>

      <div class="border-2 text-center border-white rounded-xl hover:text-white hover:bg-black hover:scale-105">
        <p class="text-white text-l p-10" id="pendingIssues">Pending Issues: Loading...</p>
      </div>

      <div class="border-2 text-center border-white rounded-xl hover:text-white hover:bg-black hover:scale-105">
        <p class="text-white text-l p-10">
          <a href="./admin_messages.php?type=all" target="_main">View Responses</a>
        </p>
      </div>
      <div class="border-2 text-center border-white rounded-xl hover:text-white hover:bg-black hover:scale-105">
        <p class="text-white text-l p-10">
          <a href="./admin_reports.php" target="_main">Get a Report</a>
        </p>
      </div>
    </div>
  </div>

  <script>
    // Load dashboard stats
    fetch('api/admin/get_dashboard_stats.php')
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          document.getElementById('totalTransactions').textContent =
            'Total Transactions: ' + data.transactions.count + ' (Revenue: ' + parseFloat(data.transactions.total).toFixed(2) + ' Taka)';

          const dailyRevenue = data.daily ? parseFloat(data.daily.revenue).toFixed(2) : '0.00';
          const salesDiv = document.getElementById('todaysSales');
          salesDiv.innerHTML = `
            <a href="./admin_daily_sales.php" class="block h-full w-full">
              Todays Sales: ${dailyRevenue} Taka
            </a>
          `;

          document.getElementById('pendingIssues').textContent =
            'Pending Issues: ' + data.pending_issues;
        }
      })
      .catch(error => {
        console.error('Error loading stats:', error);
      });
  </script>
</body>

</html>