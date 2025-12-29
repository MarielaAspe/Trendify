<?php
include('database.php');

// 1. Get Top Selected Items (Most added to cart)
$stmt = $pdo->query("SELECT itemName, selections FROM items ORDER BY selections DESC LIMIT 5");
$topSelected = $stmt->fetchAll();

// 2. Get Most Viewed Products
$stmt = $pdo->query("SELECT itemName, views FROM items ORDER BY views DESC LIMIT 5");
$mostViewed = $stmt->fetchAll();

// 3. Simple Stats
$totalUsers = $pdo->query("SELECT count(*) FROM users")->fetchColumn();
$totalItems = $pdo->query("SELECT count(*) FROM items")->fetchColumn();
?>
<!DOCTYPE html>
<html>
<head>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; padding: 20px; font-family: sans-serif; }
        .stat-card { border: none; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .progress { height: 10px; border-radius: 5px; }
    </style>
</head>
<body>
    <h3 class="mb-4">Analytics Overview</h3>

    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card stat-card bg-primary text-white p-3">
                <h5>Total Customers</h5>
                <h2><?= $totalUsers ?></h2>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card stat-card bg-success text-white p-3">
                <h5>Active Products</h5>
                <h2><?= $totalItems ?></h2>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card stat-card p-4">
                <h5 class="mb-3">Most Viewed Products</h5>
                <?php foreach($mostViewed as $product): ?>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <span><?= htmlspecialchars($product['itemName']) ?></span>
                            <span class="text-muted"><?= $product['views'] ?> views</span>
                        </div>
                        <div class="progress mt-1">
                            <div class="progress-bar bg-info" style="width: <?= min($product['views'], 100) ?>%"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card stat-card p-4">
                <h5 class="mb-3">Top Selected Items (Cart Adds)</h5>
                <?php foreach($topSelected as $product): ?>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <span><?= htmlspecialchars($product['itemName']) ?></span>
                            <span class="text-muted"><?= $product['selections'] ?> selections</span>
                        </div>
                        <div class="progress mt-1">
                            <div class="progress-bar bg-warning" style="width: <?= min($product['selections'], 100) ?>%"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</body>
</html>