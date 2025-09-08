<?php
require_once __DIR__ . '/includes/header.php';

// Redirect to login if not logged in
if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}

// Get user-specific dashboard data
$totalCars = getCarCountByStatus('In Stock');
$totalSold = getCarCountByStatus('Sold');
$totalOnHold = getCarCountByStatus('On Hold');
$totalValue = getTotalInventoryValue();

// Get dashboard statistics - only for managers
if (isManager()) {
    $totalCustomers = $conn->query("SELECT COUNT(*) as count FROM customers")->fetch_assoc()['count'];
    $totalSales = $conn->query("SELECT COUNT(*) as count FROM sales")->fetch_assoc()['count'];

    // Get recent sales
    $recentSales = $conn->query("
        SELECT s.sale_id, s.sale_date, s.sale_price, c.make, c.model, c.year, cu.first_name, cu.last_name 
        FROM sales s 
        JOIN cars c ON s.car_id = c.car_id 
        JOIN customers cu ON s.customer_id = cu.customer_id 
        ORDER BY s.sale_date DESC 
        LIMIT 5
    ");
}

// Get recent inventory additions
$recentInventory = $conn->query("
    SELECT car_id, make, model, year, price, added_date, status
    FROM cars
    ORDER BY added_date DESC
    LIMIT 5
");
?>

<div class="dashboard">
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></h2>
    <p>Role: <?php echo ucfirst(htmlspecialchars($_SESSION['role'])); ?></p>
    
    <div class="dashboard-stats">
        <div class="stat-card">
            <h3>Cars In Stock</h3>
            <p><?php echo $totalCars; ?></p>
        </div>
        <div class="stat-card">
            <h3>Cars Sold</h3>
            <p><?php echo $totalSold; ?></p>
        </div>
        <div class="stat-card">
            <h3>Cars On Hold</h3>
            <p><?php echo $totalOnHold; ?></p>
        </div>
        <?php if (isManager()): ?>
        <div class="stat-card">
            <h3>Total Inventory Value</h3>
            <p><?php echo formatPrice($totalValue); ?></p>
        </div>
        <?php endif; ?>
    </div>
    
    <div class="quick-actions">
        <h3>Quick Actions</h3>
        <div class="action-buttons">
            <a href="cars.php" class="btn btn-primary">View Inventory</a>
            <?php if (isManager()): ?>
                <a href="add_car.php" class="btn btn-success">Add New Car</a>
                <a href="reports.php" class="btn btn-info">View Reports</a>
                <a href="customers.php" class="btn btn-primary">View Customers</a>
                <a href="sales.php" class="btn btn-primary">View Sales</a>
            <?php endif; ?>
        </div>
    </div>
    
    <?php if (isManager()): ?>
    <div class="row">
        <div class="card">
            <div class="card-header">
                <h2>Recent Sales</h2>
                <a href="sales.php" class="btn btn-sm">View All</a>
            </div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Car</th>
                            <th>Customer</th>
                            <th>Price</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($recentSales->num_rows > 0): ?>
                            <?php while ($sale = $recentSales->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo date('M d, Y', strtotime($sale['sale_date'])); ?></td>
                                    <td><?php echo $sale['year'] . ' ' . $sale['make'] . ' ' . $sale['model']; ?></td>
                                    <td><?php echo $sale['first_name'] . ' ' . $sale['last_name']; ?></td>
                                    <td><?php echo formatPrice($sale['sale_price']); ?></td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="view_sale.php?id=<?php echo $sale['sale_id']; ?>" class="btn btn-sm">View</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" style="text-align: center;">No recent sales</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>
    
    <div class="row">
        <div class="card">
            <div class="card-header">
                <h2>Recent Inventory</h2>
                <a href="cars.php" class="btn btn-sm">View All</a>
            </div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Car</th>
                            <th>Year</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($recentInventory->num_rows > 0): ?>
                            <?php while ($car = $recentInventory->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $car['make'] . ' ' . $car['model']; ?></td>
                                    <td><?php echo $car['year']; ?></td>
                                    <td><?php echo formatPrice($car['price']); ?></td>
                                    <td>
                                        <span class="status-badge <?php echo getStatusClass($car['status']); ?>">
                                            <?php echo $car['status']; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="view_car.php?id=<?php echo $car['car_id']; ?>" class="btn btn-sm">View</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" style="text-align: center;">No recent inventory</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>