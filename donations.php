<?php
session_start();
require_once 'db_connection.php';

// Redirect if not logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

// Handle delete request
if(isset($_GET['delete'])){
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM donations WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: donations.php");
    exit;
}

// Fetch all donations
$donations = $conn->query("
    SELECT d.id, d.amount, d.donation_date,
           donors.name AS donor_name,
           beneficiaries.name AS beneficiary_name
    FROM donations d
    JOIN donors ON d.donor_id = donors.id
    JOIN beneficiaries ON d.beneficiary_id = beneficiaries.id
    ORDER BY d.donation_date DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Donations - Charity Tracker</title>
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
    <h2 class="text-2xl font-bold mb-4 text-green-600">All Donations</h2>
    
    <div class="bg-white p-4 rounded shadow overflow-x-auto">
        <table class="w-full table-auto border-collapse border border-gray-300">
            <thead>
                <tr class="bg-gray-200">
                    <th class="border p-2">Donor</th>
                    <th class="border p-2">Beneficiary</th>
                    <th class="border p-2">Amount</th>
                    <th class="border p-2">Date</th>
                    <th class="border p-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if($donations && $donations->num_rows > 0): ?>
                    <?php while($row = $donations->fetch_assoc()): ?>
                        <tr>
                            <td class="border p-2"><?php echo htmlspecialchars($row['donor_name']); ?></td>
                            <td class="border p-2"><?php echo htmlspecialchars($row['beneficiary_name']); ?></td>
                            <td class="border p-2"><?php echo $row['amount']; ?></td>
                            <td class="border p-2"><?php echo $row['donation_date']; ?></td>
                            <td class="border p-2 space-x-2">
                                <a href="edit_donation.php?id=<?php echo $row['id']; ?>" class="text-blue-600 hover:underline">Edit</a>
                                <a href="donations.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?');" class="text-red-600 hover:underline">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="border p-2 text-center">No donations found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

</body>
</html>
