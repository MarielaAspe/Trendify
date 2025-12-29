<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Trendify | Join the Movement</title>
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

  <style>
    /* Global Styles */
    html { scroll-behavior: smooth; }
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #ffffff;
        color: #212529;
    }

    /* Modern Navbar */
    .navbar {
        background-color: rgba(33, 37, 41, 0.95) !important;
        backdrop-filter: blur(10px);
        padding: 1rem 0;
    }
    .navbar-brand h2 {
        font-weight: 600;
        letter-spacing: 1px;
        color: white;
        margin: 0;
    }

    /* Hero Section */
    #shownow {
        padding: 100px 0;
        scroll-margin-top: 80px;
    }
    .hero-img {
        border-radius: 20px;
        transition: transform 0.5s ease;
        max-height: 550px;
        object-fit: cover;
    }

    /* Team Section Style */
    #team {
        background-color: #f9f9f9;
        padding: 100px 0;
        scroll-margin-top: 80px;
    }
    .team-wrapper { text-align: center; margin-bottom: 30px; }
    .team-img-container {
        width: 150px;
        height: 150px;
        margin: 0 auto 15px;
        border-radius: 50%;
        overflow: hidden;
        filter: grayscale(100%);
        transition: all 0.4s ease;
        border: 3px solid transparent;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    }
    .team-img-container img { width: 100%; height: 100%; object-fit: cover; }
    .team-wrapper:hover .team-img-container {
        filter: grayscale(0%);
        transform: translateY(-8px);
        border-color: #B8860B;
        box-shadow: 0 15px 30px rgba(0,0,0,0.15);
    }
    .team-name { font-weight: 600; color: #212529; }
    .team-role { font-size: 0.8rem; color: #B8860B; text-transform: uppercase; letter-spacing: 1px; }

    /* Modern Card for Register */
    #about {
        padding: 100px 0;
        scroll-margin-top: 80px;
    }
    .register-card {
        background: white;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.05);
        border: 1px solid #f0f0f0;
    }
    .form-control {
        border-radius: 10px;
        padding: 12px;
        background-color: #f8f9fa;
        border: 1px solid #eee;
    }
    .btn-gold {
        background-color: #212529;
        color: white;
        border: none;
        border-radius: 10px;
        padding: 12px;
        width: 100%;
        transition: 0.3s;
        font-weight: 600;
    }
    .btn-gold:hover {
        background-color: #B8860B;
        color: white;
        transform: scale(1.02);
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top navbar-dark">
  <div class="container">
    <a class="navbar-brand" href="#"><h2>TRENDIFY</h2></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="#shownow">About</a></li>
        <li class="nav-item"><a class="nav-link" href="#team">Team</a></li>
        <li class="nav-item"><a class="nav-link btn btn-outline-light ms-lg-3 px-4" href="#about">Register</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container" id="shownow">
  <div class="row align-items-center">
    <div class="col-lg-6 p-lg-5">
      <h1 class="display-4 fw-bold text-uppercase mb-4">Explore Our <br><span style="color: #B8860B;">Collection</span></h1>
      <p class="fs-5 text-muted mb-5">
        Discover our wide selection of jackets. From casual everyday wear to statement pieces, we specialize in high-quality jackets that blend style, comfort, and functionality.
      </p>
      <a href="#about" class="btn btn-dark btn-lg px-5">Join Now</a>
    </div>
    <div class="col-lg-6 text-center">
      <img src="image/img1.png" alt="Featured Jacket" class="img-fluid hero-img shadow-lg">
    </div>
  </div>
</div>

<div id="team">
  <div class="container">
    <div class="text-center mb-5">
        <h2 class="display-6 fw-bold text-uppercase">Our Team</h2>
        <div style="width: 60px; height: 4px; background: #B8860B; margin: 15px auto;"></div>
        <p class="text-muted w-50 mx-auto mt-3">Leveraging diverse skill sets to deliver a website that is functional, user-friendly, and visually engaging.</p>
    </div>

    <div class="row g-4 justify-content-center">
      <div class="col-6 col-md-4 col-lg-2 team-wrapper">
        <div class="team-img-container"><img src="image/aspe.jpg" alt="Aspe Mariela"></div>
        <div class="team-name">Aspe Mariela</div>
        <div class="team-role">Design/Developer</div>
      </div>
      <div class="col-6 col-md-4 col-lg-2 team-wrapper">
        <div class="team-img-container"><img src="image/hadji.jpg" alt="San Hadji"></div>
        <div class="team-name">San Hadji</div>
        <div class="team-role">Member</div>
      </div>
      <div class="col-6 col-md-4 col-lg-2 team-wrapper">
        <div class="team-img-container"><img src="image/denzell.jpg" alt="Denzell Alvarez"></div>
        <div class="team-name">Denzell Alvarez</div>
        <div class="team-role">Member</div>
      </div>
      <div class="col-6 col-md-4 col-lg-2 team-wrapper">
        <div class="team-img-container"><img src="image/alwin.jpg" alt="Alwin Loterte"></div>
        <div class="team-name">Alwin Loterte</div>
        <div class="team-role">Member</div>
      </div>
      <div class="col-6 col-md-4 col-lg-2 team-wrapper">
        <div class="team-img-container"><img src="image/hanna.jpg" alt="Hanna Somblingo"></div>
        <div class="team-name">Hanna Somblingo</div>
        <div class="team-role">Member</div>
      </div>
    </div>
  </div>
</div>

<div id="about" class="container">
  <div class="row align-items-center">
    <div class="col-lg-6 mb-5 mb-lg-0">
      <div class="register-card">
        <h2 class="fw-bold mb-4 text-center">Create Account</h2>
        <form method="POST" action="user_register.php">
          <div class="mb-3">
            <label class="form-label small fw-bold">Email Address</label>
            <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
          </div>
          <div class="mb-4">
            <label class="form-label small fw-bold">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Create a password" required>
          </div>
          <button type="submit" name="register" class="btn btn-gold">Register</button>
        </form>
        <div class="mt-4 text-center">
            <p class="small text-muted mb-0">Already have an account?</p>
            <a href="index.php" class="text-decoration-none fw-bold text-primary">Sign In Here</a>
        </div>
      </div>
    </div>
    <div class="col-lg-5 offset-lg-1">
      <h2 class="display-6 fw-bold mb-4">Start Shopping for Your Favorite Jackets!</h2>
      <p class="fs-5 text-muted">
        Join Trendify today. Log in to access exclusive collections, special offers, and a seamless shopping experience. Don't miss out on the latest must-have trends!
      </p>
      <div class="mt-4">
          <p class="mb-2">Exclusive Collections</p>
          <p class="mb-2">Shopping Experience</p>
          <p class="mb-2">Special Offers for Members</p>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>