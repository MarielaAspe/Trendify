<?php
include('database.php');

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Prepare the delete statement
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = :id");
    
    if ($stmt->execute(['id' => $id])) {
        // Redirect back to the customers list after deleting
        header("Location: customers.php");
        exit();
    } else {
        echo "Error deleting user.";
    }
}
?>