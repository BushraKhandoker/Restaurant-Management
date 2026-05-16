<?php
require_once 'config/db.php';
require_once 'config/session.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Drinks - The Silver Platter</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <link rel="stylesheet" href="style.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstapi.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300..700;1,300..700&display=swap"
    rel="stylesheet" />
</head>

<body class="forimg">
  <nav>
    <div class="flex justify-evenly m-10">
      <div class="h-10 w-30 p-1 bg-gray-500 border-1 rounded-full text-center">
        <a href="./index.php" class="text-center text-white text-sm">Back to Home</a>
      </div>
      <div class="text-white">
        <a href="./menu.php" target="_main">Menu</a>
      </div>
      <div class="flex flex-col items-center gap-1">
        <img src="assets/silverplatterlogo.png" alt="Logo" class="h-10 w-auto">
        <p class="text-white text-sm font-bold">The Silver Platter</p>
      </div>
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
      <li class="hover:underline hover:cursor-pointer">
        <a href="./about.html" target="_main">About</a>
      </li>
      <li class="hover:underline hover:cursor-pointer">
        <a href="./blog.html" target="_main">Blog</a>
      </li>
      <li class="hover:underline hover:cursor-pointer">
        <a href="./contact.php" target="_main">Contact</a>
      </li>
      <li class="hover:underline hover:cursor-pointer">
        <a href="./reservation.php" target="_main">Reservation</a>
      </li>
    </ul>
  </div>
  <hr class="border-white" />
  <i class="fa-solid fa-fork-knife"></i>
  <div class="text-white text-center">
    <p class="extra text-6xl">IMMARSE YOURSELF IN AN ATMOSPHERE</p>
    <p class="extra text-5xl">OF EXCITING FLAVOURS</p>
  </div>
  <div class="flex items-center px-100 pt-4">
    <div class="w-40 h-0 border-1 border-white"></div>
    <p class="text-white text-l font-bold">Browse Our Menu</p>
    <div class="w-40 h-0 border-1 border-white"></div>
  </div>
  <div class="bg-black h-100 m-10">
    <p class="text-white font-bold text-2xl text-center pt-2">Drinks</p>
    <div class="border-1 border-white"></div>
    <div class="border-1 border-white"></div>
    <div class="border-1 border-white"></div>
    <div class="flex justify-evenly mt-6">
      <?php
      $drink_categories = ['fresh juice', 'milk shakes', 'coffee', 'lassi'];
      $category_names = [
        'fresh juice' => 'Fresh Juice',
        'milk shakes' => 'Milk Shakes',
        'coffee' => 'Coffee',
        'lassi' => 'Lassi'
      ];

      foreach ($drink_categories as $category):
        // Query for new category format
        $stmt = $conn->prepare("SELECT * FROM products WHERE category = ? ORDER BY id ASC");
        $stmt->bind_param("s", $category);
        $stmt->execute();
        $result = $stmt->get_result();
        $new_items = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        // Query for old 'drinks' category and filter by drink type
        $old_category = 'drinks';
        $stmt = $conn->prepare("SELECT * FROM products WHERE category = ? ORDER BY id ASC");
        $stmt->bind_param("s", $old_category);
        $stmt->execute();
        $result = $stmt->get_result();
        $old_items = [];
        
        while ($row = $result->fetch_assoc()) {
          $name = strtolower($row['name']);
          // Filter old items based on drink type
          if (
            ($category === 'fresh juice' && (strpos($name, 'juice') !== false || strpos($name, 'lemonade') !== false)) ||
            ($category === 'milk shakes' && strpos($name, 'shake') !== false) ||
            ($category === 'coffee' && (strpos($name, 'coffee') !== false || strpos($name, 'latte') !== false || strpos($name, 'cappuccino') !== false)) ||
            ($category === 'lassi' && strpos($name, 'lassi') !== false)
          ) {
            $old_items[] = $row;
          }
        }
        $stmt->close();

        // Combine new and old items
        $all_items = array_merge($old_items, $new_items);
        
        if (count($all_items) > 0):
        ?>
        <div class="">
          <p class="text-white text-center font-bold"><?php echo $category_names[$category]; ?></p>
          <div class="h-auto w-45 border-1 border-white">
            <ol class="extra text-l text-white pl-2 m-2 hover:cursor-pointer">
              <?php
              $index = 1;
              foreach ($all_items as $row):
                // Convert product name to HTML file name (similar to drink pages)
                $filename = strtolower(str_replace(' ', '', $row['name'])) . '.html';
                // Try to determine if HTML file exists, otherwise use product.php
                $file_path = $filename;
                $href = file_exists($file_path) ? $filename : 'product.php?id=' . $row['id'];
                ?>
                <li>
                  <a href="<?php echo $href; ?>" class="hover:text-[#baa383]">
                    <?php echo $index . '. ' . htmlspecialchars($row['name']); ?>
                  </a>
                </li>
                <?php
                $index++;
              endforeach;
              ?>
            </ol>
          </div>
        </div>
        <?php
        endif;
      endforeach;
      ?>
    </div>
  </div>
</body>

</html>
<?php $conn->close(); ?>
