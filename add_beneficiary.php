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
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    if($name && $email){
        $stmt = $conn->prepare("INSERT INTO beneficiaries (name,email,phone,address) VALUES (?,?,?,?)");
        $stmt->bind_param("ssss", $name, $email, $phone, $address);
        if($stmt->execute()){
            header("Location: beneficiaries.php");
            exit;
        } else {
            $message = "Error adding beneficiary!";
        }
        $stmt->close();
    } else {
        $message = "Please fill all required fields!";
    }
}
include 'templates/header.php';
?>

<main class="p-8">
    <h2 class="text-xl font-bold mb-4">Add Beneficiary</h2>
    <?php if($message): ?><div class="mb-4 text-red-500"><?= $message ?></div><?php endif; ?>
    <form method="POST" class="space-y-4 max-w-md">
        <input type="text" name="name" placeholder="Name" class="w-full px-4 py-2 border rounded" required>
        <input type="email" name="email" placeholder="Email" class="w-full px-4 py-2 border rounded" required>
        <input type="text" name="phone" placeholder="Phone" class="w-full px-4 py-2 border rounded">
        <input type="text" name="address" placeholder="Address" class="w-full px-4 py-2 border rounded">
        <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">Add Beneficiary</button>
    </form>
</main>

<?php include 'templates/footer.php'; ?>
