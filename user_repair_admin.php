<?php
session_start();
require 'AppleCarePlusdb.php';

if (!isset($_SESSION['id'])) {
    header("Location: HomePage.php");
    exit();
}

$user_id = $_SESSION['id'];

// Cancel repair
if (isset($_GET['cancel'])) {
    $cancel_id = (int)$_GET['cancel'];
    $stmt = $conn->prepare("DELETE FROM repairs WHERE id = :id AND user_id = :user_id AND status = 'Pending'");
    $stmt->execute([':id' => $cancel_id, ':user_id' => $user_id]);
    header("Location: user_repair_admin.php");
    exit();
}

// Edit repair
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_id'])) {
    $edit_id = (int)$_POST['edit_id'];
    $new_date = $_POST['edit_date'];
    $new_time = $_POST['edit_time'];
    $datetime = strtotime("$new_date $new_time");

    if ($datetime > time()) {
        $stmt = $conn->prepare("UPDATE repairs SET preferred_date = :date, preferred_time = :time WHERE id = :id AND user_id = :user_id AND status = 'Pending'");
        $stmt->execute([
            ':date' => $new_date,
            ':time' => $new_time,
            ':id' => $edit_id,
            ':user_id' => $user_id
        ]);
        header("Location: user_repairs.php");
        exit();
    }
}

$stmt = $conn->prepare("SELECT * FROM repairs WHERE user_id = :user_id ORDER BY preferred_date DESC, preferred_time DESC");
$stmt->execute([':user_id' => $user_id]);
$repairs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<link rel="icon" type="image/x-icon" href="Pic/AppleCarePlusLogo.jpg">
<title>AppleCare+</title>
<html lang="en" class="scroll-smooth" style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>My Repairs</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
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
</head>

<body>
    <?php include('nav_bar_for_user_repair_admin.php') ?>
    <div class="bg-gradient-to-b from-gray-100 to-white min-h-screen py-12 px-4 fade-in bg-white text-black font-sans leading-relaxed tracking-wide">
        <div class="max-w-7xl mx-auto bg-white rounded-2xl shadow-2xl border border-gray-200 p-10" style="box-shadow: 0 8px 32px 0 rgba(60,60,60,0.10);">
            <h2 class="text-4xl font-semibold text-center mb-10 text-gray-900 select-none tracking-tight" style="font-family: 'SF Pro Display', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;">
                <span class="inline-block align-middle mr-2">🛠️</span> My Repair Bookings
            </h2>

            <?php if ($repairs): ?>
                <div class="overflow-x-auto rounded-xl border border-gray-100 shadow bg-white text-black font-sans leading-relaxed tracking-wide fade-in">
                    <table class="min-w-full divide-y divide-gray-200" style="font-family: 'SF Pro Text', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;">
                        <thead class="bg-gray-50">
                            <tr>
                                <?php
                                $headers = ['Device', 'Issue', 'Date', 'Time', 'Service Center', 'Status', 'Cost', 'Actions'];
                                foreach ($headers as $header) {
                                    echo "<th scope='col' class='px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider' style='letter-spacing: 0.04em;'>$header</th>";
                                }
                                ?>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100 text-gray-800">
                            <?php foreach ($repairs as $repair):
                                $status = $repair['status'];
                                $color = match ($status) {
                                    'Approved' => 'text-green-600',
                                    'Declined' => 'text-red-500',
                                    'In Progress' => 'text-yellow-500',
                                    'Awaiting Parts' => 'text-purple-500',
                                    default => 'text-gray-500'
                                };
                                $rowBg = $status === 'Pending' ? 'bg-gray-50 hover:bg-gray-100' : '';
                            ?>
                                <tr class="<?= $rowBg ?> transition-colors duration-150">
                                    <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900"><?= htmlspecialchars($repair['device_type']) ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap"><?= htmlspecialchars($repair['issue_description']) ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap"><?= $repair['preferred_date'] ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap"><?= $repair['preferred_time'] ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap"><?= htmlspecialchars($repair['service_center']) ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="font-semibold <?= $color ?> rounded px-2 py-1" style="background:rgba(0,0,0,0.03);"><?= $status ?></span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap font-semibold text-gray-700">
                                        <?= isset($repair['repair_cost']) ? '$' . number_format($repair['repair_cost'], 2) : '<span class="text-gray-400 italic">N/A</span>' ?>
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap space-x-2">
                                        <?php if ($status === 'Pending'): ?>
                                            <a href="?cancel=<?= $repair['id'] ?>"
                                                class="inline-block px-4 py-2 rounded-lg text-white bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 transition font-semibold shadow"
                                                style="font-family: inherit; box-shadow: 0 2px 8px 0 rgba(255,0,0,0.08);"
                                                onclick="return confirm('Cancel this booking?')">
                                                Cancel
                                            </a>
                                            <button
                                                onclick="openEditModal(<?= $repair['id'] ?>, '<?= $repair['preferred_date'] ?>', '<?= $repair['preferred_time'] ?>')"
                                                class="inline-block px-4 py-2 rounded-lg text-gray-900 bg-gradient-to-r from-yellow-200 to-yellow-300 hover:from-yellow-300 hover:to-yellow-400 transition font-semibold shadow"
                                                style="font-family: inherit; box-shadow: 0 2px 8px 0 rgba(255,200,0,0.08);">
                                                Edit
                                            </button>
                                        <?php else: ?>
                                            <span class="text-gray-400 italic text-sm select-none">N/A</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-center text-gray-400 italic mt-16 select-none" style="font-size: 1.2rem;">No repair bookings found.</p>
            <?php endif; ?>
        </div>

        <!-- Edit Modal -->
        <div id="editModal" class="fixed inset-0 bg-black bg-opacity-40 hidden justify-center items-center z-50">
            <div class="bg-white rounded-2xl shadow-xl max-w-md w-full p-8 mx-4">
                <h3 class="text-xl font-semibold mb-6 text-gray-900">✏️ Edit Booking</h3>
                <form method="POST" class="space-y-6">
                    <input type="hidden" name="edit_id" id="edit_id" />
                    <div>
                        <label for="edit_date" class="block mb-2 text-sm font-medium text-gray-700">New Date</label>
                        <input type="date" name="edit_date" id="edit_date" min="<?= date('Y-m-d') ?>" required
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition" />
                    </div>
                    <div>
                        <label for="edit_time" class="block mb-2 text-sm font-medium text-gray-700">New Time</label>
                        <input type="time" name="edit_time" id="edit_time" min="09:00" max="18:00" required
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition" />
                    </div>
                    <div class="flex justify-end space-x-4">
                        <button type="button" onclick="closeEditModal()"
                            class="px-6 py-2 rounded-lg bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold transition">
                            Cancel
                        </button>
                        <button type="submit"
                            class="px-6 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold transition">
                            Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openEditModal(id, date, time) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_date').value = date;
            document.getElementById('edit_time').value = time;
            document.getElementById('editModal').classList.remove('hidden');
            document.getElementById('editModal').classList.add('flex');
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
            document.getElementById('editModal').classList.remove('flex');
        }
    </script>

    <!-- Footer -->
    <?php include 'footer_admin.php'; ?>
    <?php
    include 'chatbot.php'; // Include chatbot functionality
    ?>
</body>

</html>