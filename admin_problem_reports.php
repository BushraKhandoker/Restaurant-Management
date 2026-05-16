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
  <title>Problem Reports - The Silver Platter</title>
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
    <h1 class="text-3xl text-white font-bold mb-6">Problem Reports & Contact Queries</h1>

    <div id="messagesList" class="text-white">
      <p>Loading reports...</p>
    </div>
  </div>

  <script>
    function loadMessages() {
      const listDiv = document.getElementById('messagesList');
      // Filter for both contact and problem_report types
      let url = `api/admin/manage_messages.php?action=list&type=contact,problem_report`;

      fetch(url)
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            if (data.messages.length === 0) {
              listDiv.innerHTML = '<p>No problem reports or contact queries found.</p>';
              return;
            }

            let html = '<div class="space-y-4">';

            data.messages.forEach(msg => {
              html += `
                  <div class="border-1 border-white p-4 rounded">
                    <div class="flex justify-between mb-2">
                      <div>
                        <p><strong>From:</strong> ${msg.name} (${msg.email})</p>
                        <p><strong>Type:</strong> <span class="capitalize font-bold ${msg.type === 'problem_report' ? 'text-red-400' : msg.type === 'contact' ? 'text-blue-400' : 'text-yellow-400'}">${msg.type.replace('_', ' ')}</span></p>
                        <p><strong>Status:</strong> ${msg.status}</p>
                        <p><strong>Date:</strong> ${new Date(msg.created_at).toLocaleString()}</p>
                      </div>
                      <div>
                        <span class="px-2 py-1 rounded ${msg.status === 'pending' ? 'bg-yellow-600' : 'bg-green-600'}">${msg.status}</span>
                      </div>
                    </div>
                    <p><strong>Subject:</strong> ${msg.subject || 'No subject'}</p>
                    <p class="mt-2"><strong>Message:</strong></p>
                    <p class="bg-gray-700 p-2 rounded">${msg.message.replace(/\n/g, '<br>')}</p>
                    ${msg.admin_response ? `
                      <div class="mt-2 p-2 bg-green-800 rounded">
                        <p><strong>Your Response:</strong></p>
                        <p>${msg.admin_response.replace(/\n/g, '<br>')}</p>
                        <p class="text-sm mt-1">Responded: ${new Date(msg.responded_at).toLocaleString()}</p>
                      </div>
                    ` : `
                      <div class="mt-4">
                        <textarea id="response_${msg.id}" class="text-black w-full p-2 rounded" rows="3" placeholder="Enter your response..."></textarea>
                        <button onclick="sendResponse(${msg.id})" class="bg-[#baa383] text-white px-4 py-2 rounded mt-2">Send Response</button>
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
          listDiv.innerHTML = '<p class="text-red-400">Error loading reports.</p>';
        });
    }

    function sendResponse(messageId) {
      const response = document.getElementById('response_' + messageId).value;

      if (!response.trim()) {
        alert('Please enter a response');
        return;
      }

      const formData = new FormData();
      formData.append('action', 'respond');
      formData.append('message_id', messageId);
      formData.append('response', response);

      fetch('api/admin/manage_messages.php', {
        method: 'POST',
        body: formData
      })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            alert('Response sent successfully');
            loadMessages();
          } else {
            alert(data.message);
          }
        })
        .catch(error => {
          alert('Error sending response');
        });
    }

    loadMessages();
  </script>
</body>

</html>
