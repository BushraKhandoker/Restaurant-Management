<?php
/**
 * Script to insert Set Menu and Drinks items into the database
 * Run this script once to add all hardcoded set menu and drinks items
 */

require_once __DIR__ . '/../config/db.php';

// Set Menu Items
$set_menu_items = [
    [
        'name' => 'Plater 1',
        'description' => 'Mild spicy rice with red-chili chicken,chicken shish kabab,saysage vagetable curry and salad.',
        'price' => 350.00,
        'category' => 'set_menu',
        'ingredients' => 'Vegetables,Dressing,Chicken,Rice,Sauces'
    ],
    [
        'name' => 'Plater 2',
        'description' => 'Mild spicy rice with crispy chicken,chilli chicken curry,saysage vagetable curry and salad.',
        'price' => 300.00,
        'category' => 'set_menu',
        'ingredients' => 'Vegetables,Dressing,Chicken,Rice,Sauces'
    ],
    [
        'name' => 'Plater 3',
        'description' => 'Mild spicy rice with creamy chicken stake,chilli chicken curry,saysage vagetable curry,extra sauce and salad.',
        'price' => 450.00,
        'category' => 'set_menu',
        'ingredients' => 'Vegetables,Dressing,Chicken,Rice,Sauces,Cheese,Whitesauce'
    ],
    [
        'name' => 'Plater 4',
        'description' => 'Mild spicy rice with garlic paper chicken,bbq chicken,saysage vagetable curry,spring roll and salad.',
        'price' => 500.00,
        'category' => 'set_menu',
        'ingredients' => 'Vegetables,Dressing,Chicken,Rice,Sauces'
    ],
    [
        'name' => 'Plater 5',
        'description' => 'Mild spicy rice with cjeese bbq chicken,sausage vagetable curry,potato wadegs,musroom stear fry and salad.',
        'price' => 550.00,
        'category' => 'set_menu',
        'ingredients' => 'Vegetables,Dressing,Chicken,Rice,Sauces,mushroom'
    ]
];

// Drinks Items - Fresh Juice
$drinks_items = [
    // Fresh Juice
    [
        'name' => 'Lemon Juice',
        'description' => 'Refreshing freshly made lamonade with ice.',
        'price' => 50.00,
        'category' => 'drinks',
        'ingredients' => 'Lemon,Ice,water,Seasoning'
    ],
    [
        'name' => 'Mint Lemonade',
        'description' => 'Refreshing freshly made lamonade with fresh mint and ice.',
        'price' => 80.00,
        'category' => 'drinks',
        'ingredients' => 'Lemon,Ice,water,Mint,Seasoning'
    ],
    [
        'name' => 'Orange Juice',
        'description' => 'Refreshing freshly made Orange juice with ice.',
        'price' => 120.00,
        'category' => 'drinks',
        'ingredients' => 'Fresh Orange,Ice,water,Seasoning'
    ],
    [
        'name' => 'Mango Juice',
        'description' => 'Refreshing freshly made mango juice with ice.',
        'price' => 120.00,
        'category' => 'drinks',
        'ingredients' => 'Fresh Mango, Ice, Water'
    ],
    [
        'name' => 'Watermelon Juice',
        'description' => 'Refreshing freshly made watermelon juice with ice.',
        'price' => 110.00,
        'category' => 'drinks',
        'ingredients' => 'Fresh Watermelon, Ice'
    ],
    [
        'name' => 'Papaya Juice',
        'description' => 'Freshly squeezed papaya juice, smooth and nutritious.',
        'price' => 110.00,
        'category' => 'drinks',
        'ingredients' => 'Fresh Papaya, Ice, Water'
    ],
    // Milk Shakes
    [
        'name' => 'Vanilla Shake',
        'description' => 'Creamy vanilla milkshake, smooth and sweet.',
        'price' => 150.00,
        'category' => 'drinks',
        'ingredients' => 'Milk, Vanilla Ice Cream, Sugar'
    ],
    [
        'name' => 'Chocolate Milk Shake',
        'description' => 'Rich chocolate milkshake with creamy texture.',
        'price' => 160.00,
        'category' => 'drinks',
        'ingredients' => 'Milk, Chocolate Syrup, Ice Cream'
    ],
    [
        'name' => 'Oreo Shake',
        'description' => 'Delicious milkshake with crushed Oreo cookies.',
        'price' => 170.00,
        'category' => 'drinks',
        'ingredients' => 'Milk, Oreo Cookies, Ice Cream, Chocolate'
    ],
    [
        'name' => 'Mango Milk Shake',
        'description' => 'Creamy mango milkshake with fresh mango flavor.',
        'price' => 160.00,
        'category' => 'drinks',
        'ingredients' => 'Milk, Mango Pulp, Ice Cream, Sugar'
    ],
    [
        'name' => 'Strawberry Shake',
        'description' => 'Sweet strawberry milkshake, refreshing and creamy.',
        'price' => 160.00,
        'category' => 'drinks',
        'ingredients' => 'Milk, Fresh Strawberries, Ice Cream, Sugar'
    ],
    [
        'name' => 'Kitkat Shake',
        'description' => 'Rich milkshake with Kitkat chocolate bars.',
        'price' => 180.00,
        'category' => 'drinks',
        'ingredients' => 'Milk, Kitkat Bars, Ice Cream, Chocolate'
    ],
    // Coffee
    [
        'name' => 'Regular Coffee',
        'description' => 'Standard coffee with milk and sugar, warm and comforting.',
        'price' => 110.00,
        'category' => 'drinks',
        'ingredients' => 'Coffee, Milk, Sugar'
    ],
    [
        'name' => 'Latte',
        'description' => 'Smooth espresso with plenty of steamed milk, perfect for a gentle caffeine boost.',
        'price' => 140.00,
        'category' => 'drinks',
        'ingredients' => 'Espresso, Steamed Milk'
    ],
    [
        'name' => 'Black Coffee',
        'description' => 'Classic bold black coffee, brewed to perfection.',
        'price' => 100.00,
        'category' => 'drinks',
        'ingredients' => 'Premium Coffee Beans, Water'
    ],
    [
        'name' => 'Cappuccino',
        'description' => 'Rich espresso with steamed milk foam, a classic favorite.',
        'price' => 150.00,
        'category' => 'drinks',
        'ingredients' => 'Espresso, Steamed Milk, Milk Foam'
    ],
    // Lassi
    [
        'name' => 'Regular Lassi',
        'description' => 'Traditional yogurt-based drink, smooth and refreshing.',
        'price' => 120.00,
        'category' => 'drinks',
        'ingredients' => 'Yogurt, Sugar, Water, Rose Water (optional)'
    ],
    [
        'name' => 'Salted Lassi',
        'description' => 'Savory yogurt-based drink with a hint of salt and cumin.',
        'price' => 110.00,
        'category' => 'drinks',
        'ingredients' => 'Yogurt, Salt, Cumin Powder, Water'
    ],
    [
        'name' => 'Mango Lassi',
        'description' => 'Traditional Indian yogurt-based drink with sweet mango pulp.',
        'price' => 160.00,
        'category' => 'drinks',
        'ingredients' => 'Yogurt, Fresh Mango Pulp, Sugar, Cardamom'
    ],
    [
        'name' => 'Banana Lassi',
        'description' => 'Yogurt-based drink with banana, smooth and naturally sweet.',
        'price' => 140.00,
        'category' => 'drinks',
        'ingredients' => 'Yogurt, Banana, Sugar, Water'
    ],
    [
        'name' => 'Strawberry Lassi',
        'description' => 'Refreshing yogurt-based drink with fresh strawberries.',
        'price' => 160.00,
        'category' => 'drinks',
        'ingredients' => 'Yogurt, Fresh Strawberries, Sugar, Water'
    ]
];

