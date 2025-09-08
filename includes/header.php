<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Inventory Management System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <div class="logo">
            <h1>Car Inventory</h1>
        </div>
        <?php if (isLoggedIn()): ?>
            <nav>
                <ul>
                    <li><a href="index.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li><a href="cars.php"><i class="fas fa-car"></i> Cars</a></li>
                    <?php if (isManager()): ?>
                        <li><a href="inventory.php"><i class="fas fa-warehouse"></i> Inventory</a></li>
                        <li><a href="sales.php"><i class="fas fa-dollar-sign"></i> Sales</a></li>
                        <li><a href="customers.php"><i class="fas fa-users"></i> Customers</a></li>
                        <li><a href="reports.php"><i class="fas fa-chart-bar"></i> Reports</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
            <div class="user-menu">
                <span><?php echo $_SESSION['username']; ?> (<?php echo ucfirst($_SESSION['role']); ?>)</span>
                <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        <?php endif; ?>
    </header>
    <div class="container"></div>