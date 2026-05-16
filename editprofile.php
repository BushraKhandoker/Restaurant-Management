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
    <title>Edit Profile - The Silver Platter</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="./style.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" />
</head>

<body class="Employee">
    <div class="flex justify-center p-6 text-white">
        <div class="flex items-center gap-2">
            <img src="assets/silverplatterlogo.png" alt="Logo" class="h-8 w-auto">
            <span class="font-bold">The Silver Platter</span>
        </div>
    </div>
    <div class="bg-gray-500 h-auto m-10 mx-auto max-w-2xl rounded-xl p-10 text-center">
        <div class="p-4">
            <p class="extra text-white text-2xl pb-6 font-bold border-b mb-6">
                Edit Your Information
            </p>
            <form id="editProfileForm" class="space-y-4 text-left">
                <div>
                    <label class="text-white block mb-1">Name:</label>
                    <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>"
                        class="w-full p-2 rounded bg-gray-700 text-white border border-gray-600 focus:border-[#baa383] outline-none"
                        required />
                </div>
                <div>
                    <label class="text-white block mb-1">Email:</label>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>"
                        class="w-full p-2 rounded bg-gray-700 text-white border border-gray-600 focus:border-[#baa383] outline-none"
                        required />
                </div>
                <div>
                    <label class="text-white block mb-1">Phone:</label>
                    <input type="text" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>"
                        class="w-full p-2 rounded bg-gray-700 text-white border border-gray-600 focus:border-[#baa383] outline-none" />
                </div>
                <div>
                    <label class="text-white block mb-1">Address:</label>
                    <textarea name="address"
                        class="w-full p-2 rounded bg-gray-700 text-white border border-gray-600 focus:border-[#baa383] outline-none"
                        rows="3"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                </div>
                <div class="border-t border-gray-600 pt-4 mt-4">
                    <label class="text-white block mb-1">New Password (leave blank to keep current):</label>
                    <input type="password" name="password" placeholder="Enter new password"
                        class="w-full p-2 rounded bg-gray-700 text-white border border-gray-600 focus:border-[#baa383] outline-none" />
                </div>

                <div class="pt-6">
                    <button type="button" onclick="updateProfile()"
                        class="text-white bg-[#baa383] w-full h-12 hover:scale-105 rounded-full font-bold flex items-center justify-center gap-2">
                        Update Profile <i class="fa-solid fa-check"></i>
                    </button>
                </div>
                <div id="updateMessage" class="mt-4 text-center"></div>
            </form>
            <div class="mt-4">
                <a href="Yourprofile.php" class="text-gray-300 hover:text-white underline">Cancel</a>
            </div>
        </div>
    </div>

    <script>
        function updateProfile() {
            const form = document.getElementById('editProfileForm');
            const formData = new FormData(form);
            const msgDiv = document.getElementById('updateMessage');

            msgDiv.innerHTML = '<p class="text-white">Updating...</p>';

            fetch('api/update_profile.php', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        msgDiv.innerHTML = `<p class="text-green-400">${data.message}</p>`;
                        setTimeout(() => {
                            window.location.href = 'Yourprofile.php';
                        }, 1500);
                    } else {
                        msgDiv.innerHTML = `<p class="text-red-400">${data.message}</p>`;
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    msgDiv.innerHTML = '<p class="text-red-400">An error occurred. Please try again.</p>';
                });
        }
    </script>
</body>

</html>