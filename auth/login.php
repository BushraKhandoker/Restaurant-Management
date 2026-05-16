<?php
require_once '../config/db.php';
require_once '../config/session.php';

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $user_type = $_POST['user_type'] ?? 'user'; // user, admin, or employee (optional - for future role-based login)
    
    // Validation
    if (empty($email) || empty($password)) {
        $_SESSION['login_error'] = "Email and password are required";
        header("Location: ../loginpage.php?error=1");
        exit();
    }
    
    // Get user from database
    $stmt = $conn->prepare("SELECT id, name, email, password, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        
        // Verify password
        if (password_verify($password, $user['password'])) {
            // Check if user type matches (if specified)
            if ($user_type !== 'user' && $user['role'] !== $user_type) {
                $_SESSION['login_error'] = "Invalid credentials for " . $user_type . " login";
                header("Location: ../loginpage.php?error=1");
                exit();
            }
            
            // Set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role'];
            
            // Handle pending cart item (if user was redirected from add to cart)
            $cart_added = false;
            if (isset($_SESSION['pending_cart']) && $user['role'] === 'user') {
                $pending_cart = $_SESSION['pending_cart'];
                unset($_SESSION['pending_cart']);
                
                // Add item to cart
                require_once '../config/db.php';
                $user_id = $user['id'];
                $product_id = intval($pending_cart['product_id'] ?? 0);
                $quantity = intval($pending_cart['quantity'] ?? 1);
                $preferences = trim($pending_cart['preferences'] ?? '');
                
                if ($product_id > 0) {
                    // Check if item already in cart
                    $cart_stmt = $conn->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?");
                    $cart_stmt->bind_param("ii", $user_id, $product_id);
                    $cart_stmt->execute();
                    $cart_result = $cart_stmt->get_result();
                    
                    if ($cart_result->num_rows > 0) {
                        // Update quantity
                        $cart_item = $cart_result->fetch_assoc();
                        $new_quantity = $cart_item['quantity'] + $quantity;
                        $update_stmt = $conn->prepare("UPDATE cart SET quantity = ?, preferences = ? WHERE id = ?");
                        $update_stmt->bind_param("isi", $new_quantity, $preferences, $cart_item['id']);
                        $update_stmt->execute();
                        $update_stmt->close();
                    } else {
                        // Insert new item
                        $insert_stmt = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity, preferences) VALUES (?, ?, ?, ?)");
                        $insert_stmt->bind_param("iiis", $user_id, $product_id, $quantity, $preferences);
                        $insert_stmt->execute();
                        $insert_stmt->close();
                    }
                    $cart_stmt->close();
                    $conn->close();
                    $cart_added = true;
                }
            }
            
            // Handle return URL
            $return_url = $_GET['return'] ?? $_POST['return'] ?? null;
            
            // Redirect based on role
            if ($user['role'] === 'admin') {
                header("Location: ../admin.php");
            } elseif ($user['role'] === 'employee') {
                header("Location: ../employee.php");
            } else {
                // For regular users, redirect to return URL or product page if cart was added
                if ($cart_added && !empty($return_url)) {
                    // Parse URL to add added parameter
                    $separator = (strpos($return_url, '?') !== false) ? '&' : '?';
                    header("Location: " . urldecode($return_url) . $separator . "added=1");
                } elseif (!empty($return_url)) {
                    header("Location: " . urldecode($return_url));
                } else {
                    header("Location: ../index.php?login=success");
                }
            }
            exit();
        } else {
            $_SESSION['login_error'] = "Invalid email or password";
            header("Location: ../loginpage.php?error=1");
            exit();
        }
    } else {
        $_SESSION['login_error'] = "Invalid email or password";
        header("Location: ../loginpage.php?error=1");
        exit();
    }
    
    $stmt->close();
} else {
    header("Location: ../loginpage.php");
    exit();
}

$conn->close();
?>

