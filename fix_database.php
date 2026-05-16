<?php
require_once 'config/db.php';

echo "<h2>Database Schema Fix</h2>";

function columnExists($conn, $table, $column)
{
    $result = $conn->query("SHOW COLUMNS FROM `$table` LIKE '$column'");
    return $result->num_rows > 0;
}

$changes = [
    ['table' => 'products', 'column' => 'base_price', 'sql' => "ALTER TABLE products ADD COLUMN base_price DECIMAL(10, 2) DEFAULT 0.00 AFTER price"],
    ['table' => 'orders', 'column' => 'delivery_address', 'sql' => "ALTER TABLE orders ADD COLUMN delivery_address TEXT AFTER delivery_method"],
    ['table' => 'orders', 'column' => 'phone_number', 'sql' => "ALTER TABLE orders ADD COLUMN phone_number VARCHAR(20) AFTER delivery_address"]
];

foreach ($changes as $change) {
    if (!columnExists($conn, $change['table'], $change['column'])) {
        if ($conn->query($change['sql'])) {
            echo "<p style='color: green;'>Successfully added {$change['column']} to {$change['table']}.</p>";
        } else {
            echo "<p style='color: red;'>Error adding {$change['column']} to {$change['table']}: " . $conn->error . "</p>";
        }
    } else {
        echo "<p style='color: blue;'>Column {$change['column']} already exists in {$change['table']}.</p>";
    }
}

// Also ensure base_price is populated if it was just added
$conn->query("UPDATE products SET base_price = price * 0.65 WHERE base_price = 0");

// Check if drinks and set menu categories exist, if not, they might be missing products
$drinks_check = $conn->query("SELECT id FROM products WHERE category = 'drinks' LIMIT 1");
if ($drinks_check->num_rows == 0) {
    echo "<p>Drinks category seems empty. Adding sample drinks...</p>";
    // Re-run the inserts if needed
    // (This is a simplified version of the logic in update_v1.sql)
    $sql_inserts = file_get_contents('database/update_v1.sql');
    // We only want the inserts. For safety, let's just advise running the full SQL if products are missing.
    echo "<p style='color: orange;'>Please ensure you have executed the full SQL script in 'database/update_v1.sql' to get the new products.</p>";
}

echo "<p><strong>Finished.</strong> You can now try to checkout again.</p>";

$conn->close();
?>