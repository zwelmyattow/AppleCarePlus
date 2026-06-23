<?php
include('AppleCarePlusdb.php');
$sql = "SELECT * FROM accessories";

$stmt = $conn->prepare($sql);
$stmt->execute();
$accessories = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-2xl font-semibold mb-4 text-gray-800">Accessories Table</h2>
    
    <div class="overflow-x-auto">
        <table class="min-w-full table-auto border border-gray-200">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-4 py-2">Name</th>
                    <th class="px-4 py-2">Category</th>
                    <th class="px-4 py-2">Price</th>
                    <th class="px-4 py-2">Stock</th>
                    <th class="px-4 py-2">Image</th>
                    <th class="px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($accessories as $accessory): ?>
                    <tr class="border-t border-gray-200 hover:bg-gray-50">
                        <td class="px-4 py-2"><?= htmlspecialchars($accessory['name']) ?></td>
                        <td class="px-4 py-2"><?= htmlspecialchars($accessory['category']) ?></td>
                        <td class="px-4 py-2">$<?= number_format($accessory['price'], 2) ?></td>
                        <td class="px-4 py-2"><?= $accessory['stock_quantity'] ?></td>
                        <td class="px-4 py-2">
                            <img src="<?= htmlspecialchars($accessory['image_url']) ?>" alt="<?= htmlspecialchars($accessory['name']) ?>" class="w-16 h-16 object-cover rounded" width="150px">
                        </td>
                        <td class="px-4 py-2 space-x-2">
                            <a href="edit_accessory.php?id=<?= $accessory['id'] ?>" class="inline-block bg-yellow-400 hover:bg-yellow-500 text-white text-sm px-3 py-1 rounded transition">Edit</a>
                            <a href="delete_accessory.php?id=<?= $accessory['id'] ?>" onclick="return confirm('Are you sure you want to delete this accessory?');" class="inline-block bg-red-500 hover:bg-red-600 text-white text-sm px-3 py-1 rounded transition">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
