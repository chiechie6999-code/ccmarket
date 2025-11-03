<?php
session_start();

// Check if the user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    // Redirect to login page or a 'permission denied' page
    header('Location: login.php');
    exit();
}

require_once 'templates/header.php';
?>

<div class="container">
    <h2>Admin Dashboard</h2>
    <p>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>

    <div class="admin-menu">
        <div class="menu-item">
            <h3>User Management</h3>
            <p>View, add, edit, and remove user accounts.</p>
            <a href="admin/manage_users.php">Go to User Management</a>
        </div>
        <div class="menu-item">
            <h3>Product Inventory</h3>
            <p>Manage product categories, items, and stock levels.</p>
            <a href="admin/manage_products.php">Go to Product Inventory</a>
        </div>
        <div class="menu-item">
            <h3>Sales Reports</h3>
            <p>Generate and view sales analytics and reports.</p>
            <a href="admin/sales_reports.php">Go to Sales Reports</a>
        </div>
    </div>
</div>

<style>
.admin-menu {
    display: flex;
    justify-content: space-around;
    gap: 20px;
    margin-top: 30px;
}
.menu-item {
    background: #fff;
    padding: 20px;
    border-radius: 5px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    text-align: center;
    width: 30%;
}
.menu-item h3 {
    margin-top: 0;
}
.menu-item a {
    display: inline-block;
    margin-top: 15px;
    padding: 10px 15px;
    background: #333;
    color: #fff;
    text-decoration: none;
    border-radius: 5px;
}
.menu-item a:hover {
    background: #0779e4;
}
</style>

<?php require_once 'templates/footer.php'; ?>