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
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Employee Dashboard - The Silver Platter</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <link rel="stylesheet" href="./style.css" />
</head>

<body class="Employee">
  <nav>
    <div class="flex justify-evenly p-6">
      <!-- <div class="text-white">Menu</div> -->
      <!-- <div class="text-white">
        <a href="./employee.php">Back to main page</a>
      </div> -->
      <div>
        <div class="flex items-center gap-2">
          <img src="assets/silverplatterlogo.png" alt="Logo" class="h-10 w-auto">
          <p class="text-white text-xl font-bold">The Silver Platter</p>
        </div>
          <p class="text-white text-[10px] opacity-70 text-center uppercase tracking-widest">Est. 2024</p>
      </div>
      <div class="text-white border-2 border-white rounded-full h-10 w-30 text-center pt-1">
        <a href="auth/logout.php">Logout</a>
      </div>
    </div>
  </nav>
  <hr class="border-1 border-white" />
  <div class="container flex p-3">
    <div class="sidebar w-80 h-130 bg-gray-500 rounded-full text-center flex flex-col items-center">
      <div class="border-b pt-20">
        <p class="text-xl text-white font-bold hover:scale-105 py-3">
          <a href="./Yourprofile.php" target="_main">Your Profile</a>
        </p>
      </div>
      <div class="border-b">
        <p class="text-xl text-white font-bold hover:scale-105 py-3">
          <a href="./pending.php" target="_main">Pending Orders</a>
        </p>
      </div>
      <div class="border-b">
        <p class="text-xl text-white font-bold hover:scale-105 py-3">
          <a href="./all_orders.php" target="_main">All Order History</a>
        </p>
      </div>
      <div class="border-b hover:scale-105 py-3">
        <a href="./employee_inventory_request.php" class="text-xl text-white font-bold">Request Inventory</a>
      </div>
      <div class="border-b hover:scale-105 py-3">
        <a href="./employee_problem_report.php" class="text-xl text-white font-bold">Report a Problem</a>
      </div>
      <div class="border-b hover:scale-105 py-3">
        <a href="./employee_reservations.php" class="text-xl text-white font-bold">Reservations</a>
      </div>
      <!-- <div class="border-b hover:scale-105 py-3">
        <a href="./employee_problem_reports.php" class="text-xl text-white font-bold">Problem Reports</a>
      </div>
      <div class="border-b hover:scale-105 py-3">
        <a href="./employee_inventory_requests.php" class="text-xl text-white font-bold">Inventory
          Requests</a>
      </div> -->
      <div class="border-b hover:scale-105 py-3">
        <a href="./employee_messages.php?type=all" class="text-xl text-white font-bold">View Responses</a>
      </div>
    </div>

    <div class="content h-90 mt-20 ml-4 grid grid-cols-3 gap-6">
      <div class="pl-3 border-2 text-center border-white rounded-xl hover:text-white hover:bg-black hover:scale-105">
        <p class="text-white text-l p-10 font-bold">
          <a href="./all_orders.php">Total Delivery History</a>
        </p>
      </div>

      <div class="pl-3 border-2 text-center border-white rounded-xl hover:text-white hover:bg-black hover:scale-105">
        <p class="text-white text-l p-10">
          <a href="./pending.php" target="_main">Pending Orders</a>
        </p>
      </div>

      <div class="border-2 text-center border-white rounded-xl hover:text-white hover:bg-black hover:scale-105">
        <p class="text-white text-l p-10">
          <a href="./completed.php" target="_main">Completed Orders</a>
        </p>
      </div>

      <div class="border-2 text-center border-white rounded-xl hover:text-white hover:bg-black hover:scale-105">
        <p class="text-white text-l p-10">
          <a href="./employee_inventory_requests.php" target="_main">Inventory Requests Response</a>
        </p>
      </div>

      <div class="border-2 text-center border-white rounded-xl hover:text-white hover:bg-black hover:scale-105">
        <p class="text-white text-l p-10">
          <a href="./employee_problem_reports.php" target="_main">Response to Reported Problem</a>
        </p>
      </div>
      <div class="border-2 text-center border-white rounded-xl hover:text-white hover:bg-black hover:scale-105">
        <p class="text-white text-l p-10">
          <a href="./employee_reservations.php" target="_main">Response to Reservation</a>
        </p>
      </div>
    </div>
  </div>
</body>

</html>