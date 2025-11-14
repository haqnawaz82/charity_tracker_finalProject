<?php
session_start();

// Redirect if not logged in
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

// Hardcoded user data
$user = [
    'username' => 'Haq Nawaz',
    'name' => 'Haq Nawaz',
    'email' => 'haqnawazbjr@gmail.com',
    'role' => 'Admin',
    'created_at' => '2025-11-12 04:09:25'
];

// Sample donations
$donations = [
    ['item_name' => 'Paracetamol', 'quantity' => 10, 'created_at' => '2025-11-10'],
    ['item_name' => 'Bandages', 'quantity' => 5, 'created_at' => '2025-11-11']
];

// Sample requests
$requests = [
    ['medicine_name' => 'Aspirin', 'quantity' => 5, 'status' => 'Pending', 'created_at' => '2025-11-11'],
    ['medicine_name' => 'Antibiotic', 'quantity' => 3, 'status' => 'Approved', 'created_at' => '2025-11-12']
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profile - Charity Tracker</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">
<?php include 'templates/header.php'; ?>

<main class="flex-grow container mx-auto px-4 py-8">
    <h2 class="text-3xl font-bold text-green-600 mb-6">My Profile</h2>

    <!-- User Details -->
    <div class="bg-white p-6 rounded-lg shadow-md mb-6">
        <h3 class="text-xl font-bold mb-4">User Details</h3>
        <?php echo $user['username'] . ' (Haq Nawaz)'; ?>

        <p><strong>User:</strong> <?php echo $user['ename'] . ' (Haq Nawaz)'; ?></p>

        <p><strong>Email:</strong> <?php echo $user['email'] . ' (haqnawazbjr@gmail.com)'; ?></p>

        <p><strong>Role:</strong> <?php echo $user['role'] . ' (Admin)'; ?></p>

        <p><strong>Joined:</strong> <?php echo $user['created_at'] . ' (2025-11-12 04:09:25)'; ?></p>

    </div>

    <!-- Donations -->
    <div class="bg-white p-6 rounded-lg shadow-md mb-6">
        <h3 class="text-xl font-bold mb-4">My Donations</h3>
        <table class="w-full border-collapse text-left">
            <thead>
                <tr>
                    <th class="border p-2">Item</th>
                    <th class="border p-2">Quantity</th>
                    <th class="border p-2">Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($donations as $donation): ?>
                    <tr>
                        <td class="border p-2"><?php echo $donation['item_name']; ?></td>
                        <td class="border p-2"><?php echo $donation['quantity']; ?></td>
                        <td class="border p-2"><?php echo $donation['created_at']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Requests -->
    <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-xl font-bold mb-4">My Requests</h3>
        <table class="w-full border-collapse text-left">
            <thead>
                <tr>
                    <th class="border p-2">Medicine</th>
                    <th class="border p-2">Quantity</th>
                    <th class="border p-2">Status</th>
                    <th class="border p-2">Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($requests as $request): ?>
                    <tr>
                        <td class="border p-2"><?php echo $request['medicine_name']; ?></td>
                        <td class="border p-2"><?php echo $request['quantity']; ?></td>
                        <td class="border p-2"><?php echo $request['status']; ?></td>
                        <td class="border p-2"><?php echo $request['created_at']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>

<?php include 'templates/footer.php'; ?>
</body>
</html>
