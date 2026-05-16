<?php
require_once 'config/db.php';
require_once 'config/session.php';

$product_id = intval($_GET['id'] ?? 0);

if ($product_id <= 0) {
  header("Location: menu.php");
  exit();
}

$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
  header("Location: menu.php");
  exit();
}

$product = $result->fetch_assoc();
$stmt->close();

// Determine the image path - prioritize database image_path
$image_path = '';

// First, check if there's an image in the database (uploaded by admin)
if (!empty($product['image_path'])) {
  $db_image = './' . $product['image_path'];
  if (file_exists($db_image)) {
    $image_path = $db_image;
  }
}

// If no database image, try to match based on product name
if (empty($image_path)) {
  $product_name = strtolower(str_replace(' ', '', $product['name']));
  
  // List of available images in assets folder
  $available_images = [
    'alfredo.jpg', 'background.jpg', 'drinks.jpg', 'employee.jpg', 'fries.jpg',
    'lamonade.jpg', 'location.jpg', 'login.jpg', 'logo.png', 'mangojuice.jpg',
    'maxian_nachos.jpg', 'menu.jpg', 'mintlemon.jpg', 'momo.jpg', 'nachos.jpg',
    'orenge.jpg', 'ovenbaked.jpg', 'papaya.jpg', 'pasta.jpg', 'pizza.jpg',
    'plater1.png', 'plater2.png', 'plater3.png', 'plater4.png', 'plater5.png',
    'reservation.jpg', 'salad.jpg', 'taco.jpg', 'timing.jpg', 'watermelon.jpg'
  ];
  
  foreach ($available_images as $img) {
    $img_name = strtolower(str_replace(['.jpg', '.png', '_', '-'], '', $img));
    if (strpos($img_name, $product_name) !== false || strpos($product_name, $img_name) !== false) {
      $image_path = './assets/' . $img;
      break;
    }
  }
}

// Default fallback to a category-based image
if (empty($image_path)) {
  $category = strtolower($product['category']);
  if ($category === 'drinks' || $category === 'fresh juice' || $category === 'milk shakes' || $category === 'coffee' || $category === 'lassi') {
    $image_path = './assets/drinks.jpg';
  } elseif ($category === 'pasta') {
    $image_path = './assets/pasta.jpg';
  } elseif ($category === 'pizza') {
    $image_path = './assets/pizza.jpg';
  } elseif ($category === 'burger') {
    $image_path = './assets/fries.jpg';
  } elseif ($category === 'salad') {
    $image_path = './assets/salad.jpg';
  } elseif ($category === 'appetizer') {
    $image_path = './assets/nachos.jpg';
  } elseif ($category === 'setmenu') {
    $image_path = './assets/plater1.png';
  } else {
    $image_path = './assets/menu.jpg';
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo htmlspecialchars($product['name']); ?></title>
  <link rel="stylesheet" href="style.css" />
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <script>
    function addToCart(productId) {
      const preferences = document.getElementById("preference").value;
      const quantity = parseInt(document.getElementById("quantity").value) || 1;
      
      if (quantity <= 0) {
        alert("Please enter a valid quantity");
        return;
      }

      fetch("api/add_to_cart.php", {
        method: "POST",
        headers: {
          "Content-Type": "application/x-www-form-urlencoded",
        },
        body: `product_id=${productId}&quantity=${quantity}&preferences=${encodeURIComponent(preferences)}`,
      })
        .then((response) => response.json())
        .then((data) => {
          const messageDiv = document.getElementById("cart-message");
          if (data.success) {
            messageDiv.textContent = data.message;
            messageDiv.classList.remove("hidden");
            messageDiv.classList.remove("text-red-600");
            messageDiv.classList.add("text-green-600");
            setTimeout(() => {
              messageDiv.classList.add("hidden");
            }, 3000);
          } else {
            if (data.message.includes("login")) {
              alert(
                "Please login to add items to cart. Redirecting to login page..."
              );
              window.location.href = "login.html";
            } else {
              messageDiv.textContent = data.message;
              messageDiv.classList.remove("hidden");
              messageDiv.classList.remove("text-green-600");
              messageDiv.classList.add("text-red-600");
            }
          }
        })
        .catch((error) => {
          console.error("Error:", error);
          alert("An error occurred. Please try again.");
        });
    }
  </script>
</head>

<body class="Products" style="background-image: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('./assets/bg-img.jpg'); background-size: cover; background-attachment: fixed; background-position: center;">
  <div class="bg-white h-100 m-20 flex rounded-full">
    <div>
      <img
        src="<?php echo htmlspecialchars($image_path); ?>"
        alt="<?php echo htmlspecialchars($product['name']); ?>"
        class="h-100 w-80 rounded-l-full object-cover"
        onerror="this.src='./assets/menu.jpg'"
      />
    </div>
    <div>
      <p class="text-3xl font-bold pl-3 pt-3"><?php echo htmlspecialchars($product['name']); ?></p>
      <p class="pl-3 pt-3 text-l font-bold text-[#00a63e]">Price: <?php echo number_format($product['price'], 0); ?> taka</p>
      <p class="pl-3 pt-3 font-bold">Description:</p>
      <p class="pl-3"><?php echo htmlspecialchars($product['description'] ?? 'No description available'); ?></p>
      <p class="pl-3 pt-3 font-bold">Ingredients:</p>
      <p class="pl-3"><?php echo htmlspecialchars($product['ingredients'] ?? 'No ingredients listed'); ?></p>
      <div>
        <p class="p-3">
          If you want to customize your food. Provide your preference on the
          box below
        </p>
        <textarea
          id="preference"
          name="preference"
          class="w-150 h-20 border border-black rounded-lg ml-3"
          placeholder="Write any food preference or special instructions here..."
        ></textarea>
      </div>
      <div class="p-3 flex items-center gap-4">
        <div>
          <label class="font-bold mr-2">Quantity:</label>
          <input
            type="number"
            id="quantity"
            name="quantity"
            min="1"
            value="1"
            class="w-20 border border-black rounded-lg p-2"
          />
        </div>
        <div
          class="border-1 rounder-full w-30 text-center hover:scale-105 hover:bg-blue-600 hover:text-white"
        >
          <button
            onclick="addToCart(<?php echo $product['id']; ?>)"
            class="font-bold text-l cursor-pointer p-2"
          >
            Add to cart
          </button>
        </div>
      </div>
      <div
        id="cart-message"
        class="ml-3 mt-2 text-green-600 font-bold hidden"
      ></div>
    </div>
  </div>
</body>

</html>
<?php $conn->close(); ?>