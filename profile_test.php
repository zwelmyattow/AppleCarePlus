<?php
session_start();
include_once("AppleCarePlusdb.php");

if (!isset($_SESSION['id'])) {
    header("Location: HomePage.php");
    exit();
}


$user_id = $_SESSION['id'];

// Fetch user data
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    header("Location: HomePage.php");
    exit();
}

$username = $user['username'];
$email = $user['email'];
$role = $user['role'];
$created_at = $user['created_at'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && !isset($_POST['delete_account'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $new_password = trim($_POST['password']);
    $current_password = trim($_POST['current_password']);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match('/^[^@]+@[^@]+\.[a-z]{2,6}$/i', $email)) {
        $message = "<p class='text-red-500'>Invalid email format.</p>";
    } else {
        if (!empty($new_password)) {
            if (empty($current_password) || !password_verify($current_password, $user['password'])) {
                $message = "<p class='text-red-500'>Current password is incorrect. Password not updated.</p>";
            } else {
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE users SET username = ?, email = ?, password = ? WHERE id = ?");
                $stmt->execute([$username, $email, $hashed_password, $user_id]);
                $message = "<p class='text-green-500'>Profile and password updated.</p>";
            }
        } else {
            $stmt = $conn->prepare("UPDATE users SET username = ?, email = ? WHERE id = ?");
            $stmt->execute([$username, $email, $user_id]);
            $message = "<p class='text-green-500'>Profile updated successfully.</p>";
        }
    }
}

// Delete Account
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_account'])) {
    $delete_password = trim($_POST['delete_password']);
    $confirm_text = strtoupper(trim($_POST['confirm_text']));

    if (empty($delete_password) || empty($confirm_text)) {
        $message = "<p class='text-red-500'>Please enter both password and confirmation text.</p>";
    } elseif (password_verify($delete_password, $user['password']) && $confirm_text === 'DELETE') {
        $delete_stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        if ($delete_stmt->execute([$user_id])) {
            session_destroy();
            header("Location: HomePage.php");
            exit();
        } else {
            $message = "<p class='text-red-500'>Failed to delete account. Please try again.</p>";
        }
    } else {
        $message = "<p class='text-red-500'>Incorrect password or confirmation text.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>AppleCare+ Profile</title>
    <link rel="icon" type="image/x-icon" href="Pic/AppleCarePlusLogo.jpg">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>
<style>
    .fade-in {
        animation: fadeIn 1.2s cubic-bezier(0.4, 0, 0.2, 1) both;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px) scale(0.98);
        }

        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }
</style>

<body class="bg-gray-100">
    <?php include('nav_bar_for_profile_page.php'); ?>
    <div class="flex justify-center items-center min-h-screen fade-in bg-white text-black font-sans leading-relaxed tracking-wide">
        <div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-lg mt-6 mb-6">
            <h2 class="text-2xl font-bold mb-2 text-center text-gray-800">Profile Settings</h2>
            <p class="text-center text-gray-500 mb-6">Update your information</p>

            <?= isset($message) ? $message : '' ?>

            <form method="POST" id="profileForm" class="space-y-4">
                <div>
                    <label class="block font-medium text-gray-700">Username</label>
                    <input type="text" name="username" value="<?= htmlspecialchars($username) ?>" required
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block font-medium text-gray-700">Email</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($email) ?>" required
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block font-medium text-gray-700">Current Password</label>
                    <input type="password" name="current_password"
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block font-medium text-gray-700">New Password</label>
                    <input type="password" name="password"
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                    <small class="text-gray-500">Leave blank if you don't want to change the password.</small>
                </div>

                <div>
                    <label class="block font-medium text-gray-700">Role</label>
                    <input type="text" value="<?= htmlspecialchars($role) ?>" readonly
                        class="w-full px-4 py-2 border bg-gray-100 rounded-lg">
                </div>

                <div>
                    <label class="block font-medium text-gray-700">Account Created</label>
                    <input type="text" value="<?= htmlspecialchars($created_at) ?>" readonly
                        class="w-full px-4 py-2 border bg-gray-100 rounded-lg">
                </div>

                <div class="flex justify-end space-x-4">
                    <button id="saveChangesBtn" type="submit"
                        class="hidden bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-lg transition duration-300">
                        Save Changes
                    </button>

                    <a href="logout.php" onclick="showLoadingAndRedirect('logout.php')" id="logoutBtn"
                        class="bg-gray-600 hover:bg-gray-700 text-white font-semibold py-2 px-6 rounded-lg transition duration-300">
                        Logout
                    </a>
                </div>

            </form>

            <!-- Delete account -->
            <div class="mt-10 pt-6 border-t border-gray-200">
                <h3 class="text-xl font-semibold text-red-600 mb-4">Delete Account</h3>
                <form method="POST">
                    <input type="hidden" name="delete_account" value="1">
                    <div class="mb-4">
                        <label class="block text-gray-700">Password</label>
                        <input type="password" name="delete_password" required
                            class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-red-500">
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700">Type <strong>"DELETE"</strong> to confirm</label>
                        <input type="text" name="confirm_text" required
                            class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-red-500">
                    </div>
                    <button type="submit"
                        onclick="showLoadingAndRedirect2('HomePage.php', event)"
                        class="bg-red-600 text-white py-2 px-6 rounded-lg hover:bg-red-700 transition-all duration-300">
                        Delete My Account
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Loading Overlays -->
    <div id="loadingOverlay" class="fixed inset-0 bg-black bg-opacity-80 text-white hidden z-50 flex flex-col items-center justify-center space-y-4">
        <div class="animate-spin h-10 w-10 border-t-4 border-white rounded-full"></div>
        <div>Logging out...</div>
    </div>
    <div id="loadingOverlay2" class="fixed inset-0 bg-black bg-opacity-80 text-white hidden z-50 flex flex-col items-center justify-center space-y-4">
        <div class="animate-spin h-10 w-10 border-t-4 border-white rounded-full"></div>
        <div>Deleting account...</div>
    </div>



