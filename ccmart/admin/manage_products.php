<?php
session_start();

// Check if the user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

require_once '../templates/header.php';
?>

<div class="container">
    <h2>Product Inventory Management</h2>
    <p>This is where you will manage your product inventory.</p>
    <!-- Product management interface will be built here -->
</div>

<?php require_once '../templates/footer.php'; ?>