<?php require_once 'config/session.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Contact Us - The Silver Platter</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <link rel="stylesheet" href="./style.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
    integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body class="background">
  <nav>
    <!-- <i class="fa-solid fa-bowl-food"></i> -->
    <div class="flex justify-evenly m-10">
      <!-- <div class="text-white">Menu</div> -->
      <div class="flex items-center gap-2">
        <img src="assets/silverplatterlogo.png" alt="Logo" class="h-10 w-auto">
        <p class="text-white text-xl font-bold">The Silver Platter</p>
      </div>
      <?php if (isLoggedIn()): ?>
        <div
          class="text-white border-2 border-white h-10 w-30 text-center pt-1 rounded-full hover:cursor-pointer hover:bg-white hover:text-black">
          <a href="auth/logout.php">Logout</a>
        </div>
      <?php else: ?>
        <div
          class="text-white border-2 border-white h-10 w-30 text-center pt-1 rounded-full hover:cursor-pointer hover:bg-white hover:text-black">
          <a href="./login.html">Login</a>
        </div>
      <?php endif; ?>
    </div>
  </nav>

  <hr class="border-white" />
  <div class="text-white">
    <ul class="flex justify-evenly px-60 m-10 font-bold">
      <li class="hover:underline hover:cursor-pointer"><a href="./index.php">Home</a></li>
      <li class="hover:underline hover:cursor-pointer"><a href="./location.html">Location</a></li>
      <li class="hover:underline hover:cursor-pointer"><a href="./about.html">About</a></li>
      <li class="hover:underline hover:cursor-pointer"><a href="./blog.html">Blog</a></li>
      <li class="hover:underline hover:cursor-pointer">Contact</li>
      <li class="hover:underline hover:cursor-pointer"><a href="./reservation.php">Reservation</a></li>
    </ul>
  </div>

  <hr class="border-white" />
  <div class="text-white">
    <p class="extra text-center text-6xl">CONTACT US FOR</p>
    <p class="extra text-center text-6xl pb-10">ENQUIRIES & BOOKINGS</p>
  </div>

  <div class="text-white text-center flex justify-evenly px-80">
    <div class="flex items-center px-20 pt-4">
      <div class="w-40 h-0 border-1 border-white"></div>
      <p class="text-white text-sm">Get In Touch With Us</p>
      <div class="w-40 h-0 border-1 border-white"></div>
    </div>
  </div>

  <div class="bg-black h-150 m-10">
    <p class="extra text-white text-center text-3xl pt-4 font-bold">
      Contact Us
    </p>
    <p class="extra text-white text-xl font-bold pl-45">Our Address</p>
    <div class="container text-white grid grid-cols-4 gap-5 pl-4">
      <div class="box1 flex flex-col justify-evenly px-6">
        <div class="border-b w-40 h-15 mb-4">
          <p class="extra text-2xl">General Info</p>
          <p class="extra hover:text-[#baa383]">INFO@gmail.com</p>
        </div>
        <div class="border-b w-40 h-15 mb-4">
          <p class="extra text-2xl">Career Info</p>
          <p class="extra hover:text-[#baa383]">careers@gmail.com</p>
        </div>
        <div class="border-b w-40 h-15">
          <p class="extra text-2xl">Events</p>
          <p class="extra hover:text-[#baa383]">events@gmail.com</p>
        </div>
        <div class="border-b w-40 h-15">
          <p class="extra text-2xl">Press</p>
          <p class="extra hover:text-[#baa383]">Press@gmail.com</p>
        </div>
      </div>

      <div class="box2 flex flex-col justify-evenly px-6">
        <div class="border-b w-50 h-15 mb-4">
          <p class="extra text-xl">Headquaters</p>
          <p class="extra text-l hover:text-[#baa383]">
            <i class="fa-solid fa-location-crosshairs text-xl"></i>H-23,
            Road-12, Sector-12
          </p>
        </div>
        <div class="border-b w-40 h-15 mb-4">
          <p class="extra text-xl">Phone Number</p>
          <p class="extra hover:text-[#baa383]">
            <i class="fa-solid fa-phone text-xl"></i>1234567890
          </p>
        </div>
        <div class="border-b w-50 h-15">
          <p class="extra text-xl">Email</p>
          <p class="extra text-l hover:text-[#baa383]">
            <i class="fa-solid fa-message text-xl"></i>restaurant@gmail.com
          </p>
        </div>
        <div class="border-b w-50 h-15">
          <p class="extra text-xl">Follow us on</p>
          <div class="flex justify-evenly text-2xl">
            <i class="fa-brands fa-square-twitter hover:text-[#baa383]"></i>
            <i class="fa-brands fa-facebook hover:text-[#baa383]"></i>
            <i class="fa-brands fa-instagram hover:text-[#baa383]"></i>
          </div>
        </div>
      </div>

      <div class="box3 col-start-3 col-end-5 border-l px-6">
        <p class="extra text-white text-3xl text-white">
          Let's Start a Conversation
        </p>
        <p class="text-white">
          Please use the below contact form to make an enquiries or
        </p>
        <p class="text-white">
          discuss a specific requirement. This is a simple contact form
        </p>
        <p class="text-white">and should not be used to make reservation.</p>
        <div class="form p-8">
          <form id="contactForm">
            <div>
              <input type="text" name="name" placeholder="Your Name"
                class="text-white border-b w-100 mb-6 bg-transparent"
                value="<?php echo isLoggedIn() ? htmlspecialchars(getUserName()) : ''; ?>" required />
            </div>
            <div>
              <input type="email" name="email" placeholder="Your Email"
                class="text-white border-b w-100 mb-6 bg-transparent" required />
            </div>
            <div>
              <input type="text" name="subject" placeholder="Subject"
                class="text-white border-b w-100 mb-6 bg-transparent" required />
            </div>
            <div>
              <textarea name="message" class="text-white border-b w-100 mb-6 bg-transparent"
                placeholder="Enter Your Message" rows="4" required></textarea>
            </div>
            <div>
              <button type="button" onclick="submitContact()" class="text-white bg-[#baa383] w-60 h-10 hover:scale-105">
                SEND YOUR MESSAGE
              </button>
            </div>
          </form>
          <div id="contactMessage" class="text-white mt-4"></div>
        </div>
      </div>
    </div>
  </div>

  <script>
    function submitContact() {
      const form = document.getElementById('contactForm');
      const formData = new FormData(form);
      const messageDiv = document.getElementById('contactMessage');

      messageDiv.innerHTML = '<p>Sending message...</p>';

      fetch('api/submit_contact.php', {
        method: 'POST',
        body: formData
      })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            messageDiv.innerHTML = '<p class="text-green-400">' + data.message + '</p>';
            form.reset();
          } else {
            messageDiv.innerHTML = '<p class="text-red-400">' + data.message + '</p>';
          }
        })
        .catch(error => {
          messageDiv.innerHTML = '<p class="text-red-400">Error sending message. Please try again.</p>';
        });
    }
  </script>
</body>

</html>