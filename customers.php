<?php
include('database.php');

// Fetch all users except the admin
$stmt = $pdo->prepare("SELECT id, email FROM users WHERE email != 'admin@gmail.com'");
$stmt->execute();
$users = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: white; padding: 20px; }
        .table { border-radius: 8px; overflow: hidden; }
    </style>
</head>
<body>
    <h3>Manage Customers</h3>
    <table class="table table-hover border">
        <thead class="thead-dark">
            <tr>
                <th>ID</th>
                <th>Email Address</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($users as $user): ?>
            <tr>
                <td><?= $user['id'] ?></td>
                <td><?= htmlspecialchars($user['email']) ?></td>
                <td>
                    <a href="delete_user.php?id=<?= $user['id'] ?>" 
                       class="btn btn-danger btn-sm" 
                       onclick="return confirm('Are you sure you want to delete this user?')">
                       Remove
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>