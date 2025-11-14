<?php
session_start();
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit;
}
require_once 'db_connection.php';
if(!isset($_GET['id'])) header("Location: donations.php");
$id = intval($_GET['id']);
$message = "";

// Fetch donation
$stmt = $conn->prepare("SELECT * FROM donations WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$result = $stmt->get_result();
$donation = $result->fetch_assoc();
$stmt->close();

// Fetch donors & beneficiaries
$donors = $conn->query("SELECT id,name FROM donors")->fetch_all(MYSQLI_ASSOC);
$beneficiaries = $conn->query("SELECT id,name FROM beneficiaries")->fetch_all(MYSQLI_ASSOC);

// Update donation
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $donor_id = intval($_POST['donor_id']);
    $beneficiary_id = intval($_POST['beneficiary_id']);
    $amount = floatval($_POST['amount']);

    $stmt = $conn->prepare("UPDATE donations SET donor_id=?, beneficiary_id=?, amount=? WHERE id=?");
    $stmt->bind_param("iidi",$donor_id, $beneficiary_id, $amount, $id);
    if($stmt->execute()){
        header("Location: donations.php");
        exit;
    } else {
        $message = "Error updating donation!";
    }
    $stmt->close();
}

include 'templates/header.php';
?>

<main class="p-8">
<h2 class="text-xl font-bold mb-4">Edit Donation</h2>
<?php if($message): ?><div class="mb-4 text-red-500"><?= $message ?></div><?php endif; ?>
<form method="POST" class="space-y-4 max-w-md">
    <select name="donor_id" class="w-full px-3 py-2 border rounded" required>
        <?php foreach($donors as $d): ?>
            <option value="<?= $d['id'] ?>" <?= $d['id']==$donation['donor_id']?'selected':'' ?>><?= htmlspecialchars($d['name']) ?></option>
        <?php endforeach; ?>
    </select>
    <select name="beneficiary_id" class="w-full px-3 py-2 border rounded" required>
        <?php foreach($beneficiaries as $b): ?>
            <option value="<?= $b['id'] ?>" <?= $b['id']==$donation['beneficiary_id']?'selected':'' ?>><?= htmlspecialchars($b['name']) ?></option>
        <?php endforeach; ?>
    </select>
    <input type="number" step="0.01" name="amount" value="<?= $donation['amount'] ?>" class="w-full px-3 py-2 border rounded" required>
    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Update Donation</button>
</form>
</main>

<?php include 'templates/footer.php'; ?>
