<?php
require_once("AppleCarePlusdb.php");

// Handle role update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_role_id']) && isset($_POST['role'])) {
        $userId = $_POST['update_role_id'];
        $newRole = $_POST['role'];

        $stmt = $conn->prepare("UPDATE users SET role = :role WHERE id = :id");
        $stmt->bindParam(':role', $newRole);
        $stmt->bindParam(':id', $userId);
        $stmt->execute();
    }

    // Handle delete user
    if (isset($_POST['delete_user_id'])) {
        $deleteId = $_POST['delete_user_id'];

        $stmt = $conn->prepare("DELETE FROM users WHERE id = :id");
        $stmt->bindParam(':id', $deleteId);
        $stmt->execute();
    }
}

// Fetch all users
$stmt = $conn->query("SELECT id, username, email, role, created_at FROM users");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>AppleCare+ User Role Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-6 font-sans">
    <div class="max-w-7xl mx-auto bg-white p-6 rounded-xl shadow-md">
        <h1 class="text-2xl font-semibold mb-4">AppleCare+ User Role Management</h1>

        <div class="overflow-x-auto">
            <table class="min-w-full table-auto border-collapse border border-gray-300">
                <thead>
                    <tr class="bg-gray-200 text-gray-700">
                        <th class="p-3 text-left">Username</th>
                        <th class="p-3 text-left">Email</th>
                        <th class="p-3 text-left">Role</th>
                        <th class="p-3 text-left">Created At</th>
                        <th class="p-3 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr class="border-t border-gray-200 hover:bg-gray-50">
                            <td class="p-3"><?= htmlspecialchars($user['username']) ?></td>
                            <td class="p-3"><?= htmlspecialchars($user['email']) ?></td>
                            <td class="p-3"><?= htmlspecialchars($user['role']) ?></td>
                            <td class="p-3"><?= htmlspecialchars($user['created_at']) ?></td>
                            <td class="p-3">
                                <div class="flex flex-col md:flex-row gap-2">
                                    <!-- Update Form -->
                                    <form method="POST" class="flex flex-col sm:flex-row gap-2">
                                        <input type="hidden" name="update_role_id" value="<?= $user['id'] ?>">
                                        <select name="role" class="border rounded px-2 py-1">
                                            <option value="Admin" <?= $user['role'] === 'Admin' ? 'selected' : '' ?>>Admin</option>
                                            <option value="User" <?= $user['role'] === 'User' ? 'selected' : '' ?>>User</option>
                                        </select>
                                        <button type="submit" class="bg-black hover:bg-blue-600 text-white px-3 py-1 rounded">Update</button>
                                    </form>

                                    <!-- Delete Form -->
                                    <form method="POST" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                        <input type="hidden" name="delete_user_id" value="<?= $user['id'] ?>">
                                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>

</html>