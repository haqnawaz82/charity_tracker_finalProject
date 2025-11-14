<?php
include 'templates/header.php';
require_once 'db_connection.php';

// Fetch total donors
$donorResult = $conn->query("SELECT COUNT(*) as total_donors FROM donors");
$donorCount = $donorResult->fetch_assoc()['total_donors'];

// Fetch total beneficiaries
$beneficiaryResult = $conn->query("SELECT COUNT(*) as total_beneficiaries FROM beneficiaries");
$beneficiaryCount = $beneficiaryResult->fetch_assoc()['total_beneficiaries'];

// Fetch latest 5 donors
$latestDonors = $conn->query("SELECT * FROM donors ORDER BY id DESC LIMIT 5");

// Fetch latest 5 beneficiaries
$latestBeneficiaries = $conn->query("SELECT * FROM beneficiaries ORDER BY id DESC LIMIT 5");
?>

<main class="p-6">
    <h2 class="text-2xl font-semibold mb-4">Reports Dashboard</h2>

    <!-- Summary Cards -->
    <div class="grid grid-cols-2 gap-4 mb-6">
        <div class="bg-green-200 p-4 rounded shadow">
            <h3 class="text-xl font-bold">Total Donors</h3>
            <p class="text-3xl"><?php echo $donorCount; ?></p>
        </div>
        <div class="bg-blue-200 p-4 rounded shadow">
            <h3 class="text-xl font-bold">Total Beneficiaries</h3>
            <p class="text-3xl"><?php echo $beneficiaryCount; ?></p>
        </div>
    </div>

    <!-- Latest Donors -->
    <section class="mb-6">
        <h3 class="text-xl font-semibold mb-2">Latest Donors</h3>
        <table class="table-auto border-collapse border border-gray-300 w-full">
            <tr class="bg-gray-200">
                <th class="border px-4 py-2">ID</th>
                <th class="border px-4 py-2">Name</th>
                <th class="border px-4 py-2">Email</th>
            </tr>
            <?php while($row = $latestDonors->fetch_assoc()): ?>
            <tr>
                <td class="border px-4 py-2"><?php echo $row['id']; ?></td>
                <td class="border px-4 py-2"><?php echo $row['name']; ?></td>
                <td class="border px-4 py-2"><?php echo $row['email']; ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </section>

    <!-- Latest Beneficiaries -->
    <section>
        <h3 class="text-xl font-semibold mb-2">Latest Beneficiaries</h3>
        <table class="table-auto border-collapse border border-gray-300 w-full">
            <tr class="bg-gray-200">
                <th class="border px-4 py-2">ID</th>
                <th class="border px-4 py-2">Name</th>
                <th class="border px-4 py-2">Email</th>
            </tr>
            <?php while($row = $latestBeneficiaries->fetch_assoc()): ?>
            <tr>
                <td class="border px-4 py-2"><?php echo $row['id']; ?></td>
                <td class="border px-4 py-2"><?php echo $row['name']; ?></td>
                <td class="border px-4 py-2"><?php echo $row['email']; ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </section>
</main>
