<?php
include('database.php');
session_start();

// Fetch all items
$stmt = $pdo->prepare('SELECT * FROM items');
$stmt->execute();
$items = $stmt->fetchAll();

// Prepare the view update statement once (Optimization)
$updateStmt = $pdo->prepare("UPDATE items SET views = views + 1 WHERE id = ?");

// Calculate cart count for the badge
$cartCount = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trendify | Streetwear & Trends</title>
    
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
 <style>
    /* Smooth Scrolling */
    html {
        scroll-behavior: smooth;
    }

    body {
        font-family: 'Poppins', sans-serif;
        padding-top: 80px; 
        background-color: #fdfdfd;
    }

    /* Navbar styling */
    .navbar {
        background-color: rgba(33, 37, 41, 0.95) !important;
        backdrop-filter: blur(10px); /* Modern blur effect */
        transition: all 0.3s ease;
    }

    /* Fix for scroll positioning */
    #product {
        scroll-margin-top: 100px;
    }

    /* --- THE PRODUCT CARD ANIMATION --- */
    .product-card {
        border: none;
        border-radius: 20px;
        background: #ffffff;
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1); /* Professional easing */
        position: relative;
    }

    /* Hover State: Lift + Glow */
    .product-card:hover {
        transform: translateY(-12px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
    }

    /* Image Zoom on Hover */
    .img-container {
        border-radius: 20px 20px 0 0;
        overflow: hidden;
    }

    .img-container img {
        transition: transform 0.6s ease;
    }

    .product-card:hover .img-container img {
        transform: scale(1.1);
    }

    /* Palette: Golden-Amber Price */
    .price-tag {
        font-size: 1.3rem;
        font-weight: 600;
        color: #B8860B; /* Dark Golden Rod */
        letter-spacing: 0.5px;
    }

    /* Add to Cart Button Animation */
    .btn-dark {
        background-color: #212529;
        border: none;
        border-radius: 12px;
        padding: 12px;
        transition: all 0.3s ease;
    }

    .btn-dark:hover {
        background-color: #B8860B; /* Matches Price color on hover */
        transform: scale(1.02);
        box-shadow: 0 5px 15px rgba(184, 134, 11, 0.3);
    }
</style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#"><h1>Trendify</h1></a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#product">Products</a></li>
                    <li class="nav-item">
                        <a class="nav-link" href="cart.php">
                            Cart 
                            <span class="btn btn-sm btn-primary position-relative">
                                🛒 <span class="badge badge-danger badge-pill badge-cart"><?= $cartCount ?></span>
                            </span>
                        </a>
                    </li>
                    <li class="nav-item"><a class="nav-link text-warning" href="index.php">Sign out</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <header id="home">
        <div id="slider" class="carousel slide" data-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="image/Home.png" class="d-block w-100" alt="New Arrival">
                    <div class="carousel-caption d-none d-md-block">
                        <h2 class="display-4">New Arrivals</h2>
                        <p>Discover the latest trends in streetwear.</p>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="image/About.png" class="d-block w-100" alt="Sales">
                </div>
            </div>
            <a class="carousel-control-prev" href="#slider" data-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </a>
            <a class="carousel-control-next" href="#slider" data-slide="next">
                <span class="carousel-control-next-icon"></span>
            </a>
        </div>
    </header>

    <section id="product" class="container my-5">
        <div class="text-center mb-5">
            <h2 class="font-weight-bold">Our Collection</h2>
            <p class="text-muted">Handpicked styles just for you</p>
        </div>

        <div class="row">
    <?php foreach($items as $item): 
        $updateStmt->execute([$item['id']]); 
    ?>
    <div class="col-lg-3 col-md-4 col-sm-6 mb-5">
        <div class="card product-card h-100">
            <div class="img-container">
                <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['itemName']) ?>" class="w-100">
            </div>
            
            <div class="card-body d-flex flex-column text-center">
                <h5 class="font-weight-bold mb-1"><?= htmlspecialchars($item['itemName']) ?></h5>
                <p class="small text-muted mb-3">
                    <span class="badge badge-light">Size: <?= htmlspecialchars($item['itemSize']) ?></span>
                    <span class="mx-1">•</span> <span class="badge badge-light">Color: <?= htmlspecialchars($item['itemColor']) ?></span>
                </p>
                
                <div class="mt-auto">
                    <p class="price-tag mb-3">₱<?= number_format($item['itemPrice'], 2) ?></p>
                    <a href="cart.php?id=<?= $item['id'] ?>" class="btn btn-dark btn-block">
                        Add to Cart
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
    </section>

    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h4 class="font-weight-bold">Trendify</h4>
                    <p class="text-muted">Your number one source for the latest streetwear trends. Quality and style, delivered.</p>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Terms & Conditions</a></li>
                        <li><a href="#">Contact Us</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5>Follow Us</h5>
                    <p class="text-muted">Stay updated with our latest drops.</p>
                    </div>
            </div>
            <hr class="bg-secondary">
            <p class="text-center small mb-0">© 2025 Trendify Shop. All Rights Reserved.</p>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>