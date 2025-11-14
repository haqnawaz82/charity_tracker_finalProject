<?php
session_start();
require_once 'db_connection.php';

// Redirect if not logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

// Fetch all beneficiaries safely
$beneficiaries = [];
if($result = $conn->query("SELECT * FROM beneficiaries ORDER BY id DESC")){
    while($row = $result->fetch_assoc()){
        $beneficiaries[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Beneficiaries - Charity Tracker</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<header class="bg-green-600 text-white p-4">
    <h1 class="text-xl font-bold">Charity Tracker</h1>
    <nav class="mt-2 space-x-4">
        <a href="index.php">Dashboard</a>
        <a href="donors.php">Donors</a>
        <a href="beneficiaries.php">Beneficiaries</a>
        <a href="donations.php">Donations</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<main class="p-4">
    <div class="flex justify-between mb-4">
        <h2 class="text-xl font-bold">Beneficiaries</h2>
        <a href="add_beneficiary.php" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Add Beneficiary</a>
    </div>

    <div class="bg-white p-4 rounded shadow">
        <table class="w-full table-auto border-collapse border border-gray-300">
            <thead>
                <tr class="bg-gray-200">
                    <th class="border p-2">ID</th>
                    <th class="border p-2">Name</th>
                    <th class="border p-2">Email</th>
                    <th class="border p-2">Phone</th>
                    <th class="border p-2">Address</th>
                    <th class="border p-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($beneficiaries)): ?>
                    <?php foreach($beneficiaries as $b): ?>
                        <tr>
                            <td class="border p-2"><?php echo htmlspecialchars($b['id']); ?></td>
                            <td class="border p-2"><?php echo htmlspecialchars($b['name']); ?></td>
                            <td class="border p-2"><?php echo htmlspecialchars($b['email']); ?></td>
                            <td class="border p-2"><?php echo htmlspecialchars($b['phone']); ?></td>
                            <td class="border p-2"><?php echo htmlspecialchars($b['address']); ?></td>
                            <td class="border p-2 space-x-2">
                                <a href="edit_beneficiary.php?id=<?php echo $b['id']; ?>" class="text-blue-600 hover:underline">Edit</a>
                                <a href="delete_beneficiary.php?id=<?php echo $b['id']; ?>" class="text-red-600 hover:underline"
                                   onclick="return confirm('Are you sure you want to delete this beneficiary?');">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="border p-2 text-center">No beneficiaries found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

</body>
</html>
