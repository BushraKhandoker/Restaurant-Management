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
  <title>Today's Sales - The Silver Platter</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <link rel="stylesheet" href="./style.css" />
</head>

<body class="Employee">
  <nav>
    <div class="flex justify-between items-center p-6">
      <div class="text-white">
        <a href="./admin.php" class="hover:text-[#baa383]">← Back to Dashboard</a>
      </div>
      <div class="flex items-center gap-2">
        <img src="assets/silverplatterlogo.png" alt="Logo" class="h-10 w-auto">
        <p class="text-white text-xl font-bold">The Silver Platter</p>
      </div>
      <div class="text-white">
        <p class="text-center">Establish date</p>
      </div>
    </div>
  </nav>
  <hr class="border-1 border-white" />

  <div class="bg-gray-600 h-auto min-h-100 m-10 mx-20 p-6">
    <h1 class="text-3xl text-white font-bold mb-6">Today's Sales Breakdown</h1>

    <div id="salesList" class="text-white">
      <p class="text-center">Loading sales details...</p>
    </div>
  </div>

  <script>
    function loadSalesDetails() {
      const listDiv = document.getElementById('salesList');
      
      fetch('api/admin/get_daily_sales_details.php')
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            if (data.items.length === 0) {
              listDiv.innerHTML = '<p class="text-center text-xl">No sales found for today.</p>';
              return;
            }

            let html = `
              <div class="overflow-x-auto">
                <table class="w-full text-white border-collapse border border-white">
                  <thead>
                    <tr class="bg-gray-800">
                      <th class="p-3 border border-white text-left">Product Name</th>
                      <th class="p-3 border border-white text-center">Quantity Sold</th>
                      <th class="p-3 border border-white text-right">Total Revenue (Taka)</th>
                    </tr>
                  </thead>
                  <tbody>
            `;

            let totalRevenue = 0;
            let totalItems = 0;

            data.items.forEach(item => {
              totalRevenue += parseFloat(item.total_revenue);
              totalItems += parseInt(item.quantity_sold);
              
              html += `
                <tr class="hover:bg-gray-500">
                  <td class="p-3 border border-white">${item.product_name}</td>
                  <td class="p-3 border border-white text-center">${item.quantity_sold}</td>
                  <td class="p-3 border border-white text-right">${parseFloat(item.total_revenue).toFixed(2)}</td>
                </tr>
              `;
            });

            html += `
                  </tbody>
                  <tfoot>
                    <tr class="bg-gray-800 font-bold">
                      <td class="p-3 border border-white text-right">Grand Total:</td>
                      <td class="p-3 border border-white text-center">${totalItems}</td>
                      <td class="p-3 border border-white text-right">${totalRevenue.toFixed(2)}</td>
                    </tr>
                  </tfoot>
                </table>
              </div>
            `;
            
            listDiv.innerHTML = html;
          } else {
            listDiv.innerHTML = '<p class="text-red-400 text-center">Error loading sales data.</p>';
          }
        })
        .catch(error => {
          listDiv.innerHTML = '<p class="text-red-400 text-center">Error connecting to server.</p>';
        });
    }

    loadSalesDetails();
  </script>
</body>

</html>
