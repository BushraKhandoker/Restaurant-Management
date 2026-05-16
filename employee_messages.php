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
  <title>Employee Messages - The Silver Platter</title>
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
    <?php
    $pageType = $_GET['type'] ?? 'all';
    $pageTitle = 'Messages & Responses';
    if ($pageType == 'inventory_request') {
      $pageTitle = 'Inventory Requests & Responses';
    } elseif ($pageType == 'problem_report') {
      $pageTitle = 'Problem Reports & Responses';
    }
    ?>
    <h1 class="text-3xl text-white font-bold mb-6"><?php echo $pageTitle; ?></h1>

    <div class="mb-4">
      <label class="text-white mr-4">Filter by Type:</label>
      <select id="typeFilter" class="text-black p-2 rounded" onchange="loadMessages()">
        <option value="all" <?php echo $pageType == 'all' ? 'selected' : ''; ?>>All</option>
        <option value="inventory_request" <?php echo $pageType == 'inventory_request' ? 'selected' : ''; ?>>Inventory
          Requests</option>
        <option value="problem_report" <?php echo $pageType == 'problem_report' ? 'selected' : ''; ?>>Problem Reports
        </option>
      </select>
    </div>

    <div id="messagesList" class="text-white">
      <p>Loading messages...</p>
    </div>
  </div>

  <script>
    // Get initial type from URL parameter or default to 'all'
    const urlParams = new URLSearchParams(window.location.search);
    const initialType = urlParams.get('type') || '<?php echo $pageType; ?>';

    // Set initial filter value
    document.addEventListener('DOMContentLoaded', function () {
      if (initialType !== 'all') {
        document.getElementById('typeFilter').value = initialType;
      }
      loadMessages();
    });

    function loadMessages() {
      const type = document.getElementById('typeFilter').value;
      const listDiv = document.getElementById('messagesList');

      // Update URL without reload
      const newUrl = new URL(window.location);
      if (type === 'all') {
        newUrl.searchParams.delete('type');
      } else {
        newUrl.searchParams.set('type', type);
      }
      window.history.pushState({}, '', newUrl);

      fetch(`api/employee/get_messages.php?type=${type}`)
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            if (data.messages.length === 0) {
              listDiv.innerHTML = '<p>No messages found.</p>';
              return;
            }

            let html = '<div class="space-y-4">';

            data.messages.forEach(msg => {
              html += `
                  <div class="border-1 border-white p-4 rounded">
                    <div class="flex justify-between mb-2">
                      <div>
                        <p><strong>Type:</strong> <span class="px-2 py-1 rounded ${msg.type === 'inventory_request' ? 'bg-blue-600' : msg.type === 'problem_report' ? 'bg-red-600' : 'bg-gray-600'}">${msg.type.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase())}</span></p>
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
          listDiv.innerHTML = '<p class="text-red-400">Error loading messages.</p>';
        });
    }

  </script>
</body>

</html>