<?php
include('database.php');
session_start();

// --- 1. HANDLE ADDING TO CART ---
if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM items WHERE id = :id");
    $stmt->execute([':id' => $_GET['id']]);
    $item = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($item) {
        // Increment analytics
        $updateSelection = $pdo->prepare("UPDATE items SET selections = selections + 1 WHERE id = :id");
        $updateSelection->execute([':id' => $item['id']]);

        $session_array = array(
            'id' => $item['id'],
            'itemName' => $item['itemName'],
            'itemSize' => $item['itemSize'],
            'itemColor' => $item['itemColor'],
            'itemPrice' => $item['itemPrice'],
            'image' => $item['image']
        );

        // Add to Session (for display)
        $_SESSION['cart'][] = $session_array;

        // FIX: Insert into database using 'product_id' column
        $stmt = $pdo->prepare("INSERT INTO cart_item (product_id, itemName, itemSize, itemColor, itemPrice, image) VALUES (:id, :itemName, :itemSize, :itemColor, :itemPrice, :image)");
        $stmt->execute([
            ':id' => $item['id'],
            ':itemName' => $item['itemName'],
            ':itemSize' => $item['itemSize'],
            ':itemColor' => $item['itemColor'],
            ':itemPrice' => $item['itemPrice'],
            ':image' => $item['image']
        ]);
        
        header("Location: cart.php");
        exit();
    }
}

// --- 2. HANDLE DELETING FROM CART ---
if (isset($_POST['submit']) && $_POST['submit'] == 'Delete') {
    $id_to_remove = $_POST['id'];

    // Delete from Database
    $deleteStmt = $pdo->prepare("DELETE FROM cart_item WHERE product_id = :id");
    $deleteStmt->execute([':id' => $id_to_remove]);

    // Delete from Session
    if (!empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $key => $value) {
            if ($value['id'] == $id_to_remove) {
                unset($_SESSION['cart'][$key]);
                break; // Removes only one instance
            }
        }
        $_SESSION['cart'] = array_values($_SESSION['cart']); // Re-index array
    }
    header("Location: cart.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <title>My Cart | Trendify</title>
    <style>
        body { background-color: #f8f9fa; padding-top: 50px; }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, .05);
            transition: .3s;
            margin-bottom: 30px;
        }
        .card:hover { transform: translateY(-5px); }
        .fixed-size-img { object-fit: cover; border-radius: 15px 15px 0 0; }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="text-center mb-5 font-weight-bold">Shopping Cart</h2>
        <div class="row">
            <?php
            if (!empty($_SESSION['cart'])) {
                foreach ($_SESSION['cart'] as $post) {
            ?>
                <div class="col-md-3">
                    <div class="card">
                        <img src="<?= htmlspecialchars($post['image']) ?>" class="card-img-top fixed-size-img" style="height: 250px;">
                        <div class="card-body">
                            <h5 class="card-title font-weight-bold"><?= htmlspecialchars($post['itemName']) ?></h5>
                            <p class="text-muted small">Color: <?= htmlspecialchars($post['itemColor']) ?> | Size: <?= htmlspecialchars($post['itemSize']) ?></p>
                            <p class="text-primary font-weight-bold">₱<?= number_format($post['itemPrice'], 2) ?></p>
                            
                            <form action="cart.php" method="post">
                                <input type="hidden" name="id" value="<?= $post['id'] ?>">
                                <button type="submit" name="submit" value="Delete" class="btn btn-outline-danger btn-sm btn-block">Remove Item</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php
                }
            } else {
                echo "<div class='col-12 text-center'><p class='alert alert-light'>Your cart is empty.</p></div>";
            }
            ?>
        </div>
        <div class="text-center mt-4">
            <a href="homepage.php" class="btn btn-dark px-5">Continue Shopping</a>
        </div>
    </div>
</body>
</html>