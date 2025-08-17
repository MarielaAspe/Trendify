<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
</head>
<body>



<div class="bg-light py-5" >
  <div class="container" id="about">
    <div class="row m-0">
      <div class="col-lg-6 col-md-6">
        <div class="cd">
          <h1 class="form-title text-center">Admin Sign-in</h1>
<form method="POST" action="cred.php" class="form-area">
  <div class="mb-3">
    <label for="signInEmail" class="form-label">Email</label>
    <input type="email" name="email" id="signInEmail" class="form-control" placeholder="Email" required>
  </div>
  <div class="mb-3">
    <label for="signInPassword" class="form-label">Password</label>
    <input type="password" name="password" id="signInPassword" class="form-control" placeholder="Password" required>
  </div>
  
    <input type="submit" class="btn btn-info" value="Sign In" name="signIn" style="width: 200px; margin-top: 10px;">
</form>

        </div>
      </div>


</body>
</html>