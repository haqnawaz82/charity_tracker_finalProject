<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit;
}
require_once 'db_connection.php';
if(!isset($_GET['id'])) header("Location: beneficiaries.php");
$id = intval($_GET['id']);
$message = "";

$stmt = $conn->prepare("SELECT * FROM beneficiaries WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$result = $stmt->get_result();
$beneficiary = $result->fetch_assoc();
$stmt->close();

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    if($name && $email){
        $stmt = $conn->prepare("UPDATE beneficiaries SET name=?, email=?, phone=?, address=? WHERE id=?");
        $stmt->bind_param("ssssi", $name, $email, $phone, $address, $id);
        if($stmt->execute()){
            header("Location: beneficiaries.php");
            exit;
        } else {
            $message = "Error updating beneficiary!";
        }
        $stmt->close();
    } else {
        $message = "Please fill all required fields!";
    }
}

include 'templates/header.php';
?>

<main class="p-8">
<h2 class="text-xl font-bold mb-4">Edit Beneficiary</h2>
<?php if($message): ?><div class="mb-4 text-red-500"><?= $message ?></div><?php endif; ?>
<form method="POST" class="space-y-4 max-w-md">
    <input type="text" name="name" value="<?= htmlspecialchars($beneficiary['name']) ?>" class="w-full px-4 py-2 border rounded" required>
    <input type="email" name="email" value="<?= htmlspecialchars($beneficiary['email']) ?>" class="w-full px-4 py-2 border rounded" required>
    <input type="text" name="phone" value="<?= htmlspecialchars($beneficiary['phone']) ?>" class="w-full px-4 py-2 border rounded">
    <input type="text" name="address" value="<?= htmlspecialchars($beneficiary['address']) ?>" class="w-full px-4 py-2 border rounded">
    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Update Beneficiary</button>
</form>
</main>

<?php include 'templates/footer.php'; ?>
