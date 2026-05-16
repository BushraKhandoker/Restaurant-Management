<?php require_once 'config/session.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>The Silver Platter</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300..700;1,300..700&display=swap"
    rel="stylesheet" />
  <link rel="stylesheet" href="style.css" />
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="background">
  <nav>
    <div class="flex justify-evenly p-6">
      <!-- <div class="text-white">
        <a href="./index.php" class="hover:underline">Home</a>
      </div> -->
      <div class="flex items-center gap-3">
        <img src="assets/silverplatterlogo.png" alt="Logo" class="h-14 w-auto drop-shadow-lg">
        <div>
          <p class="text-white text-2xl font-bold tracking-wider italic">The Silver Platter</p>
          <p class="text-white text-[10px] opacity-70 text-center uppercase tracking-widest">Est. 2024</p>
        </div>
      </div>
      <?php if (isLoggedIn()): ?>
        <div class="text-white">
          <span class="mr-4">Welcome,
            <?php echo htmlspecialchars(getUserName()); ?>!</span>
          <a href="./Yourprofile.php" class="text-white hover:underline mr-4">My Profile</a>
          <a href="./cart.php"
            class="text-white border-2 rounded-full hover:bg-white hover:text-black hover:cursor-pointer border-white h-10 w-30 text-center pt-1 px-4 inline-block">
            View Cart
          </a>
        </div>
        <div
          class="text-white border-2 rounded-full hover:bg-white hover:text-black hover:cursor-pointer border-white h-10 w-30 text-center pt-1">
          <a href="auth/logout.php">Logout</a>
        </div>
      <?php else: ?>
        <div
          class="text-white border-2 rounded-full hover:bg-white hover:text-black hover:cursor-pointer border-white h-10 w-30 text-center pt-1">
          <a href="./login.html" target="_main">Login</a>
        </div>
        <div
          class="text-white border-2 rounded-full hover:bg-white hover:text-black hover:cursor-pointer border-white h-10 w-30 text-center pt-1">
          <a href="./cart.php" target="_main">View cart</a>
        </div>
      <?php endif; ?>
    </div>
  </nav>
  <hr class="border-white" />
  <div class="text-white">
    <ul class="flex justify-evenly px-60 m-10 font-bold">
      <li class="hover:underline hover:cursor-pointer">
        <a href="./index.php" class="hover:underline">Home</a>
      </li>
      <li class="hover:underline hover:cursor-pointer">
        <a href="./location.html" target="_main">Location</a>
      </li>
      <!-- <li class="hover:underline hover:cursor-pointer">Private Dining</li> -->
      <li class="hover:underline hover:cursor-pointer">
        <a href="./about.html">About</a>
      </li>
      <li class="hover:underline hover:cursor-pointer">
        <a href="./blog.html">Blog</a>
      </li>
      <li class="hover:underline hover:cursor-pointer">
        <a href="./contact.php" target="_main">Contact</a>
      </li>
      <li class="hover:underline hover:cursor-pointer">
        <a href="./reservation.php">Reservation </a>
      </li>
    </ul>
  </div>
  <hr class="border-white" />
  <div class="text-white text-center py-10">
    <p class="extra text-9xl italic">Welcome to</p>
    <p class="extra text-7xl font-bold pt-4 tracking-widest uppercase">The Silver Platter</p>
    <!-- <p class="text-xl mt-4 opacity-80">Where every meal is a masterpiece</p> -->
  </div>
  <div class="text-white text-center flex justify-evenly px-80">
    <div
      class="border-2 border-white hover:-translate-y-2 duration-150 w-30 p-1 hover:bg-white hover:text-black hover:cursor-pointer">
      <a href="./reservation.php" target="_main">Reservation</a>
    </div>
    <div
      class="border-2 border-white hover:bg-white hover:text-black hover:-translate-y-2 duration-150 w-30 p-1 hover:cursor-pointer">
      <a href="./menu.php" target="_main">Menu</a>
    </div>
    <div
      class="border-2 border-white hover:bg-white hover:text-black hover:-translate-y-2 duration-150 w-30 p-1 hover:cursor-pointer">
      <p><a href="./setmenu.html" target="_main">Set Menu</a></p>
    </div>
    <div
      class="border-2 border-white hover:bg-white hover:text-black hover:-translate-y-2 duration-150 w-30 p-1 hover:cursor-pointer">
      <a href="./driinks.php" target="_main">Drinks</a>
    </div>
    <div class="border-2 border-white hover:bg-white hover:text-black hover:-translate-y-2 duration-150 w-30 p-1 hover:cursor-pointer">
      <a href="./upcoming.html" target="_main">Upcoming</a>
    </div>
  </div>
  <div class="flex justify-center items-center px-75 pt-10">
    <div class="w-40 h-0 border-1 border-white"></div>
    <p class="text-white text-sm">
      DINE IN AND TAKE AWAY AVAILABLE IN ALL OUTTETS
    </p>
    <div class="w-40 h-0 border-1 border-white"></div>
  </div>

  <?php if (isLoggedIn()): ?>
    <!-- User Dashboard Section -->
    <div id="userDashboard" class="bg-gray-800 m-10 p-6 rounded-lg">
      <h2 class="text-white text-3xl font-bold text-center mb-6">Your Dashboard</h2>

      <!-- Order History Section -->
      <div class="mb-8">
        <h3 class="text-white text-2xl font-bold mb-4">Order History</h3>
        <div id="orderHistory" class="text-white">
          <p>Loading order history...</p>
        </div>
      </div>

      <!-- Reservation Reminders Section -->
      <div class="mb-8">
        <h3 class="text-white text-2xl font-bold mb-4">Upcoming Reservations</h3>
        <div id="reservationReminders" class="text-white">
          <p>Loading reminders...</p>
        </div>
      </div>

      <!-- Admin Responses Section -->
      <div class="mb-8">
        <h3 class="text-white text-2xl font-bold mb-4">Messages from Admin</h3>
        <div id="adminResponses" class="text-white">
          <p>Loading messages...</p>
        </div>
      </div>
    </div>
  <?php endif; ?>

  <div class="bg-black h-100 m-10">
    <div class=" ">
      <img src="./assets/logo.png" alt="logo" class="block mx-auto pt-4 border-1 rounded-full" />
    </div>
    <p class="extra text-white text-center text-2xl pt-2 italic font-Cormorant Garamond font-bold">
      Our restaurant is committed to delivering high-quality meals crafted
      with fresh ingredients and exceptional care.
    </p>
    <pre class="extra text-white text-center text-xl italic">
