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
  <title>Admin Reservations - The Silver Platter</title>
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
    <h1 class="text-3xl text-white font-bold mb-6">Reservations</h1>

    <div class="mb-4">
      <label class="text-white mr-4">Filter:</label>
      <select id="statusFilter" class="text-black p-2 rounded" onchange="loadReservations()">
        <option value="all">All</option>
        <option value="pending">Pending</option>
        <option value="confirmed">Confirmed</option>
        <option value="cancelled">Cancelled</option>
        <option value="completed">Completed</option>
      </select>
    </div>

    <div id="reservationsList" class="text-white">
      <p>Loading reservations...</p>
    </div>
  </div>

  <script>
    function loadReservations() {
      const status = document.getElementById('statusFilter').value;
      const listDiv = document.getElementById('reservationsList');

      fetch(`api/employee/get_reservations.php?status=${status}`)
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            if (data.reservations.length === 0) {
              listDiv.innerHTML = '<p>No reservations found.</p>';
              return;
            }

            let html = `
                <table class="w-full border-1 border-white">
                  <thead>
                    <tr class="bg-gray-700">
                      <th class="border-1 p-3">ID</th>
                      <th class="border-1 p-3">Name</th>
                      <th class="border-1 p-3">Email</th>
                      <th class="border-1 p-3">Phone</th>
                      <th class="border-1 p-3">Persons</th>
                      <th class="border-1 p-3">Date</th>
                      <th class="border-1 p-3">Time</th>
                      <th class="border-1 p-3">Status</th>
                      <th class="border-1 p-3">Actions</th>
                      <th class="border-1 p-3">Reminder</th>
                    </tr>
                  </thead>
                  <tbody>
              `;

            data.reservations.forEach(res => {
              html += `
                  <tr class="hover:bg-gray-500">
                    <td class="border-1 p-3">#${res.id}</td>
                    <td class="border-1 p-3">${res.name}</td>
                    <td class="border-1 p-3">${res.email}</td>
                    <td class="border-1 p-3">${res.phone}</td>
                    <td class="border-1 p-3">${res.persons}</td>
                    <td class="border-1 p-3">${res.reservation_date}</td>
                    <td class="border-1 p-3">${res.reservation_time}</td>
                    <td class="border-1 p-3">
                      <select onchange="updateStatus(${res.id}, this.value)" class="text-black">
                        <option value="pending" ${res.status === 'pending' ? 'selected' : ''}>Pending</option>
                        <option value="confirmed" ${res.status === 'confirmed' ? 'selected' : ''}>Confirmed</option>
                        <option value="cancelled" ${res.status === 'cancelled' ? 'selected' : ''}>Cancelled</option>
                        <option value="completed" ${res.status === 'completed' ? 'selected' : ''}>Completed</option>
                      </select>
                    </td>
                    <td class="border-1 p-3">
                      ${res.special_requests ? `<p class="text-sm">${res.special_requests}</p>` : '-'}
                    </td>
                    <td class="border-1 p-3 text-center">
                      <button onclick="sendReminder(${res.id})" class="bg-blue-600 hover:bg-blue-800 px-2 py-1 rounded text-sm ${res.reminder_sent == 1 ? 'opacity-50 text-gray-300' : 'text-white'}">
                        ${res.reminder_sent == 1 ? 'Sent' : 'Send'}
                      </button>
                    </td>
                  </tr>
                `;
            });

            html += `
                  </tbody>
                </table>
              `;

            listDiv.innerHTML = html;
          }
        })
        .catch(error => {
          listDiv.innerHTML = '<p class="text-red-400">Error loading reservations.</p>';
        });
    }

    function updateStatus(id, status) {
      const formData = new FormData();
      formData.append('reservation_id', id);
      formData.append('status', status);

      fetch('api/employee/update_reservation_status.php', {
        method: 'POST',
        body: formData
      })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            alert('Reservation status updated');
            loadReservations();
          } else {
            alert(data.message);
          }
        });
    }

    function sendReminder(id) {
      const formData = new FormData();
      formData.append('reservation_id', id);

      const btn = event.currentTarget;
      const originalText = btn.innerText;
      btn.disabled = true;
      btn.innerText = 'Wait...';

      fetch('api/employee/send_reservation_reminder.php', {
        method: 'POST',
        body: formData
      })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            alert('Reminder sent!');
            loadReservations();
          } else {
            alert(data.message);
            btn.disabled = false;
            btn.innerText = originalText;
          }
        })
        .catch(error => {
          console.error('Error:', error);
          btn.disabled = false;
          btn.innerText = originalText;
        });
    }

    loadReservations();
  </script>
</body>

</html>