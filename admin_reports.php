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
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Business Reports - The Silver Platter</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <link rel="stylesheet" href="style.css">
</head>

<body class="Employee">
  <nav>
    <div class="flex justify-between items-center p-6 text-white">
      <a href="./admin.php" class="hover:text-[#baa383]">← Back to Dashboard</a>
      <img src="assets/silverplatterlogo.png" alt="Logo" class="h-10 w-auto">
      <span class="text-xl font-bold">The Silver Platter</span>
    </div>
  </nav>
  <hr class="border-1 border-white" />

  <div class="bg-gray-600 h-auto min-h-100 m-10 mx-20 p-8 rounded-xl shadow-2xl">
    <h1 class="text-4xl text-white font-bold mb-8 text-center flex items-center justify-center gap-4">
      <img src="assets/silverplatterlogo.png" alt="Logo" class="h-16 w-auto">
      The Silver Platter - Business Performance
    </h1>

    <div class="flex flex-wrap justify-center gap-4 mb-8">
      <button onclick="loadStats('daily')"
        class="range-btn bg-gray-700 text-white px-6 py-2 rounded-full hover:bg-black font-bold border-2 border-transparent transition-all"
        id="btn-daily">Daily</button>
      <button onclick="loadStats('weekly')"
        class="range-btn bg-gray-700 text-white px-6 py-2 rounded-full hover:bg-black font-bold border-2 border-transparent transition-all"
        id="btn-weekly">Weekly</button>
      <button onclick="loadStats('monthly')"
        class="range-btn bg-gray-700 text-white px-6 py-2 rounded-full hover:bg-black font-bold border-2 border-transparent transition-all"
        id="btn-monthly">Monthly</button>
      <button onclick="loadStats('6month')"
        class="range-btn bg-gray-700 text-white px-6 py-2 rounded-full hover:bg-black font-bold border-2 border-transparent transition-all"
        id="btn-6month">Last 6 Months</button>
    </div>

    <div id="statsContent" class="hidden">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8 text-center">
        <div class="bg-black/30 p-6 rounded-xl border border-white/20">
          <p class="text-gray-400 text-sm mb-1 uppercase tracking-wider">Total Revenue</p>
          <p class="text-3xl text-green-400 font-bold" id="statRevenue">0.00</p>
          <p class="text-xs text-gray-400 mt-1">Taka</p>
        </div>
        <div class="bg-black/30 p-6 rounded-xl border border-white/20">
          <p class="text-gray-400 text-sm mb-1 uppercase tracking-wider">Total Cost</p>
          <p class="text-3xl text-red-400 font-bold" id="statCost">0.00</p>
          <p class="text-xs text-gray-400 mt-1">Taka</p>
        </div>
        <div class="bg-black/30 p-6 rounded-xl border border-white/20">
          <p class="text-gray-400 text-sm mb-1 uppercase tracking-wider">Net Profit</p>
          <p class="text-3xl text-blue-400 font-bold" id="statProfit">0.00</p>
          <p class="text-xs text-gray-400 mt-1">Taka</p>
        </div>
        <div class="bg-black/30 p-6 rounded-xl border border-white/20">
          <p class="text-gray-400 text-sm mb-1 uppercase tracking-wider">Orders</p>
          <p class="text-3xl text-white font-bold" id="statOrders">0</p>
          <p class="text-xs text-gray-400 mt-1">Completed</p>
        </div>
      </div>

      <div class="flex flex-col md:flex-row gap-8">
        <div class="flex-1 bg-black/20 p-6 rounded-xl border border-white/10">
          <h2 class="text-xl text-white font-bold mb-4 flex items-center gap-2">
            Top Selling Products
          </h2>
          <div class="overflow-x-auto">
            <table class="w-full text-white border-collapse">
              <thead>
                <tr class="border-b border-white/20">
                  <th class="p-3 text-left">Rank</th>
                  <th class="p-3 text-left">Product</th>
                  <th class="p-3 text-right">Quantity</th>
                  <th class="p-3 text-right">Revenue</th>
                </tr>
              </thead>
              <tbody id="topProductsList">
                <tr><td colspan="4" class="p-3 text-center text-gray-400">Loading...</td></tr>
              </tbody>
            </table>
          </div>
        </div>

        <div class="flex-1 bg-black/20 p-6 rounded-xl border border-white/10">
          <h2 class="text-xl text-white font-bold mb-4 flex items-center gap-2">
            Least Selling Products
          </h2>
          <div class="overflow-x-auto">
            <table class="w-full text-white border-collapse">
              <thead>
                <tr class="border-b border-white/20">
                  <th class="p-3 text-left">Rank</th>
                  <th class="p-3 text-left">Product</th>
                  <th class="p-3 text-right">Quantity</th>
                  <th class="p-3 text-right">Revenue</th>
                </tr>
              </thead>
              <tbody id="leastProductsList">
                <tr><td colspan="4" class="p-3 text-center text-gray-400">Loading...</td></tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- <div class="mt-12 flex justify-center">
        <button onclick="window.print()"
          class="bg-white text-black py-4 px-12 rounded-xl font-bold hover:bg-gray-200 flex items-center justify-center gap-2 transition-transform hover:scale-105">
          <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
            <path
              d="M19 8H5c-1.66 0-3 1.34-3 3v6h4v4h12v-4h4v-6c0-1.66-1.34-3-3-3zm-3 11H8v-5h8v5zm3-7c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zm-1-9H6v3h12V3z" />
          </svg>
          Print PDF Report
        </button>
      </div> -->

      <div class="mt-8 bg-black/20 p-6 rounded-xl border border-white/10">
        <h2 class="text-xl text-white font-bold mb-4">Overall Sales Details</h2>
        <div class="overflow-x-auto">
          <table class="w-full text-white border-collapse">
            <thead>
              <tr class="border-b-2 border-white/20">
                <th class="text-left p-3 font-bold">Item ID</th>
                <th class="text-left p-3 font-bold">Product Name</th>
                <th class="text-right p-3 font-bold">Quantity Sold</th>
              </tr>
            </thead>
            <tbody id="overallSalesTable">
              <tr><td colspan="3" class="text-center p-3 text-gray-400">Loading...</td></tr>
            </tbody>
          </table>
        </div>
      </div>

      <div class="mt-12 flex justify-center">
        <button onclick="window.print()"
          class="bg-white text-black py-4 px-12 rounded-xl font-bold hover:bg-gray-200 flex items-center justify-center gap-2 transition-transform hover:scale-105">
          <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
          </svg>
          Print PDF Report
        </button>
      </div>
      </div>
    </div>

    <div id="loading" class="text-center py-20 text-white">
      <p class="text-xl">Selecting a report period...</p>
    </div>
  </div>

  <script>
    function loadStats(range) {
      document.querySelectorAll('.range-btn').forEach(btn => {
        btn.classList.remove('bg-white', 'text-black', 'border-white');
        btn.classList.add('bg-gray-700', 'text-white', 'border-transparent');
      });
      const activeBtn = document.getElementById('btn-' + range);
      activeBtn.classList.remove('bg-gray-700', 'text-white', 'border-transparent');
      activeBtn.classList.add('bg-white', 'text-black', 'border-white');

      document.getElementById('loading').innerHTML = '<p class="text-xl">Generating report...</p>';
      document.getElementById('loading').classList.remove('hidden');
      document.getElementById('statsContent').classList.add('hidden');

      fetch('api/admin/get_revenue_stats.php?range=' + range)
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            document.getElementById('statRevenue').textContent = parseFloat(data.stats.total_revenue || 0).toFixed(2);
            document.getElementById('statCost').textContent = parseFloat(data.stats.total_cost || 0).toFixed(2);
            document.getElementById('statProfit').textContent = parseFloat(data.stats.total_profit || 0).toFixed(2);
            document.getElementById('statOrders').textContent = data.stats.total_orders || 0;

            const topList = document.getElementById('topProductsList');
            topList.innerHTML = '';

            if (data.top_products.length === 0) {
              topList.innerHTML = '<tr><td colspan="4" class="p-3 text-center text-gray-400">No sales data for this period.</td></tr>';
            } else {
              data.top_products.forEach((p, i) => {
                topList.innerHTML += `
                  <tr class="border-b border-white/10 hover:bg-gray-700/30">
                    <td class="p-3">${i + 1}</td>
                    <td class="p-3">${p.name}</td>
                    <td class="p-3 text-right font-bold">${p.sold_count}</td>
                    <td class="p-3 text-right">${parseFloat(p.revenue).toFixed(2)} Taka</td>
                  </tr>
                `;
              });
            }

            // Populate least selling products
            const leastList = document.getElementById('leastProductsList');
            leastList.innerHTML = '';

            if (data.least_products.length === 0) {
              leastList.innerHTML = '<tr><td colspan="4" class="p-3 text-center text-gray-400">No sales data for this period.</td></tr>';
            } else {
              data.least_products.forEach((p, i) => {
                leastList.innerHTML += `
                  <tr class="border-b border-white/10 hover:bg-gray-700/30">
                    <td class="p-3">${i + 1}</td>
                    <td class="p-3">${p.name}</td>
                    <td class="p-3 text-right font-bold">${p.sold_count}</td>
                    <td class="p-3 text-right">${parseFloat(p.revenue).toFixed(2)} Taka</td>
                  </tr>
                `;
              });
            }

            // Populate overall sales table
            const overallTable = document.getElementById('overallSalesTable');
            overallTable.innerHTML = '';

            if (data.overall_sales.length === 0) {
              overallTable.innerHTML = '<tr><td colspan="3" class="text-center p-3 text-gray-400">No sales data for this period.</td></tr>';
            } else {
              data.overall_sales.forEach((item, index) => {
                const rowClass = index % 2 === 0 ? 'bg-gray-700/30' : 'bg-gray-700/50';
                overallTable.innerHTML += `
                  <tr class="${rowClass} border-b border-white/10 hover:bg-gray-600/50">
                    <td class="p-3">${item.id}</td>
                    <td class="p-3">${item.name}</td>
                    <td class="text-right p-3 font-bold">${item.sold_count}</td>
                  </tr>
                `;
              });
            }

            document.getElementById('loading').classList.add('hidden');
            document.getElementById('statsContent').classList.remove('hidden');
          }
        });
    }

    // Default to monthly on load
    loadStats('monthly');
  </script>

  <style>
    @media print {
      body {
        background: white !important;
        color: black !important;
      }

      nav,
      .range-btn,
      button,
      .bg-gray-800,
      .text-gray-400,
      .text-xs,
      #loading {
        display: none !important;
      }

      .bg-gray-600 {
        background: white !important;
        margin: 0 !important;
        padding: 20pt !important;
        box-shadow: none !important;
      }

      h1 {
        color: black !important;
        font-size: 18pt !important;
        margin-bottom: 15pt !important;
      }

      h2 {
        color: black !important;
        font-size: 12pt !important;
        margin-top: 15pt !important;
        margin-bottom: 8pt !important;
        font-weight: bold !important;
      }

      /* Make stat boxes smaller */
      .grid {
        display: grid !important;
        grid-template-columns: repeat(4, 1fr) !important;
        gap: 8pt !important;
        margin-bottom: 20pt !important;
      }

      .bg-black\/30 {
        border: 1px solid #999 !important;
        background: #f5f5f5 !important;
        padding: 8pt !important;
        border-radius: 0 !important;
      }

      .bg-black\/30 p {
        margin: 0 !important;
        padding: 0 !important;
      }

      .bg-black\/30 .text-3xl {
        font-size: 14pt !important;
        margin: 4pt 0 !important;
      }

      .bg-black\/30 .text-gray-400 {
        display: block !important;
        font-size: 8pt !important;
        color: #666 !important;
      }

      /* Top and least products full width in print */
      .flex-col {
        display: block !important;
      }

      .flex-1 {
        width: 100% !important;
        margin-bottom: 20pt !important;
        page-break-inside: avoid !important;
      }

      .w-full {
        display: table !important;
        width: 100% !important;
        border-collapse: collapse !important;
      }

      table {
        width: 100% !important;
        border-collapse: collapse !important;
        margin-top: 10pt !important;
        margin-bottom: 15pt !important;
      }

      table th {
        background: #e0e0e0 !important;
        color: black !important;
        font-weight: bold !important;
        border: 1px solid #999 !important;
        padding: 6pt !important;
        font-size: 10pt !important;
      }

      table td {
        color: black !important;
        border: 1px solid #ccc !important;
        padding: 5pt !important;
        font-size: 9pt !important;
      }

      table tr:nth-child(even) {
        background: #f9f9f9 !important;
      }

      table tr:nth-child(odd) {
        background: #ffffff !important;
      }

      .text-green-400,
      .text-red-400,
      .text-blue-400,
      .text-orange-500,
      .text-white {
        color: black !important;
      }

      .mt-12 {
        display: none !important;
      }

      #statsContent {
        display: block !important;
      }

      .hidden {
        display: block !important;
      }

      .overflow-x-auto {
        overflow: visible !important;
      }

      .rounded-xl,
      .rounded-l-full {
        border-radius: 0 !important;
      }

      .border-white\/10,
      .border-white\/20 {
        border-color: #999 !important;
      }
    }
  </style>
</body>

</html>