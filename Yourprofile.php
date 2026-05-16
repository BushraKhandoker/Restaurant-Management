<?php
require_once 'config/db.php';
require_once 'config/session.php';

if (!isLoggedIn()) {
    header("Location: login.html");
    exit();
}

$user_id = getUserId();
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>My Profile - The Silver Platter</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="./style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" />
</head>

<body class="Employee">
    <div class="flex justify-between items-center p-6 text-white max-w-2xl mx-auto">
        <a href="<?php echo $user['role'] == 'admin' ? 'admin.php' : ($user['role'] == 'employee' ? 'employee.php' : 'index.php'); ?>"
            class="hover:underline">Back to Dashboard</a>
        <div class="flex items-center gap-2">
            <img src="assets/silverplatterlogo.png" alt="Logo" class="h-8 w-auto">
            <span class="font-bold">The Silver Platter</span>
        </div>
    </div>
    <div class="bg-gray-500 h-auto m-10 mx-auto max-w-2xl rounded-xl p-10">
        <div class="flex flex-col items-center">
            <p class="extra text-white text-2xl pb-6 font-bold text-center border-b w-full mb-6">
                Your Information
            </p>
            <div class="w-full space-y-4">
                <p class="text-white text-xl">
                    <strong>Name:</strong>
                    <?php echo htmlspecialchars($user['name']); ?>
                </p>
                <p class="text-white text-xl">
                    <strong>Email:</strong>
                    <?php echo htmlspecialchars($user['email']); ?>
                </p>
                <p class="text-white text-xl">
                    <strong>Phone:</strong>
                    <?php echo htmlspecialchars($user['phone'] ?? 'Not provided'); ?>
                </p>
                <p class="text-white text-xl">
                    <strong>Address:</strong>
                    <?php echo htmlspecialchars($user['address'] ?? 'Not provided'); ?>
                </p>
                <p class="text-white text-xl capitalize">
                    <strong>Role/Designation:</strong>
                    <?php echo htmlspecialchars($user['role']); ?>
                </p>
                <div class="pt-6 flex justify-center">
                    <a href="./editprofile.php" class="w-full max-w-xs">
                        <button
                            class="text-white bg-[#baa383] w-full h-12 hover:scale-105 rounded-full font-bold flex items-center justify-center gap-2">
                            Edit Profile <i class="fa-regular fa-pen-to-square"></i>
                        </button>
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>

</html>