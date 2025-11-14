<?php
session_start();
require_once 'db_connection.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Fetch counts safely
$donors_count = 0;
$beneficiaries_count = 0;
$donations_count = 0;

$result = $conn->query("SELECT COUNT(*) AS total FROM donors");
if($result) $donors_count = $result->fetch_assoc()['total'];

$result = $conn->query("SELECT COUNT(*) AS total FROM beneficiaries");
if($result) $beneficiaries_count = $result->fetch_assoc()['total'];

$result = $conn->query("SELECT COUNT(*) AS total FROM donations");
if($result) $donations_count = $result->fetch_assoc()['total'];

// Fetch latest donations
$latest_donations = $conn->query("
    SELECT d.amount, d.donation_date, donors.name AS donor_name, beneficiaries.name AS beneficiary_name
    FROM donations d
    JOIN donors ON d.donor_id = donors.id
    JOIN beneficiaries ON d.beneficiary_id = beneficiaries.id
    ORDER BY d.donation_date DESC
    LIMIT 5
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Charity Tracker</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<header class="bg-green-600 text-white p-4">
    <h1 class="text-xl font-bold">Charity Tracker</h1>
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
    <div class="grid grid-cols-3 gap-4 mb-6">
        <div class="bg-white p-4 rounded shadow text-center">
            <h2 class="text-lg font-bold">Donors</h2>
            <p class="text-2xl font-semibold"><?php echo $donors_count; ?></p>
        </div>
        <div class="bg-white p-4 rounded shadow text-center">
            <h2 class="text-lg font-bold">Beneficiaries</h2>
            <p class="text-2xl font-semibold"><?php echo $beneficiaries_count; ?></p>
        </div>
        <div class="bg-white p-4 rounded shadow text-center">
            <h2 class="text-lg font-bold">Donations</h2>
            <p class="text-2xl font-semibold"><?php echo $donations_count; ?></p>
        </div>
    </div>

    <h2 class="text-xl font-bold mb-2">Latest Donations</h2>
    <div class="bg-white p-4 rounded shadow overflow-x-auto">
        <table class="w-full table-auto border-collapse border border-gray-300">
            <thead>
                <tr class="bg-gray-200">
                    <th class="border p-2">Donor</th>
                    <th class="border p-2">Beneficiary</th>
                    <th class="border p-2">Amount</th>
                    <th class="border p-2">Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($latest_donations && $latest_donations->num_rows > 0): ?>
                    <?php while ($row = $latest_donations->fetch_assoc()): ?>
                        <tr>
                            <td class="border p-2"><?php echo htmlspecialchars($row['donor_name']); ?></td>
                            <td class="border p-2"><?php echo htmlspecialchars($row['beneficiary_name']); ?></td>
                            <td class="border p-2"><?php echo $row['amount']; ?></td>
                            <td class="border p-2"><?php echo $row['donation_date']; ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="border p-2 text-center">No donations yet.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

</body>
</html>
