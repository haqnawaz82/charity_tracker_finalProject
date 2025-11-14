<?php
session_start();
require_once 'db_connection.php';

// Redirect if not logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$message = "";

// Fetch all donors and beneficiaries
$donors = $conn->query("SELECT id, name FROM donors");
$beneficiaries = $conn->query("SELECT id, name FROM beneficiaries");

// Handle form submission
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $donor_id = (int)$_POST['donor_id'];
    $beneficiary_id = (int)$_POST['beneficiary_id'];
    $amount = (float)$_POST['amount'];

    $stmt = $conn->prepare("INSERT INTO donations (donor_id, beneficiary_id, amount) VALUES (?, ?, ?)");
    $stmt->bind_param("iid", $donor_id, $beneficiary_id, $amount);

    if($stmt->execute()){
        $message = "Donation added successfully!";
    } else {
        $message = "Failed to add donation.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Donation - Charity Tracker</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<header class="bg-green-600 text-white p-4">
    <h1 class="text-xl font-bold">Add Donation</h1>
    <nav class="mt-2 space-x-4">
        <a href="index.php">Dashboard</a>
        <a href="donors.php">Donors</a>
        <a href="beneficiaries.php">Beneficiaries</a>
        <a href="donate.php">Add Donation</a>
        <a href="donations.php">Donations</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<main class="p-4">
    <div class="bg-white p-6 rounded shadow max-w-md mx-auto">
        <?php if($message): ?>
            <div class="mb-4 text-green-600 font-semibold"><?php echo $message; ?></div>
        <?php endif; ?>

        <form method="POST" class="space-y-4">
            <label class="block">
                Donor:
                <select name="donor_id" required class="w-full px-3 py-2 border rounded">
                    <option value="">Select Donor</option>
                    <?php while($row = $donors->fetch_assoc()): ?>
                        <option value="<?php echo $row['id']; ?>"><?php echo htmlspecialchars($row['name']); ?></option>
                    <?php endwhile; ?>
                </select>
            </label>

            <label class="block">
                Beneficiary:
                <select name="beneficiary_id" required class="w-full px-3 py-2 border rounded">
                    <option value="">Select Beneficiary</option>
                    <?php while($row = $beneficiaries->fetch_assoc()): ?>
                        <option value="<?php echo $row['id']; ?>"><?php echo htmlspecialchars($row['name']); ?></option>
                    <?php endwhile; ?>
                </select>
            </label>

            <label class="block">
                Amount:
                <input type="number" name="amount" step="0.01" required class="w-full px-3 py-2 border rounded" placeholder="Enter donation amount">
            </label>

            <button type="submit" class="w-full py-2 bg-green-600 text-white rounded hover:bg-green-700">Add Donation</button>
        </form>
    </div>
</main>

</body>
</html>
