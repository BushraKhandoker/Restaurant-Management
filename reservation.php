<?php require_once 'config/session.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Reservation - The Silver Platter</title>
  <link rel="stylesheet" href="style.css" />
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="Reservation">
  <nav>
    <div class="flex justify-evenly p-6">
      <div class="text-white">
        <a href="./index.php" target="_main">Back to home</a>
      </div>
      <div class="flex items-center gap-2">
        <img src="assets/silverplatterlogo.png" alt="Logo" class="h-10 w-auto">
        <p class="text-white text-xl font-bold">The Silver Platter</p>
      </div>
      <?php if (isLoggedIn()): ?>
        <div
          class="text-white border-2 border-white h-10 w-30 text-center pt-1 rounded-full hover:bg-white hover:text-black">
          <a href="auth/logout.php">Logout</a>
        </div>
      <?php else: ?>
        <div
          class="text-white border-2 border-white h-10 w-30 text-center pt-1 rounded-full hover:bg-white hover:text-black">
          <a href="./login.html">Login</a>
        </div>
      <?php endif; ?>
    </div>
  </nav>
  <hr class="border-white" />
  <div class="text-white">
    <ul class="flex justify-evenly px-60 m-10 font-bold">
      <li class="hover:underline hover:cursor-pointer">
        <a href="./index.php" target="_main">Home</a>
      </li>
      <li class="hover:underline hover:cursor-pointer">
        <a href="./location.html" target="_main">Location</a>
      </li>
      <li class="hover:underline hover:cursor-pointer"><a href="./about.html">About</a></li>
      <li class="hover:underline hover:cursor-pointer"><a href="./blog.html">Blog</a></li>
      <li class="hover:underline hover:cursor-pointer">
        <a href="./contact.php" target="_main">Contact</a>
      </li>
      <li class="hover:underline hover:cursor-pointer">
        <a href="./reservation.php">Reservation </a>
      </li>
    </ul>
  </div>
  <hr class="border-white" />
  <div class="text-white">
    <p class="extra text-center text-7xl pt-4">ENJOY AN EXCEPTIONAL</p>
    <p class="extra text-center text-5xl pb-10">JOURNY OF TASTE</p>
  </div>
  <div class="flex items-center px-90 pt-4">
    <div class="w-40 h-0 border-1 border-white"></div>
    <p class="text-white text-center">MAKE ONLINE RESERVATION</p>
    <div class="w-40 h-0 border-1 border-white"></div>
  </div>
  <div class="bg-black h-auto min-h-150 m-10">
    <p class="extra text-center text-white text-4xl pt-4">
      Host Your Privat Event & Parties With Us
    </p>
    <p class="text-white text-center pt-2 text-xl">
      Whether it's a Perties,Birthday Celebration,Private fuctions oe Award
      Ceremony. We can accomodate your all events
    </p>
    <p class="text-4xl text-center text-white pt-2">
      Enter information for reseervation
    </p>
    <div class="grid grid-cols-2 gap-6 mx-10 p-6">
      <!-- Left: Reservation Form -->
      <div class="border-white border-1 rounded-xl p-6">
        <h3 class="text-white text-2xl font-bold mb-4">Make New Reservation</h3>
        <form id="reservationForm" class="flex flex-col gap-4">
          <div>
            <input type="text" name="name" placeholder="Enter name"
              class="text-white w-full border-b text-center bg-transparent p-2"
              value="<?php echo isLoggedIn() ? htmlspecialchars(getUserName()) : ''; ?>" required />
          </div>
          <div>
            <input type="email" name="email" placeholder="Email Address"
              class="text-white w-full border-b text-center bg-transparent p-2" required />
          </div>
          <div>
            <input type="tel" name="phone" placeholder="Phone Number"
              class="text-white w-full border-b text-center bg-transparent p-2" required />
          </div>
          <div>
            <input type="number" name="persons" placeholder="Enter Total Person"
              class="text-white w-full border-b text-center bg-transparent p-2" min="1" required />
          </div>
          <div>
            <input type="date" name="reservation_date" placeholder="Date"
              class="text-white w-full border-b text-center bg-transparent p-2" min="<?php echo date('Y-m-d'); ?>"
              required />
          </div>
          <div>
            <input type="time" name="reservation_time" placeholder="time"
              class="text-white w-full border-b text-center bg-transparent p-2" required />
          </div>
          <div>
            <p class="text-white mb-2">Special requests</p>
            <textarea name="special_requests" class="text-white border-b w-full bg-transparent p-2"
              placeholder="Enter requirements" rows="3"></textarea>
          </div>
          <div>
            <button type="button" onclick="submitReservation()"
              class="text-white bg-[#baa383] w-full h-10 hover:scale-105">
              Make Reservation
            </button>
          </div>
          <div id="reservationMessage" class="text-center text-white"></div>
        </form>
      </div>

      <!-- Right: Reservation History -->
      <div class="border-white border-1 rounded-xl p-6">
        <h3 class="text-white text-2xl font-bold mb-4">Your Reservation History</h3>
        <div id="reservationHistory" class="text-white">
          <?php if (isLoggedIn()): ?>
            <p>Loading reservations...</p>
          <?php else: ?>
            <p class="text-gray-400">Please login to view your reservation history.</p>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>

  <script>
    function submitReservation() {
      const form = document.getElementById('reservationForm');
      const formData = new FormData(form);
      const messageDiv = document.getElementById('reservationMessage');

      messageDiv.innerHTML = '<p>Submitting reservation...</p>';

      fetch('api/create_reservation.php', {
        method: 'POST',
        body: formData
      })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            messageDiv.innerHTML = '<p class="text-green-400">' + data.message + '</p>';
            form.reset();
            // Reload reservation history
            loadReservationHistory();
          } else {
            messageDiv.innerHTML = '<p class="text-red-400">' + data.message + '</p>';
          }
        })
        .catch(error => {
          messageDiv.innerHTML = '<p class="text-red-400">Error submitting reservation. Please try again.</p>';
        });
    }

    function loadReservationHistory() {
      <?php if (isLoggedIn()): ?>
        fetch('api/get_user_reservations.php')
          .then(response => response.json())
          .then(data => {
            const container = document.getElementById('reservationHistory');

            if (!data.success || data.reservations.length === 0) {
              container.innerHTML = '<p class="text-gray-400">No reservations yet.</p>';
              return;
            }

            let html = '<div class="space-y-4 max-h-96 overflow-y-auto">';

            data.reservations.forEach(reservation => {
              const statusClass = reservation.status === 'confirmed' ? 'bg-green-600' :
                reservation.status === 'cancelled' ? 'bg-red-600' :
                  reservation.status === 'completed' ? 'bg-blue-600' : 'bg-yellow-600';

              const reservationDate = new Date(reservation.reservation_date).toLocaleDateString();
              const reservationTime = reservation.reservation_time.substring(0, 5);

              html += `
                <div class="border-1 border-white p-4 rounded bg-gray-800">
                  <div class="flex justify-between items-start mb-2">
                    <div>
                      <p><strong>Date:</strong> ${reservationDate}</p>
                      <p><strong>Time:</strong> ${reservationTime}</p>
                      <p><strong>Persons:</strong> ${reservation.persons}</p>
                    </div>
                    <span class="px-2 py-1 rounded ${statusClass} text-sm">
                      ${reservation.status}
                    </span>
                  </div>
                  ${reservation.special_requests ? `
                    <p class="mt-2"><strong>Special Requests:</strong></p>
                    <p class="text-sm text-gray-300">${reservation.special_requests}</p>
                  ` : ''}
                  <p class="text-xs text-gray-400 mt-2">
                    Created: ${new Date(reservation.created_at).toLocaleString()}
                  </p>
                </div>
              `;
            });

            html += '</div>';
            container.innerHTML = html;
          })
          .catch(error => {
            console.error('Error:', error);
            document.getElementById('reservationHistory').innerHTML = '<p class="text-red-400">Error loading reservations.</p>';
          });
      <?php endif; ?>
    }

    // Load reservation history on page load
    <?php if (isLoggedIn()): ?>
      loadReservationHistory();
    <?php endif; ?>
  </script>
</body>

</html>