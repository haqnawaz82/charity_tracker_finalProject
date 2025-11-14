<?php
session_start();
require_once 'db_connection.php';

// Redirect if not logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

if(!isset($_GET['id'])){
    header("Location: donations.php");
    exit;
}

$id = (int)$_GET['id'];
$message = "";

// Fetch donation details
$stmt = $conn->prepare("
    SELECT donor_id, beneficiary_id, amount 
    FROM donations WHERE id=?
");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
if($result->num_rows == 0){
    header("Location: donations.php");
    exit;
}
$donation = $result->fetch_assoc();
$stmt->close();

// Fetch all donors and beneficiaries
$donors = $conn->query("SELECT id, name FROM donors");
$beneficiaries = $conn->query("SELECT id, name FROM beneficiaries");

// Handle form submission
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $donor_id = (int)$_POST['donor_id'];
    $beneficiary_id = (int)$_POST['beneficiary_id'];
    $amount = (float)$_POST['amount'];

    $stmt = $conn->prepare("UPDATE donations SET donor_id=?, beneficiary_id=?, amount=? WHERE id=?");
    $stmt->bind_param("iidi", $donor_id, $beneficiary_id, $amount, $id);
    if($stmt->execute()){
        header("Location: donations.php");
        exit;
    } else {
        $message = "Failed to update donation.";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Donation</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<header class="bg-green-600 text-white p-4">
    <h1 class="text-xl font-bold">Edit Donation</h1>
</header>

<main class="p-4">
    <div class="bg-white p-6 rounded shadow max-w-md mx-auto">
        <?php if($message): ?>
            <div class="mb-4 text-red-500"><?php echo $message; ?></div>
        <?php endif; ?>

        <form method="POST" class="space-y-4">
            <label class="block">
                Donor:
                <select name="donor_id" required class="w-full px-3 py-2 border rounded">
                    <?php while($row = $donors->fetch_assoc()): ?>
                        <option value="<?php echo $row['id']; ?>" <?php echo ($row['id'] == $donation['donor_id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($row['name']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </label>

            <label class="block">
                Beneficiary:
                <select name="beneficiary_id" required class="w-full px-3 py-2 border rounded">
                    <?php while($row = $beneficiaries->fetch_assoc()): ?>
                        <option value="<?php echo $row['id']; ?>" <?php echo ($row['id'] == $donation['beneficiary_id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($row['name']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </label>

            <label class="block">
                Amount:
                <input type="number" name="amount" step="0.01" value="<?php echo $donation['amount']; ?>" required class="w-full px-3 py-2 border rounded">
            </label>

            <button type="submit" class="w-full py-2 bg-green-600 text-white rounded hover:bg-green-700">Update Donation</button>
        </form>
    </div>
</main>

</body>
</html>
