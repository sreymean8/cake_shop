<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Welcome</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="flex items-center justify-center h-screen bg-green-100">

  <div class="bg-white p-6 rounded-xl shadow-lg w-96 text-center">
    <h2 class="text-2xl font-bold text-green-600 mb-4">🎉 Welcome</h2>
    <p class="mb-6">You are logged in as <b><?php echo $_SESSION['user']; ?></b></p>
    <a href="logout.php" class="w-full bg-red-500 text-white py-2 px-4 rounded-lg hover:bg-red-600">Sign Out</a>
  </div>

</body>
</html>
