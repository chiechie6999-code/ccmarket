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
    <h2>User Management</h2>
    <p>This is where you will manage user accounts.</p>
    <!-- User management interface will be built here -->
</div>

<?php require_once '../templates/footer.php'; ?>