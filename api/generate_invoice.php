<?php
require_once '../config/db.php';
require_once '../config/session.php';

if (!isLoggedIn()) {
    header("Location: ../login.html");
    exit();
}

$order_id = intval($_GET['order_id'] ?? 0);

if ($order_id <= 0) {
    die("Invalid order ID");
}

$user_id = getUserId();
$user_role = getUserRole();

// Get order details
$stmt = $conn->prepare("SELECT o.*, u.name as user_name, u.email as user_email, u.phone as user_phone, u.address as user_address 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    WHERE o.id = ? AND (o.user_id = ? OR ? = 'admin' OR ? = 'employee')");
$stmt->bind_param("iiss", $order_id, $user_id, $user_role, $user_role);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Order not found");
}

$order = $result->fetch_assoc();
$stmt->close();

// Get order items
$stmt = $conn->prepare("SELECT oi.*, p.name as product_name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$items_result = $stmt->get_result();
$items = [];
while ($row = $items_result->fetch_assoc()) {
    $items[] = $row;
}
$stmt->close();

// Generate PDF using TCPDF or FPDF
// For simplicity, we'll generate HTML that can be printed as PDF
// You can install TCPDF or FPDF for actual PDF generation

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>

<head>
    <title>Invoice #<?php echo $order_id; ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .info {
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        .total {
            text-align: right;
            font-weight: bold;
        }

        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="header">
        <img src="../assets/silverplatterlogo.png" alt="Logo" style="height: 80px; width: auto; margin-bottom: 10px;">
        <h1 style="margin: 0; color: #333;">The Silver Platter</h1>
        <p style="margin: 5px 0; color: #666;">Excellence on a Plate</p>
        <p style="font-weight: bold; margin-top: 15px;">Invoice #<?php echo $order_id; ?></p>
    </div>

    <div class="info">
        <p><strong>Customer:</strong> <?php echo htmlspecialchars($order['user_name']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($order['user_email']); ?></p>
        <p><strong>Phone:</strong> <?php echo htmlspecialchars($order['phone_number'] ?: $order['user_phone']); ?></p>
        <p><strong>Address:</strong>
            <?php echo htmlspecialchars($order['delivery_address'] ?: $order['user_address']); ?></p>
        <p><strong>Order Date:</strong> <?php echo date('Y-m-d H:i:s', strtotime($order['created_at'])); ?></p>
        <p><strong>Delivery Method:</strong> <?php echo htmlspecialchars($order['delivery_method']); ?></p>
        <p><strong>Status:</strong> <?php echo htmlspecialchars($order['status']); ?></p>
        <p><strong>Payment Status:</strong> <?php echo htmlspecialchars($order['payment_status']); ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Item</th>
                <th>Quantity</th>
                <th>Preferences</th>
                <th>Price</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                    <td><?php echo $item['quantity']; ?></td>
                    <td><?php echo htmlspecialchars($item['preferences'] ? $item['preferences'] : 'None'); ?></td>
                    <td><?php echo number_format($item['price'], 2); ?> Taka</td>
                    <td><?php echo number_format($item['price'] * $item['quantity'], 2); ?> Taka</td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4" class="total">Grand Total:</td>
                <td class="total"><?php echo number_format($order['total_amount'], 2); ?> Taka</td>
            </tr>
        </tfoot>
    </table>

    <div class="no-print">
        <button onclick="window.print()">Print / Save as PDF</button>
    </div>
</body>

</html>
<?php
$conn->close();
?>