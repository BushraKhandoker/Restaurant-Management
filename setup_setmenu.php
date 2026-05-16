<?php
require_once 'config/db.php';

// Set menu products with correct details
$setmenu_items = [
    [
        'id' => 56,
        'name' => 'Setmenu-1',
        'price' => 350,
        'category' => 'set menu',
        'description' => 'Mild spicy rice with red-chili chicken, chicken shish kabab, sausage vegetable curry and salad.'
    ],
    [
        'id' => 57,
        'name' => 'Setmenu-2',
        'price' => 300,
        'category' => 'set menu',
        'description' => 'Mild spicy rice with crispy chicken, chilli chicken curry, sausage vegetable curry and salad.'
    ],
    [
        'id' => 58,
        'name' => 'Setmenu-3',
        'price' => 450,
        'category' => 'set menu',
        'description' => 'Mild spicy rice with creamy chicken steak, chilli chicken curry, sausage vegetable curry, extra sauce and salad.'
    ],
    [
        'id' => 59,
        'name' => 'Setmenu-4',
        'price' => 500,
        'category' => 'set menu',
        'description' => 'Mild spicy rice with garlic pepper chicken, BBQ chicken, sausage vegetable curry, spring roll and salad.'
    ],
    [
        'id' => 60,
        'name' => 'Setmenu-5',
        'price' => 550,
        'category' => 'set menu',
        'description' => 'Mild spicy rice with cheese BBQ chicken, sausage vegetable curry, potato wedges, mushroom stir fry and salad.'
    ]
];

foreach ($setmenu_items as $item) {
    // Check if product already exists
    $stmt = $conn->prepare("SELECT id FROM products WHERE id = ?");
    $stmt->bind_param("i", $item['id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();
    
    if ($result->num_rows > 0) {
        // Update existing
        $stmt = $conn->prepare("UPDATE products SET name = ?, price = ?, category = ?, description = ? WHERE id = ?");
        $stmt->bind_param("sdssi", $item['name'], $item['price'], $item['category'], $item['description'], $item['id']);
        if ($stmt->execute()) {
            echo "Updated: {$item['name']} (ID: {$item['id']})<br>";
        } else {
            echo "Error updating {$item['name']}: " . $stmt->error . "<br>";
        }
        $stmt->close();
    } else {
        // Insert new
        $stmt = $conn->prepare("INSERT INTO products (id, name, price, category, description) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("isdss", $item['id'], $item['name'], $item['price'], $item['category'], $item['description']);
        if ($stmt->execute()) {
            echo "Created: {$item['name']} (ID: {$item['id']})<br>";
        } else {
            echo "Error creating {$item['name']}: " . $stmt->error . "<br>";
        }
        $stmt->close();
    }
}

$conn->close();
echo "<p style='color: green; font-weight: bold;'>Set menu items have been synchronized!</p>";
?>
