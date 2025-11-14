<?php
include 'templates/header.php';
require_once 'db_connection.php';

// Fetch counts
$totalDonors = $conn->query("SELECT COUNT(*) as total FROM donors")->fetch_assoc()['total'];
$totalBeneficiaries = $conn->query("SELECT COUNT(*) as total FROM beneficiaries")->fetch_assoc()['total'];

// Latest 5 donors
$latestDonors = $conn->query("SELECT * FROM donors ORDER BY id DESC LIMIT 5");

// Latest 5 beneficiaries
$latestBeneficiaries = $conn->query("SELECT * FROM beneficiaries ORDER BY id DESC LIMIT 5");
?>

<main>
    <h2 class="text-3xl font-bold mb-6">Dashboard</h2>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
        <div class="bg-green-200 p-6 rounded shadow text-center">
            <h3 class="text-xl font-semibold">Total Donors</h3>
            <p class="text-4xl font-bold"><?php echo $totalDonors; ?></p>
        </div>
        <div class="bg-blue-200 p-6 rounded shadow text-center">
            <h3 class="text-xl font-semibold">Total Beneficiaries</h3>
            <p class="text-4xl font-bold"><?php echo $totalBeneficiaries; ?></p>
        </div>
        <div class="bg-purple-200 p-6 rounded shadow text-center">
            <h3 class="text-xl font-semibold">Donors vs Beneficiaries</h3>
            <canvas id="pieChart" class="mt-4"></canvas>
        </div>
    </div>

    <!-- Recent Activity Tables -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Latest Donors -->
        <div class="bg-white p-4 rounded shadow">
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
        </div>

        <!-- Latest Beneficiaries -->
        <div class="bg-white p-4 rounded shadow">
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
        </div>
    </div>
</main>

<?php include 'templates/footer.php'; ?>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctxPie = document.getElementById('pieChart').getContext('2d');
new Chart(ctxPie, {
    type: 'pie',
    data: {
        labels: ['Donors', 'Beneficiaries'],
        datasets: [{
            label: 'Proportion',
            data: [<?php echo $totalDonors; ?>, <?php echo $totalBeneficiaries; ?>],
            backgroundColor: ['rgba(34,197,94,0.7)', 'rgba(59,130,246,0.7)'],
            borderColor: ['rgba(34,197,94,1)', 'rgba(59,130,246,1)'],
            borderWidth: 1
        }]
    },
    options: { responsive: true }
});
</script>