<?php include 'footer_logged_homepage.php'; ?>
    <?php
    include 'chatbot.php'; // Include chatbot functionality
    ?>

    <script>
        function animateAndRedirect(button, targetUrl) {
            button.classList.add('scale-90');
            setTimeout(() => {
                window.location.href = targetUrl;
            }, 150);
        }

        function showLoadingAndRedirect(targetUrl) {
            const confirmLogout = confirm("Are you sure you want to logout?");
            if (confirmLogout) {
                const overlay = document.getElementById("loadingOverlay");
                if (overlay) overlay.classList.remove("hidden");
                setTimeout(() => {
                    window.location.href = targetUrl;
                }, 3000);
            }
        }

        function showLoadingAndRedirect2(url, e) {
            const confirmDelete = confirm("Are you sure you want to DELETE your account?");
            if (!confirmDelete) {
                e.preventDefault();
                return;
            }
            document.getElementById("loadingOverlay2").classList.remove("hidden");
        }

        // Detect form changes and toggle Save Changes button
        const form = document.getElementById('profileForm');
        const saveBtn = document.getElementById('saveChangesBtn');
        const logoutBtn = document.getElementById('logoutBtn');
        const originalData = new FormData(form);

        form.addEventListener('input', () => {
            const currentData = new FormData(form);
            let changed = false;

            for (let [key, value] of currentData.entries()) {
                if (originalData.get(key) !== value) {
                    changed = true;
                    break;
                }
            }

            if (changed) {
                saveBtn.classList.remove('hidden');
                logoutBtn.classList.add('hidden');
            } else {
                saveBtn.classList.add('hidden');
                logoutBtn.classList.remove('hidden');
            }
        });
        document.addEventListener("DOMContentLoaded", () => {
            const emailInput = document.querySelector('input[name="email"]');
            const saveButton = document.querySelector('#saveChangesBtn');

            const emailFeedback = document.createElement('p');
            emailFeedback.classList.add('mt-1', 'text-sm');
            emailInput.insertAdjacentElement('afterend', emailFeedback);

            function validateEmail() {
                const email = emailInput.value.trim();

                // Stricter regex: domain ending must be 2-6 alphabetic characters
                const regex = /^[^\s@]+@[^\s@]+\.[a-zA-Z]{2,6}$/;

                if (!regex.test(email)) {
                    emailFeedback.textContent = "Invalid email format.";
                    emailFeedback.classList.remove('text-green-500');
                    emailFeedback.classList.add('text-red-500');
                    saveButton.disabled = true;
                    saveButton.classList.add('opacity-50', 'cursor-not-allowed');
                } else {
                    emailFeedback.textContent = "Valid email.";
                    emailFeedback.classList.remove('text-red-500');
                    emailFeedback.classList.add('text-green-500');
                    saveButton.disabled = false;
                    saveButton.classList.remove('opacity-50', 'cursor-not-allowed');
                }
            }

            emailInput.addEventListener('input', validateEmail);

            // Trigger once on load
            validateEmail();
        });
    </script>
</body>

</html>