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
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Request Inventory - The Silver Platter</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <link rel="stylesheet" href="style.css">
</head>

<body class="Employee">
  <nav>
    <div class="flex justify-between items-center p-6 text-white">
      <a href="./employee.php" class="hover:text-[#baa383]">← Back to Dashboard</a>
      <div class="flex items-center gap-2">
        <img src="assets/silverplatterlogo.png" alt="Logo" class="h-10 w-auto">
        <span class="text-xl font-bold">The Silver Platter</span>
      </div>
      <a href="auth/logout.php" class="hover:text-[#baa383]">Logout</a>
    </div>
  </nav>
  <hr class="border-1 border-white" />

  <div class="bg-gray-600 h-auto min-h-100 m-10 mx-20 p-6">
    <h1 class="text-3xl text-white font-bold mb-6">Request Inventory</h1>

    <form id="requestForm" class="text-white">
      <div class="mb-4">
        <label class="block mb-2">Item Name:</label>
        <input type="text" name="item_name" class="text-black w-full p-2 rounded" required>
      </div>
      <div class="mb-4">
        <label class="block mb-2">Quantity Needed:</label>
        <input type="text" name="quantity" class="text-black w-full p-2 rounded" required>
      </div>
      <div class="mb-4">
        <label class="block mb-2">Message/Notes:</label>
        <textarea name="message" class="text-black w-full p-2 rounded" rows="4"
          placeholder="Any additional information..."></textarea>
      </div>
      <button type="button" onclick="submitRequest()" class="bg-[#baa383] text-white px-6 py-2 rounded">Submit
        Request</button>
    </form>

    <div id="messageDiv" class="mt-4 text-white"></div>
  </div>

  <script>
    function submitRequest() {
      const form = document.getElementById('requestForm');
      const formData = new FormData(form);
      const messageDiv = document.getElementById('messageDiv');

      messageDiv.innerHTML = '<p>Submitting request...</p>';

      fetch('api/employee/submit_inventory_request.php', {
        method: 'POST',
        body: formData
      })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            messageDiv.innerHTML = '<p class="text-green-400 mb-2">' + data.message + '</p><p class="text-white">You can view responses to your requests <a href="./employee_inventory_requests.php" class="text-blue-400 underline">here</a> or check <a href="./employee_messages.php?type=inventory_request" class="text-blue-400 underline">all your messages</a>.</p>';
            form.reset();
          } else {
            messageDiv.innerHTML = '<p class="text-red-400">' + data.message + '</p>';
          }
        })
        .catch(error => {
          messageDiv.innerHTML = '<p class="text-red-400">Error submitting request.</p>';
        });
    }
  </script>
</body>

</html>