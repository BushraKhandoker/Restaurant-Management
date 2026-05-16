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
  <title>Inventory Management - The Silver Platter</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <link rel="stylesheet" href="style.css">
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
      <div class="text-white border-2 rounded-full hover:bg-white hover:text-black border-white h-10 w-30 text-center pt-1">
        <a href="auth/logout.php">Logout</a>
      </div>
    </div>
  </nav>
  <hr class="border-1 border-white" />

  <div class="bg-gray-600 h-auto min-h-100 m-10 mx-20 p-6">
    <h1 class="text-3xl text-white font-bold mb-6">Manage Inventory</h1>

    <div class="mb-6">
      <button onclick="showAddForm()" class="bg-[#baa383] text-white px-6 py-2 rounded">Add New Item</button>
    </div>

    <div class="mb-6">
      <div class="relative">
        <span class="absolute left-3 top-3 text-gray-400">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
          </svg>
        </span>
        <input type="text" id="searchInput" placeholder="Search items by name or category..." class="text-gray-800 w-full p-3 pl-10 rounded-lg border-2 border-gray-300 focus:border-[#baa383] focus:outline-none transition-colors" onkeyup="filterTable()">
      </div>
    </div>

    <div id="addForm" class="hidden mb-6 p-4 bg-gray-700 rounded">
      <h2 class="text-xl text-white font-bold mb-4">Add/Edit Inventory Item</h2>
      <form id="inventoryForm">
        <input type="hidden" id="itemId" name="id" value="0">
        <div class="mb-4">
          <label class="text-white">Item Name:</label>
          <input type="text" id="itemName" name="item_name" class="text-white bg-gray-800 w-full p-2 rounded" required>
        </div>
        <div class="mb-4">
          <label class="text-white">Category:</label>
          <input type="text" id="itemCategory" name="category" class="text-white bg-gray-800 w-full p-2 rounded">
        </div>
        <div class="mb-4">
          <label class="text-white">Quantity:</label>
          <input type="number" id="itemQuantity" name="quantity" class="text-white bg-gray-800 w-full p-2 rounded" required>
        </div>
        <div class="mb-4">
          <label class="text-white">Unit:</label>
          <input type="text" id="itemUnit" name="unit" class="text-white bg-gray-800 w-full p-2 rounded" value="piece">
        </div>
        <div class="mb-4">
          <label class="text-white">Min Stock Level:</label>
          <input type="number" id="itemMinStock" name="min_stock_level" class="text-white bg-gray-800 w-full p-2 rounded"
            value="10">
        </div>
        <div class="mb-4">
          <label class="text-white">Supplier:</label>
          <input type="text" id="itemSupplier" name="supplier" class="text-white bg-gray-800 w-full p-2 rounded">
        </div>
        <button type="button" onclick="saveInventoryItem()"
          class="bg-[#baa383] text-white px-6 py-2 rounded">Save</button>
        <button type="button" onclick="hideAddForm()"
          class="bg-gray-500 text-white px-6 py-2 rounded ml-2">Cancel</button>
      </form>
    </div>

    <div id="inventoryList" class="text-white">
      <p>Loading inventory items...</p>
    </div>
  </div>

  <script>
    let allItems = [];

    function loadInventory() {
      fetch('api/admin/manage_inventory.php?action=list')
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            allItems = data.items;
            displayInventory(allItems);
          }
        })
        .catch(error => {
          document.getElementById('inventoryList').innerHTML = '<p class="text-red-400">Error loading inventory.</p>';
        });
    }

    function displayInventory(items) {
      let html = `
          <table class="w-full border-1 border-white">
            <thead>
              <tr class="bg-gray-700">
                <th class="border-1 p-3">ID</th>
                <th class="border-1 p-3">Item Name</th>
                <th class="border-1 p-3">Category</th>
                <th class="border-1 p-3">Quantity</th>
                <th class="border-1 p-3">Unit</th>
                <th class="border-1 p-3">Min Stock</th>
                <th class="border-1 p-3">Supplier</th>
                <th class="border-1 p-3">Actions</th>
              </tr>
            </thead>
            <tbody>
        `;

      items.forEach(item => {
        const lowStock = item.quantity <= item.min_stock_level;
        html += `
            <tr class="hover:bg-gray-500 ${lowStock ? 'bg-red-900' : ''}">
              <td class="border-1 p-3">${item.id}</td>
              <td class="border-1 p-3">${item.item_name}</td>
              <td class="border-1 p-3">${item.category || '-'}</td>
              <td class="border-1 p-3">${item.quantity}</td>
              <td class="border-1 p-3">${item.unit}</td>
              <td class="border-1 p-3">${item.min_stock_level}</td>
              <td class="border-1 p-3">${item.supplier || '-'}</td>
              <td class="border-1 p-3">
                <button onclick="editItem(${item.id})" class="text-[#baa383] hover:underline">Edit</button> |
                <button onclick="deleteItem(${item.id})" class="text-red-400 hover:underline">Delete</button>
              </td>
            </tr>
          `;
      });

      html += `
            </tbody>
          </table>
        `;

      document.getElementById('inventoryList').innerHTML = html;
    }

    function filterTable() {
      const searchTerm = document.getElementById('searchInput').value.toLowerCase();
      const filtered = allItems.filter(item => 
        item.item_name.toLowerCase().includes(searchTerm) || 
        (item.category && item.category.toLowerCase().includes(searchTerm))
      );
      displayInventory(filtered);
    }

    function showAddForm() {
      document.getElementById('addForm').classList.remove('hidden');
      document.getElementById('itemId').value = '0';
      document.getElementById('inventoryForm').reset();
    }

    function hideAddForm() {
      document.getElementById('addForm').classList.add('hidden');
    }

    function editItem(id) {
      fetch('api/admin/manage_inventory.php?action=list')
        .then(response => response.json())
        .then(data => {
          const item = data.items.find(i => i.id == id);
          if (item) {
            document.getElementById('itemId').value = item.id;
            document.getElementById('itemName').value = item.item_name;
            document.getElementById('itemCategory').value = item.category || '';
            document.getElementById('itemQuantity').value = item.quantity;
            document.getElementById('itemUnit').value = item.unit;
            document.getElementById('itemMinStock').value = item.min_stock_level;
            document.getElementById('itemSupplier').value = item.supplier || '';
            document.getElementById('addForm').classList.remove('hidden');
          }
        });
    }

    function saveInventoryItem() {
      const formData = new FormData();
      const id = document.getElementById('itemId').value;
      formData.append('action', id == '0' ? 'create' : 'update');
      formData.append('id', id);
      formData.append('item_name', document.getElementById('itemName').value);
      formData.append('category', document.getElementById('itemCategory').value);
      formData.append('quantity', document.getElementById('itemQuantity').value);
      formData.append('unit', document.getElementById('itemUnit').value);
      formData.append('min_stock_level', document.getElementById('itemMinStock').value);
      formData.append('supplier', document.getElementById('itemSupplier').value);

      fetch('api/admin/manage_inventory.php', {
        method: 'POST',
        body: formData
      })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            alert(data.message);
            hideAddForm();
            loadInventory();
          } else {
            alert(data.message);
          }
        });
    }

    function deleteItem(id) {
      if (!confirm('Are you sure you want to delete this item?')) {
        return;
      }

      const formData = new FormData();
      formData.append('action', 'delete');
      formData.append('id', id);

      fetch('api/admin/manage_inventory.php', {
        method: 'POST',
        body: formData
      })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            alert(data.message);
            loadInventory();
          } else {
            alert(data.message);
          }
        });
    }

    loadInventory();
  </script>
</body>

</html>