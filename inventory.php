<?php
require_once 'includes/header.php';

// Redirect to login if not logged in
if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}

// Get inventory statistics
$stats = [
    'total' => $conn->query("SELECT COUNT(*) as count FROM cars")->fetch_assoc()['count'],
    'in_stock' => $conn->query("SELECT COUNT(*) as count FROM cars WHERE status = 'In Stock'")->fetch_assoc()['count'],
    'sold' => $conn->query("SELECT COUNT(*) as count FROM cars WHERE status = 'Sold'")->fetch_assoc()['count'],
    'on_hold' => $conn->query("SELECT COUNT(*) as count FROM cars WHERE status = 'On Hold'")->fetch_assoc()['count'],
    'in_transit' => $conn->query("SELECT COUNT(*) as count FROM cars WHERE status = 'In Transit'")->fetch_assoc()['count']
];

// Get recent inventory changes
$recent_changes = $conn->query("
    SELECT c.*, s.sale_date, s.sale_price, cu.first_name, cu.last_name 
    FROM cars c 
    LEFT JOIN sales s ON c.car_id = s.car_id 
    LEFT JOIN customers cu ON s.customer_id = cu.customer_id 
    ORDER BY c.added_date DESC 
    LIMIT 10
");
?>

<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-boxes"></i> Inventory Overview</h2>
    </div>
    
    <div class="stats-container">
        <div class="stat-card">
            <i class="fas fa-car"></i>
            <h3>Total Vehicles</h3>
            <p><?php echo $stats['total']; ?></p>
        </div>
        <div class="stat-card">
            <i class="fas fa-check-circle"></i>
            <h3>In Stock</h3>
            <p><?php echo $stats['in_stock']; ?></p>
        </div>
        <div class="stat-card">
            <i class="fas fa-shopping-cart"></i>
            <h3>Sold</h3>
            <p><?php echo $stats['sold']; ?></p>
        </div>
        <div class="stat-card">
            <i class="fas fa-clock"></i>
            <h3>On Hold</h3>
            <p><?php echo $stats['on_hold']; ?></p>
        </div>
        <div class="stat-card">
            <i class="fas fa-truck"></i>
            <h3>In Transit</h3>
            <p><?php echo $stats['in_transit']; ?></p>
        </div>
    </div>
    
    <div class="recent-changes">
        <h3>Recent Inventory Changes</h3>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Vehicle</th>
                    <th>Status</th>
                    <th>Details</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($change = $recent_changes->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo date('M d, Y', strtotime($change['added_date'])); ?></td>
                        <td><?php echo $change['make'] . ' ' . $change['model']; ?></td>
                        <td>
                            <span class="status-badge <?php echo getStatusClass($change['status']); ?>">
                                <?php echo $change['status']; ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($change['status'] === 'Sold'): ?>
                                Sold to: <?php echo $change['first_name'] . ' ' . $change['last_name']; ?><br>
                                Price: <?php echo formatPrice($change['sale_price']); ?>
                            <?php else: ?>
                                Added to inventory
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?> 