With our online restaurant management system, we aim to make ordering easier, faster, and more convenient. 
          Whether you're dining in or ordering from home, we are committed to giving you exceptional service, reliable delivery
           and a memorable food experience every time.</pre>
  </div>

  <?php if (isLoggedIn()): ?>
    <script>
      // Load Order History
      function loadOrderHistory() {
        fetch('api/get_user_orders.php')
          .then(response => response.json())
          .then(data => {
            const container = document.getElementById('orderHistory');

            if (!data.success || data.orders.length === 0) {
              container.innerHTML = '<p class="text-gray-400">No orders yet.</p>';
              return;
            }

            let html = `
              <div class="overflow-x-auto">
                <table class="text-white border-1 w-full">
                  <thead>
                    <tr class="bg-gray-700">
                      <th class="border-1 p-3 text-center">Order ID</th>
                      <th class="border-1 p-3 text-center">Date</th>
                      <th class="border-1 p-3 text-center">Items</th>
                      <th class="border-1 p-3 text-center">Total Amount</th>
                      <th class="border-1 p-3 text-center">Status</th>
                      <th class="border-1 p-3 text-center">Payment Status</th>
                      <th class="border-1 p-3 text-center">Action</th>
                    </tr>
                  </thead>
                  <tbody>
            `;

            data.orders.forEach(order => {
              const orderDate = new Date(order.created_at).toLocaleDateString();
              html += `
                <tr class="hover:bg-gray-700">
                  <td class="border-1 p-3 text-center">#${order.id}</td>
                  <td class="border-1 p-3 text-center">${orderDate}</td>
                  <td class="border-1 p-3 text-center">${order.item_count} item(s)</td>
                  <td class="border-1 p-3 text-center">${parseFloat(order.total_amount).toFixed(2)} Taka</td>
                  <td class="border-1 p-3 text-center">
                    <span class="px-2 py-1 rounded ${order.status === 'completed' ? 'bg-green-600' : order.status === 'cancelled' ? 'bg-red-600' : 'bg-yellow-600'}">
                      ${order.status}
                    </span>
                  </td>
                  <td class="border-1 p-3 text-center">
                    <span class="px-2 py-1 rounded ${order.payment_status === 'completed' ? 'bg-green-600' : 'bg-yellow-600'}">
                      ${order.payment_status}
                    </span>
                  </td>
                  <td class="border-1 p-3 text-center">
                    <a href="api/generate_invoice.php?order_id=${order.id}" target="_blank" class="text-[#baa383] hover:text-[#9a8a63] underline">
                      Download Invoice
                    </a>
                  </td>
                </tr>
              `;
            });

            html += `
                  </tbody>
                </table>
              </div>
            `;

            container.innerHTML = html;
          })
          .catch(error => {
            console.error('Error:', error);
            document.getElementById('orderHistory').innerHTML = '<p class="text-red-400">Error loading order history.</p>';
          });
      }

      // Load Reservation Reminders
      function loadReservationReminders() {
        fetch('api/get_reservation_reminders.php')
          .then(response => response.json())
          .then(data => {
            const container = document.getElementById('reservationReminders');

            if (!data.success || data.reminders.length === 0) {
              container.innerHTML = '<p class="text-gray-400">No upcoming reservations.</p>';
              return;
            }

            let html = '<div class="space-y-4">';

            data.reminders.forEach(reservation => {
              const reservationDate = new Date(reservation.reservation_date).toLocaleDateString();
              const reservationTime = reservation.reservation_time.substring(0, 5);
              const isToday = reservation.reminder_type === 'today';
              const isTomorrow = reservation.reminder_type === 'tomorrow';
              const isManuallySent = reservation.reminder_sent == 1;

              const alertClass = isToday ? 'bg-red-900 border-red-500' :
                (isTomorrow ? 'bg-yellow-900 border-yellow-500' : 'bg-blue-900 border-blue-500');

              const alertText = isToday ? '⏰ TODAY' :
                (isTomorrow ? '⏰ TOMORROW' : '🔔 REMINDER');

              html += `
                <div class="border-2 ${alertClass} p-4 rounded">
                  <div class="flex justify-between items-start mb-2">
                    <div>
                      <p class="font-bold text-lg">${alertText}</p>
                      <p><strong>Date:</strong> ${reservationDate}</p>
                      <p><strong>Time:</strong> ${reservationTime}</p>
                      <p><strong>Guests:</strong> ${reservation.persons}</p>
                      <p><strong>Status:</strong> <span class="px-2 py-1 rounded ${reservation.status === 'confirmed' ? 'bg-green-600' : 'bg-yellow-600'}">${reservation.status}</span></p>
                    </div>
                  </div>
                  ${reservation.special_requests ? `
                    <p class="mt-2"><strong>Special Requests:</strong></p>
                    <p class="text-sm">${reservation.special_requests}</p>
                  ` : ''}
                </div>
              `;
            });

            html += '</div>';
            container.innerHTML = html;
          })
          .catch(error => {
            console.error('Error:', error);
            document.getElementById('reservationReminders').innerHTML = '<p class="text-red-400">Error loading reminders.</p>';
          });
      }

      // Load Admin Responses
      function loadAdminResponses() {
        fetch('api/get_user_messages.php')
          .then(response => response.json())
          .then(data => {
            const container = document.getElementById('adminResponses');

            if (!data.success || data.messages.length === 0) {
              container.innerHTML = '<p class="text-gray-400">No messages yet.</p>';
              return;
            }

            let html = '<div class="space-y-4">';

            data.messages.forEach(msg => {
              if (msg.admin_response) {
                html += `
                  <div class="border-1 border-white p-4 rounded bg-gray-700">
                    <div class="mb-2">
                      <p><strong>Subject:</strong> ${msg.subject || 'No subject'}</p>
                      <p><strong>Your Message:</strong></p>
                      <p class="bg-gray-600 p-2 rounded mt-1">${msg.message.replace(/\n/g, '<br>')}</p>
                    </div>
                    <div class="mt-3 p-3 bg-green-900 rounded">
                      <p><strong>Admin Response:</strong></p>
                      <p>${msg.admin_response.replace(/\n/g, '<br>')}</p>
                      <p class="text-sm mt-2 text-gray-300">Responded: ${new Date(msg.responded_at).toLocaleString()}</p>
                    </div>
                  </div>
                `;
              }
            });

            html += '</div>';

            if (html === '<div class="space-y-4"></div>') {
              container.innerHTML = '<p class="text-gray-400">No responses from admin yet.</p>';
            } else {
              container.innerHTML = html;
            }
          })
          .catch(error => {
            console.error('Error:', error);
            document.getElementById('adminResponses').innerHTML = '<p class="text-red-400">Error loading messages.</p>';
          });
      }

      // Load data on page load
      loadOrderHistory();
      loadReservationReminders();
      loadAdminResponses();
    </script>
  <?php endif; ?>
</body>

</html>