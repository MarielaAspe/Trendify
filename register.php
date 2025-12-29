<?php
include('database.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['signIn'])) {
    $email = htmlspecialchars($_POST['email']);
    $password = $_POST['password'];

    // 1. Admin Bypass
    if ($email === 'admin@gmail.com' && $password === '123admin') {
        header('Location: admin.php');
        exit();
    }

    // 2. Check if user exists
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = :email');
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch();

    if ($user) {
        // LOGIN: Verify password
        if (password_verify($password, $user['password'])) {
            header('Location: homepage.php#product'); // Success!
            exit();
        } else {
            header('Location: index.php?error=Invalid Password');
            exit();
        }
    } else {
        // SIGNUP: Create new user
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $pdo->prepare('INSERT INTO users (email, password) VALUES (:email, :password)');
        $stmt->execute(['email' => $email, 'password' => $hashedPassword]);

        // After signup, send them straight to the homepage
        header('Location: homepage.php#product'); 
        exit();
    }
}
?>