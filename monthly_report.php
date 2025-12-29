<?php
include('database.php');

// 1. Get New Customers this month
$currentMonth = date('m');
$currentYear = date('Y');

$stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE MONTH(created_at) = :m AND YEAR(created_at) = :y");
$stmt->execute(['m' => $currentMonth, 'y' => $currentYear]);
$monthlyUsers = $stmt->fetchColumn();

// 2. Get Total Items added to cart this month
// FIX: Changed YEAR(created_at) to YEAR(added_at)
$stmt = $pdo->prepare("SELECT COUNT(*) FROM cart_item WHERE MONTH(added_at) = :m AND YEAR(added_at) = :y");
$stmt->execute(['m' => $currentMonth, 'y' => $currentYear]);
$monthlySales = $stmt->fetchColumn();

// 3. Get the list of people who joined recently
$stmt = $pdo->prepare("SELECT email, created_at FROM users WHERE MONTH(created_at) = :m ORDER BY created_at DESC LIMIT 5");
$stmt->execute(['m' => $currentMonth]);
$recentUsers = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: white; padding: 20px; }
        .month-stat { border-left: 5px solid #007bff; background: #f8f9fa; padding: 15px; border-radius: 5px; }
    </style>
</head>
<body>
    <h3 class="mb-4">Report for <?= date('F Y') ?></h3>

    <div class="row mb-4">
        <div class="col-md-6">
            <div class="month-stat">
                <h6>New Customers</h6>
                <h2><?= $monthlyUsers ?></h2>
                <small class="text-muted">Registered since the 1st of this month</small>
            </div>
        </div>
        <div class="col-md-6">
            <div class="month-stat" style="border-left-color: #28a745;">
                <h6>Items Selected</h6>
                <h2><?= $monthlySales ?></h2>
                <small class="text-muted">Total cart additions this month</small>
            </div>
        </div>
    </div>

    <h5>Recent Monthly Sign-ups</h5>
    <table class="table table-sm">
        <thead>
            <tr>
                <th>Email</th>
                <th>Join Date</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($recentUsers as $user): ?>
            <tr>
                <td><?= htmlspecialchars($user['email']) ?></td>
                <td><?= date('M d, Y', strtotime($user['created_at'])) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>