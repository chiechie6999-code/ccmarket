<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CCmarket</title>
    <link rel="stylesheet" href="/ccmart/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer"/>
</head>
<body>

    <header>
        <nav>
            <ul>
                <li><a href="/ccmart/index.php">Home</a></li>
                <?php
                $current_page = basename($_SERVER['PHP_SELF']);
                $logged_in = isset($_SESSION) && isset($_SESSION['user_id']);
                if ($logged_in) {
                    echo '<li><a href="/ccmart/logout.php">Log-out</a></li>';
                } else {
                    if ($current_page === 'login.php') {
                        // On login page: Home and Register
                        echo '<li><a href="/ccmart/register.php">Register</a></li>';
                    } elseif ($current_page === 'register.php') {
                        // On register page: Home and Log-in
                        echo '<li><a href="/ccmart/login.php">Log-in</a></li>';
                    } else {
                        // Default for other auth pages
                        echo '<li><a href="/ccmart/login.php">Log-in</a></li>';
                        echo '<li><a href="/ccmart/register.php">Register</a></li>';
                    }
                }
                ?>
            </ul>
        </nav>
    </header>
    <main>
        <div class="container">