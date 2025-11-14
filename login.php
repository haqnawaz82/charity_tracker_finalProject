<?php
session_start();
require_once 'db_connection.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Prepare statement to prevent SQL injection
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // Verify hashed password
        if (password_verify($password, $row['password'])) {
            // Successful login
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = $row['role'];
            header("Location: index.php");
            exit;
        } else {
            $message = "Incorrect password!";
        }
    } else {
        $message = "User not found!";
    }

    $stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Charity Tracker</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

<div class="bg-white p-8 rounded shadow w-full max-w-md">
    <h2 class="text-2xl font-bold mb-4 text-center">Login</h2>

    <?php if($message): ?>
        <div class="mb-4 text-red-500 text-center font-semibold"><?php echo $message; ?></div>
    <?php endif; ?>

    <form method="POST" class="space-y-4">
        <input type="text" name="username" placeholder="Username" required
               class="w-full px-4 py-2 border rounded focus:ring-2 focus:ring-green-500">
        <input type="password" name="password" placeholder="Password" required
               class="w-full px-4 py-2 border rounded focus:ring-2 focus:ring-green-500">
        <button type="submit"
                class="w-full py-2 bg-green-600 text-white rounded hover:bg-green-700 transition">
            Login
        </button>
    </form>
</div>

</body>
</html>
