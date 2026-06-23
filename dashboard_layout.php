<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard</title>
    <meta name="description" content="AppleCare+ Dashboard - Manage products and users">
    <link rel="icon" href="Pic/AppleCarePlusLogo.jpg">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="bg-gray-100 flex">

    <!-- Sidebar -->
    <?php include('sidebar_dashboard.php'); ?>

    <!-- Main Content Wrapper -->
    <div class="flex-1 flex flex-col">
        <!-- Navigation Bar -->
        <?php include('nav_bar_for_dashboard.php'); ?>

        <!-- Main Content -->
        <main class="flex-1 p-6 pt-24 md:pt-6 ml-0 md:ml-64">
            <!-- Dynamic content rendered here -->
            <?php echo $content; ?>
        </main>

    </div>

</body>

</html>
