<!DOCTYPE html>
<html lang="en" class="transition-colors duration-300">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sign Up - AppleCare+</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white text-black dark:bg-black dark:text-white flex items-center justify-center h-screen font-sans transition-colors duration-500">

  <div class="w-full max-w-md bg-white dark:bg-black p-8 rounded shadow-md border border-black dark:border-white transition-colors duration-500">
    <h2 class="text-2xl font-semibold mb-6 text-center">Create an Account</h2>
    <form>
      <label class="block mb-4">
        <span class="block mb-1">Full Name</span>
        <input type="text" class="w-full px-4 py-2 rounded bg-white dark:bg-black border border-black dark:border-white focus:outline-none focus:ring-2 focus:ring-black dark:focus:ring-white transition-all" required>
      </label>
      <label class="block mb-4">
        <span class="block mb-1">Email</span>
        <input type="email" class="w-full px-4 py-2 rounded bg-white dark:bg-black border border-black dark:border-white focus:outline-none focus:ring-2 focus:ring-black dark:focus:ring-white transition-all" required>
      </label>
      <label class="block mb-6">
        <span class="block mb-1">Password</span>
        <input type="password" class="w-full px-4 py-2 rounded bg-white dark:bg-black border border-black dark:border-white focus:outline-none focus:ring-2 focus:ring-black dark:focus:ring-white transition-all" required>
      </label>
      <button type="submit" class="w-full bg-black text-white dark:bg-white dark:text-black py-2 rounded hover:opacity-80 transition-opacity">Sign Up</button>
    </form>
    <p class="mt-4 text-sm text-center">Already have an account? <a href="Login.php" class="underline hover:opacity-70 transition-opacity">Login</a></p>
  </div>

</body>
</html>
