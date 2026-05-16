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
  <title>Menu Management - The Silver Platter</title>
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
    <h1 class="text-3xl text-white font-bold mb-6">Manage Menu</h1>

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
      <h2 class="text-xl text-white font-bold mb-4">Add/Edit Menu Item</h2>
      <form id="menuForm">
        <input type="hidden" id="itemId" name="id" value="0">
        <div class="mb-4">
          <label class="text-white">Name:</label>
          <input type="text" id="itemName" name="name" class="text-white w-full p-2 rounded" required>
        </div>
        <div class="mb-4">
          <label class="text-white">Description:</label>
          <textarea id="itemDescription" name="description" class="text-white w-full p-2 rounded" rows="3"></textarea>
        </div>
        <div class="mb-4">
          <label class="text-white">Price:</label>
          <input type="number" id="itemPrice" name="price" step="0.01" class="text-white w-full p-2 rounded" required>
        </div>
        <div class="mb-4">
          <label class="text-white">Category:</label>
          <select id="itemCategory" name="category" class="text-black w-full p-2 rounded" required>
            <option value="burger">Burger</option>
            <option value="pasta">Pasta</option>
            <option value="pizza">Pizza</option>
            <option value="salad">Salad</option>
            <option value="appetizer">Appetizer</option>
            <option value="fresh juice">Fresh Juice</option>
            <option value="milk shakes">Milk Shakes</option>
            <option value="coffee">Coffee</option>
            <option value="lassi">Lassi</option>            
          
          </select>
        </div>
        <div class="mb-4">
          <label class="text-white">Ingredients:</label>
          <textarea id="itemIngredients" name="ingredients" class="text-white w-full p-2 rounded" rows="2"></textarea>
        </div>
        <div class="mb-4">
          <label class="text-white">Product Image (required):</label>
          <input type="file" id="itemImage" name="image_file" class="text-white w-full p-2 rounded" accept="image/*" required>
          <small class="text-gray-300">Allowed formats: JPG, PNG, GIF. Max size: 5MB</small>
          <div id="imagePreview" class="mt-2"></div>
        </div>
        <button type="button" onclick="saveMenuItem()" class="bg-[#baa383] text-white px-6 py-2 rounded">Save</button>
        <button type="button" onclick="hideAddForm()"
          class="bg-gray-500 text-white px-6 py-2 rounded ml-2">Cancel</button>
      </form>
    </div>

    <div id="menuList" class="text-white">
      <p>Loading menu items...</p>
    </div>
  </div>

  <script>
    let allItems = [];

    function loadMenu() {
      fetch('api/admin/manage_menu.php?action=list')
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            allItems = data.items;
            displayMenu(allItems);
          }
        })
        .catch(error => {
          document.getElementById('menuList').innerHTML = '<p class="text-red-400">Error loading menu.</p>';
        });
    }

    function displayMenu(items) {
      let html = `
          <table class="w-full border-1 border-white">
            <thead>
              <tr class="bg-gray-700">
                <th class="border-1 p-3">ID</th>
                <th class="border-1 p-3">Name</th>
                <th class="border-1 p-3">Category</th>
                <th class="border-1 p-3">Price</th>
                <th class="border-1 p-3">Actions</th>
              </tr>
            </thead>
            <tbody>
        `;

      items.forEach(item => {
        html += `
            <tr class="hover:bg-gray-500">
              <td class="border-1 p-3">${item.id}</td>
              <td class="border-1 p-3">${item.name}</td>
              <td class="border-1 p-3">${item.category}</td>
              <td class="border-1 p-3">${parseFloat(item.price).toFixed(2)} Taka</td>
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

      document.getElementById('menuList').innerHTML = html;
    }

    function filterTable() {
      const searchTerm = document.getElementById('searchInput').value.toLowerCase();
      const filtered = allItems.filter(item => 
        item.name.toLowerCase().includes(searchTerm) || 
        item.category.toLowerCase().includes(searchTerm)
      );
      displayMenu(filtered);
    }

    function showAddForm() {
      document.getElementById('addForm').classList.remove('hidden');
      document.getElementById('itemId').value = '0';
      document.getElementById('menuForm').reset();
      document.getElementById('imagePreview').innerHTML = '';
      document.getElementById('itemImage').required = true;
    }

    function hideAddForm() {
      document.getElementById('addForm').classList.add('hidden');
    }

    // Preview image before upload
    document.addEventListener('DOMContentLoaded', function() {
      const imageInput = document.getElementById('itemImage');
      if (imageInput) {
        imageInput.addEventListener('change', function(e) {
          const file = e.target.files[0];
          if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
              document.getElementById('imagePreview').innerHTML = `
                <img src="${event.target.result}" alt="Preview" style="max-width: 200px; max-height: 150px; border-radius: 4px;">
              `;
            };
            reader.readAsDataURL(file);
          }
        });
      }
    });

    function editItem(id) {
      fetch('api/admin/manage_menu.php?action=list')
        .then(response => response.json())
        .then(data => {
          const item = data.items.find(i => i.id == id);
          if (item) {
            document.getElementById('itemId').value = item.id;
            document.getElementById('itemName').value = item.name;
            document.getElementById('itemDescription').value = item.description || '';
            document.getElementById('itemPrice').value = item.price;
            document.getElementById('itemCategory').value = item.category;
            document.getElementById('itemIngredients').value = item.ingredients || '';
            document.getElementById('itemImage').required = false;
            
            // Show current image if exists
            if (item.image_path) {
              document.getElementById('imagePreview').innerHTML = `
                <div>
                  <p class="text-gray-300 text-sm mb-2">Current image:</p>
                  <img src="${item.image_path}" alt="Current" style="max-width: 200px; max-height: 150px; border-radius: 4px;">
                </div>
              `;
            } else {
              document.getElementById('imagePreview').innerHTML = '';
            }
            
            document.getElementById('addForm').classList.remove('hidden');
          }
        });
    }

    function saveMenuItem() {
      const id = document.getElementById('itemId').value;
      const imageInput = document.getElementById('itemImage');
      
      // Validate that image is provided for new items
      if (id == '0' && !imageInput.files.length) {
        alert('Please select an image file');
        return;
      }
      
      // Validate file size (5MB max)
      if (imageInput.files.length > 0) {
        const file = imageInput.files[0];
        if (file.size > 5 * 1024 * 1024) {
          alert('Image file is too large. Max size: 5MB');
          return;
        }
      }

      const formData = new FormData();
      formData.append('action', id == '0' ? 'create' : 'update');
      formData.append('id', id);
      formData.append('name', document.getElementById('itemName').value);
      formData.append('description', document.getElementById('itemDescription').value);
      formData.append('price', document.getElementById('itemPrice').value);
      formData.append('category', document.getElementById('itemCategory').value);
      formData.append('ingredients', document.getElementById('itemIngredients').value);
      
      // Add file if selected
      if (imageInput.files.length > 0) {
        formData.append('image_file', imageInput.files[0]);
      }

      fetch('api/admin/manage_menu.php', {
        method: 'POST',
        body: formData
      })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            alert(data.message);
            hideAddForm();
            loadMenu();
          } else {
            alert(data.message);
          }
        })
        .catch(error => {
          alert('Error: ' + error);
        });
    }

    function deleteItem(id) {
      if (!confirm('Are you sure you want to delete this item?')) {
        return;
      }

      const formData = new FormData();
      formData.append('action', 'delete');
      formData.append('id', id);

      fetch('api/admin/manage_menu.php', {
        method: 'POST',
        body: formData
      })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            alert(data.message);
            loadMenu();
          } else {
            alert(data.message);
          }
        });
    }

    loadMenu();
  </script>
</body>

</html>