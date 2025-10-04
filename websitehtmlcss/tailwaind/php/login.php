<?php
session_start();
include "db.php";

$message = "";

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = md5($_POST['password']); // hashed password

    $sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $_SESSION['user'] = $email;
        header("Location: welcome.php");
        exit();
    } else {
        $message = "❌ Invalid email or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="flex items-center justify-center h-screen bg-gradient-to-r from-blue-500 to-purple-500">

  <div class="bg-white p-6 rounded-xl shadow-lg w-80">
    <h2 class="text-2xl font-bold text-center text-blue-600 mb-4">🔑 Login</h2>
    
    <form method="POST">
      <input type="email" name="email" placeholder="Email" required
             class="w-full border rounded-lg px-3 py-2 mb-3 focus:outline-none focus:ring-2 focus:ring-blue-400">
      <input type="password" name="password" placeholder="Password" required
             class="w-full border rounded-lg px-3 py-2 mb-3 focus:outline-none focus:ring-2 focus:ring-blue-400">
      <button type="submit" name="login"
              class="w-full bg-blue-500 text-white py-2 rounded-lg hover:bg-blue-600 transition">Sign In</button>
    </form>

    <?php if ($message) echo "<p class='text-red-500 text-center mt-3'>$message</p>"; ?>
  </div>

</body>
</html>