// Function to insert products
function insertProduct($conn, $product) {
    // Check if product already exists
    $stmt = $conn->prepare("SELECT id FROM products WHERE name = ? AND category = ?");
    $stmt->bind_param("ss", $product['name'], $product['category']);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $stmt->close();
        return $row['id']; // Return existing ID
    }
    $stmt->close();
    
    // Insert new product
    $stmt = $conn->prepare("INSERT INTO products (name, description, price, category, ingredients) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdss", 
        $product['name'],
        $product['description'],
        $product['price'],
        $product['category'],
        $product['ingredients']
    );
    
    if ($stmt->execute()) {
        $product_id = $conn->insert_id;
        $stmt->close();
        return $product_id;
    } else {
        $stmt->close();
        return false;
    }
}

// Insert Set Menu Items
echo "Inserting Set Menu items...\n";
$set_menu_ids = [];
foreach ($set_menu_items as $index => $item) {
    $id = insertProduct($conn, $item);
    if ($id) {
        $set_menu_ids[] = $id;
        echo "✓ Inserted: {$item['name']} (ID: $id)\n";
    } else {
        echo "✗ Failed to insert: {$item['name']}\n";
    }
}

// Insert Drinks Items
echo "\nInserting Drinks items...\n";
$drinks_ids = [];
foreach ($drinks_items as $index => $item) {
    $id = insertProduct($conn, $item);
    if ($id) {
        $drinks_ids[] = $id;
        echo "✓ Inserted: {$item['name']} (ID: $id)\n";
    } else {
        echo "✗ Failed to insert: {$item['name']}\n";
    }
}

// Display summary
echo "\n=== SUMMARY ===\n";
echo "Set Menu Items: " . count($set_menu_ids) . " inserted\n";
echo "Drinks Items: " . count($drinks_ids) . " inserted\n";
echo "\nSet Menu Product IDs: " . implode(', ', $set_menu_ids) . "\n";
echo "Drinks Product IDs: " . implode(', ', $drinks_ids) . "\n";

// Save IDs to a file for reference
$ids_file = __DIR__ . '/setmenu_drinks_ids.txt';
file_put_contents($ids_file, json_encode([
    'set_menu' => $set_menu_ids,
    'drinks' => $drinks_ids
], JSON_PRETTY_PRINT));
echo "\nProduct IDs saved to: $ids_file\n";

$conn->close();
?>
