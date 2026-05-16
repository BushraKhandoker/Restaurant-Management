<?php require_once 'config/session.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sign Up - The Silver Platter</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <link rel="stylesheet" href="./style.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
    integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
  <style>
    body {
      background: linear-gradient(135deg, #1a1a2e 0%, #0f3460 100%);
    }
    .signup-container {
      background: #1a1a1a;
      box-shadow: 0 25px 80px rgba(0, 0, 0, 0.4);
    }
    .logo-text {
      background: linear-gradient(135deg, #e8b04b 0%, #d4991f 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
    .form-input {
      background: rgba(255, 255, 255, 0.1);
      border: 2px solid #444;
      color: white;
      transition: all 0.3s ease;
    }
    .form-input:focus {
      background: rgba(255, 255, 255, 0.15);
      border-color: #e8b04b;
      box-shadow: 0 0 0 3px rgba(232, 176, 75, 0.1);
      outline: none;
    }
    .form-input::placeholder {
      color: #aaa;
    }
    .tab-button {
      transition: all 0.3s ease;
      position: relative;
    }
    .tab-button.active {
      background: linear-gradient(135deg, #e8b04b 0%, #d4991f 100%);
      color: white;
    }
    .tab-button.inactive {
      color: #999;
    }
    .submit-button {
      background: linear-gradient(135deg, #e8b04b 0%, #d4991f 100%);
      border: none;
      color: white;
      font-weight: 600;
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }
    .submit-button::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: rgba(255, 255, 255, 0.2);
      transition: left 0.5s ease;
    }
    .submit-button:hover::before {
      left: 100%;
    }
    .submit-button:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 30px rgba(232, 176, 75, 0.3);
    }
    .error-message {
      background: rgba(231, 76, 60, 0.2);
      border-left: 4px solid #e74c3c;
      color: #ff7675;
    }
  </style>
</head>

<body class="login bg-gray-900 min-h-screen flex items-center justify-center py-12 px-4">
  <!-- Title -->
  <div class="signup-container rounded-3xl w-full max-w-md p-10">
    <div class="text-center mb-10">
      <img src="assets/silverplatterlogo.png" alt="Logo" class="h-16 w-auto mx-auto mb-4">
      <h1 class="text-4xl font-bold logo-text mb-2">The Silver Platter</h1>
      <p class="text-gray-400 text-sm">Join our culinary family</p>
    </div>

    <!-- Tab Navigation -->
    <div class="flex gap-2 mb-8 bg-gray-800 rounded-full p-1">
      <button class="tab-button active flex-1 py-3 rounded-full text-center text-sm font-medium">
        <i class="fas fa-user-plus mr-2"></i>SIGN UP
      </button>
      <a href="./loginpage.php" class="tab-button inactive flex-1 py-3 rounded-full text-center text-sm font-medium transition">
        <i class="fas fa-sign-in-alt mr-2"></i>LOG IN
      </a>
    </div>

    <!-- Signup Form -->
    <form method="POST" action="auth/signup.php" class="space-y-5">
      <!-- Error Message -->
      <?php
        if (isset($_GET['error']) && isset($_SESSION['signup_errors'])) {
          echo '<div class="error-message p-4 rounded-lg mb-6">';
          echo '<p><i class="fas fa-exclamation-circle mr-2"></i>';
          foreach ($_SESSION['signup_errors'] as $error) {
            echo htmlspecialchars($error) . '<br>';
          }
          unset($_SESSION['signup_errors']);
          echo '</p></div>';
        }
      ?>

      <!-- Email Input -->
      <div>
        <label class="block text-sm font-medium text-white mb-2">
          <i class="fas fa-envelope mr-2 text-[#e8b04b]"></i>Email Address
        </label>
        <input type="email" name="email" placeholder="Enter your email" required
          class="form-input w-full rounded-lg py-3 px-4" />
      </div>

      <!-- User Name -->
      <div>
        <label class="block text-sm font-medium text-white mb-2">
          <i class="fas fa-user mr-2 text-[#e8b04b]"></i>Full Name
        </label>
        <input type="text" name="name" placeholder="Enter your full name" required
          class="form-input w-full rounded-lg py-3 px-4" />
      </div>

      <!-- Phone Number -->
      <div>
        <label class="block text-sm font-medium text-white mb-2">
          <i class="fas fa-phone mr-2 text-[#e8b04b]"></i>Phone Number
        </label>
        <input type="text" name="phone" placeholder="Enter your phone number" required
          class="form-input w-full rounded-lg py-3 px-4" />
      </div>

      <!-- Password Input -->
      <div>
        <label class="block text-sm font-medium text-white mb-2">
          <i class="fas fa-lock mr-2 text-[#e8b04b]"></i>Password
        </label>
        <p class="text-xs text-gray-400 mb-2">Must contain 8 characters or more</p>
        <input type="password" name="password" placeholder="Enter your password" required minlength="8"
          class="form-input w-full rounded-lg py-3 px-4" />
      </div>

      <!-- Terms Checkbox -->
      <div class="flex items-center gap-3 text-gray-300 text-sm">
        <input type="checkbox" required class="w-4 h-4 rounded border-gray-600 accent-[#e8b04b]">
        <span>I agree to the <a href="#" class="text-[#e8b04b] hover:underline">Terms and Conditions</a></span>
      </div>

      <!-- Submit Button -->
      <button type="submit"
        class="submit-button w-full py-3 rounded-lg font-semibold flex items-center justify-center gap-2 mt-8">
        <i class="fas fa-user-plus"></i>Create Account
      </button>
    </form>

    <!-- Divider -->
    <div class="relative my-8">
      <div class="absolute inset-0 flex items-center">
        <div class="w-full border-t border-gray-700"></div>
      </div>
      <div class="relative flex justify-center text-sm">
        <span class="px-3 bg-[#1a1a1a] text-gray-400">Already have an account?</span>
      </div>
    </div>

    <!-- Login Link -->
    <a href="./loginpage.php" 
      class="block w-full py-3 border-2 border-[#e8b04b] text-[#e8b04b] text-center rounded-lg font-semibold hover:bg-[#e8b04b] hover:text-white transition">
      <i class="fas fa-sign-in-alt mr-2"></i>Log In to Your Account
    </a>

    <!-- Footer -->
    <div class="mt-8 text-center text-xs text-gray-400">
      <p>Protected by encryption • Secure Signup</p>
    </div>
  </div>
</body>

</html>