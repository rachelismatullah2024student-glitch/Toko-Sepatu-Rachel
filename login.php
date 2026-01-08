<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {
    $user = mysqli_real_escape_string($conn, $_POST['user']);
    $pass = $_POST['pass'];

    $query = mysqli_query($conn, "SELECT * FROM admin WHERE username='$user' AND password='$pass'");
    if (mysqli_num_rows($query) > 0) {
        $_SESSION['is_admin'] = true;
        $_SESSION['admin_name'] = $user;
        header("Location: index.php?page=admin");
    } else {
        $error = "Username atau Password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin - FootVibe</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 h-screen flex items-center justify-center">
    <div class="bg-white p-10 rounded-3xl shadow-2xl w-full max-w-md">
        <h2 class="text-3xl font-bold mb-6 text-center text-gray-800">ADMIN LOGIN</h2>
        <?php if(isset($error)): ?>
            <div class="bg-red-100 text-red-600 p-3 rounded-lg mb-4 text-center"><?= $error ?></div>
        <?php endif; ?>
        <form method="POST" class="space-y-4">
            <input type="text" name="user" placeholder="Username" required class="w-full px-4 py-3 border rounded-xl outline-none focus:ring-2 focus:ring-orange-500">
            <input type="password" name="pass" placeholder="Password" required class="w-full px-4 py-3 border rounded-xl outline-none focus:ring-2 focus:ring-orange-500">
            <button type="submit" name="login" class="w-full bg-orange-500 text-white py-4 rounded-xl font-bold hover:bg-orange-600 transition">MASUK</button>
        </form>
    </div>
</body>
</html>