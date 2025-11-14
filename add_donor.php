<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit;
}
require_once 'db_connection.php';
$message = "";

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    if($name && $email){
        $stmt = $conn->prepare("INSERT INTO donors (name, email) VALUES (?, ?)");
        $stmt->bind_param("ss", $name, $email);
        if($stmt->execute()){
            header("Location: donors.php");
            exit;
        } else {
            $message = "Error adding donor!";
        }
        $stmt->close();
    } else {
        $message = "Please fill all fields!";
    }
}
include 'templates/header.php';
?>

<main class="p-8">
    <h2 class="text-xl font-bold mb-4">Add Donor</h2>
    <?php if($message): ?><div class="mb-4 text-red-500"><?= $message ?></div><?php endif; ?>
    <form method="POST" class="space-y-4 max-w-md">
        <input type="text" name="name" placeholder="Donor Name" class="w-full px-4 py-2 border rounded" required>
        <input type="email" name="email" placeholder="Donor Email" class="w-full px-4 py-2 border rounded" required>
        <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">Add Donor</button>
    </form>
</main>

<?php include 'templates/footer.php'; ?>
