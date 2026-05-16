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
  <title>Inventory Requests - The Silver Platter</title>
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
    <h1 class="text-3xl text-white font-bold mb-6">Inventory Requests & Responses</h1>

    <div id="messagesList" class="text-white">
      <p>Loading requests...</p>
    </div>
  </div>

  <script>
    function loadMessages() {
      const listDiv = document.getElementById('messagesList');

      fetch(`api/employee/get_messages.php?type=inventory_request`)
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            if (data.messages.length === 0) {
              listDiv.innerHTML = '<p>No inventory requests found.</p>';
              return;
            }

            let html = '<div class="space-y-4">';

            data.messages.forEach(msg => {
              html += `
                  <div class="border-1 border-white p-4 rounded">
                    <div class="flex justify-between mb-2">
                      <div>
                         <p><strong>Status:</strong> ${msg.status}</p>
                        <p><strong>Date:</strong> ${new Date(msg.created_at).toLocaleString()}</p>
                      </div>
                      <div>
                        <span class="px-2 py-1 rounded ${msg.status === 'pending' ? 'bg-yellow-600' : 'bg-green-600'}">${msg.status.charAt(0).toUpperCase() + msg.status.slice(1)}</span>
                      </div>
                    </div>
                    <p><strong>Subject:</strong> ${msg.subject || 'No subject'}</p>
                    <p class="mt-2"><strong>Your Message:</strong></p>
                    <p class="bg-gray-700 p-2 rounded">${msg.message.replace(/\n/g, '<br>')}</p>
                    ${msg.admin_response ? `
                      <div class="mt-2 p-2 bg-green-800 rounded">
                        <p><strong>Admin Response:</strong></p>
                        <p>${msg.admin_response.replace(/\n/g, '<br>')}</p>
                        <p class="text-sm mt-1">Responded: ${new Date(msg.responded_at).toLocaleString()}</p>
                      </div>
                    ` : `
                      <div class="mt-2 p-2 bg-yellow-800 rounded">
                        <p>Waiting for admin response...</p>
                      </div>
                    `}
                  </div>
                `;
            });

            html += '</div>';
            listDiv.innerHTML = html;
          }
        })
        .catch(error => {
          listDiv.innerHTML = '<p class="text-red-400">Error loading requests.</p>';
        });
    }
    
    // Initial Load
    loadMessages();

  </script>
</body>

</html>
