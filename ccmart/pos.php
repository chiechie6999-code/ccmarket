<?php
session_start();

// Check if the user is logged in and is a cashier
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'cashier') {
    // Redirect to login page or a 'permission denied' page
    header('Location: login.php');
    exit();
}

require_once 'templates/header.php';
?>

<div class="container">
    <h2>Point-of-Sale (POS)</h2>
    <p>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>
    <div class="pos-interface">
        <!-- The main POS interface for cashiers will be built here -->
        <p>POS system coming soon...</p>
    </div>
</div>

<style>
.pos-interface {
    background: #fff;
    padding: 20px;
    border-radius: 5px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    margin-top: 20px;
}
</style>

<?php require_once 'templates/footer.php'; ?>