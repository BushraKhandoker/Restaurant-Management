<?php
require_once '../config/session.php';
$is_logged_in = isLoggedIn();
$user_name = getUserName();
?>

<nav>
  <div class="flex justify-evenly p-6">
    <div class="text-white">
      <a href="./index.html" class="hover:underline">Home</a>
    </div>
    <div>
      <p class="text-white text-center">Resturant Name</p>
      <p class="text-white text-center">Establish date</p>
    </div>
    <?php if ($is_logged_in): ?>
      <div class="text-white">
        <span class="mr-4">Welcome, <?php echo htmlspecialchars($user_name); ?>!</span>
        <a href="./cart.html" class="text-white border-2 rounded-full hover:bg-white hover:text-black hover:cursor-pointer border-white h-10 w-30 text-center pt-1 px-4 inline-block">
          View Cart
        </a>
      </div>
      <div class="text-white border-2 rounded-full hover:bg-white hover:text-black hover:cursor-pointer border-white h-10 w-30 text-center pt-1">
        <a href="../auth/logout.php">Logout</a>
      </div>
    <?php else: ?>
      <div class="text-white border-2 rounded-full hover:bg-white hover:text-black hover:cursor-pointer border-white h-10 w-30 text-center pt-1">
        <a href="./login.html" target="_main">Login</a>
      </div>
      <div class="text-white border-2 rounded-full hover:bg-white hover:text-black hover:cursor-pointer border-white h-10 w-30 text-center pt-1">
        <a href="./cart.html" target="_main">View cart</a>
      </div>
    <?php endif; ?>
  </div>
</nav>

