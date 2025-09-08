<?php
require_once 'includes/header.php';

// Redirect to login if not logged in
if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}

// Get date range
$start_date = isset($_GET['start_date']) ? clean($_GET['start_date']) : date('Y-m-01');
$end_date = isset($_GET['end_date']) ? clean($_GET['end_date']) : date('Y-m-d');

// Get sales by make
$sales_by_make = $conn->query("
    SELECT c.make, COUNT(*) as total_sales, SUM(s.sale_price) as total_revenue
    FROM sales s
    JOIN cars c ON s.car_id = c.car_id
    WHERE s.sale_date BETWEEN '$start_date' AND '$end_date'
    GROUP BY c.make
    ORDER BY total_revenue DESC
");

// Get sales by payment method
$sales_by_payment = $conn->query("
    SELECT payment_method, COUNT(*) as count, SUM(sale_price) as total
    FROM sales
    WHERE sale_date BETWEEN '$start_date' AND '$end_date'
    GROUP BY payment_method
");

// Get top selling models
$top_models = $conn->query("
    SELECT c.make, c.model, COUNT(*) as sales_count, AVG(s.sale_price) as avg_price
    FROM sales s
    JOIN cars c ON s.car_id = c.car_id
    WHERE s.sale_date BETWEEN '$start_date' AND '$end_date'
    GROUP BY c.make, c.model
    ORDER BY sales_count DESC
    LIMIT 5
");

// Get monthly sales trend
$monthly_trend = $conn->query("
    SELECT DATE_FORMAT(sale_date, '%Y-%m') as month,
           COUNT(*) as sales_count,
           SUM(sale_price) as total_revenue
    FROM sales
    WHERE sale_date BETWEEN '$start_date' AND '$end_date'
    GROUP BY month
    ORDER BY month
");

// Calculate total revenue and sales count
$total_revenue = 0;
$total_sales = 0;
while ($row = $monthly_trend->fetch_assoc()) {
    $total_revenue += $row['total_revenue'];
    $total_sales += $row['sales_count'];
}
$monthly_trend->data_seek(0);
?>

<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-chart-bar"></i> Sales Reports</h2>
    </div>
    
    <div class="filters">
        <form action="" method="get" class="form-row">
            <div class="form-group">
                <label for="start_date">Start Date</label>
                <input type="date" name="start_date" id="start_date" class="form-control" 
                       value="<?php echo $start_date; ?>">
            </div>
            
            <div class="form-group">
                <label for="end_date">End Date</label>
                <input type="date" name="end_date" id="end_date" class="form-control" 
                       value="<?php echo $end_date; ?>">
            </div>
            
            <div class="form-group" style="align-self: flex-end;">
                <button type="submit" class="btn">Generate Report</button>
                <a href="reports.php" class="btn btn-warning">Reset</a>
            </div>
        </form>
    </div>
    
    <div class="report-summary">
        <div class="summary-card">
            <h3>Total Revenue</h3>
            <p><?php echo formatPrice($total_revenue); ?></p>
        </div>
        <div class="summary-card">
            <h3>Total Sales</h3>
            <p><?php echo $total_sales; ?></p>
        </div>
        <div class="summary-card">
            <h3>Average Sale Price</h3>
            <p><?php echo $total_sales > 0 ? formatPrice($total_revenue / $total_sales) : formatPrice(0); ?></p>
        </div>
    </div>
    
    <div class="report-grid">
        <div class="report-card">
            <h3>Sales by Make</h3>
            <table>
                <thead>
                    <tr>
                        <th>Make</th>
                        <th>Sales</th>
                        <th>Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $sales_by_make->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['make']; ?></td>
                            <td><?php echo $row['total_sales']; ?></td>
                            <td><?php echo formatPrice($row['total_revenue']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        
        <div class="report-card">
            <h3>Sales by Payment Method</h3>
            <table>
                <thead>
                    <tr>
                        <th>Method</th>
                        <th>Count</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $sales_by_payment->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['payment_method']; ?></td>
                            <td><?php echo $row['count']; ?></td>
                            <td><?php echo formatPrice($row['total']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        
        <div class="report-card">
            <h3>Top Selling Models</h3>
            <table>
                <thead>
                    <tr>
                        <th>Model</th>
                        <th>Sales</th>
                        <th>Avg Price</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $top_models->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['make'] . ' ' . $row['model']; ?></td>
                            <td><?php echo $row['sales_count']; ?></td>
                            <td><?php echo formatPrice($row['avg_price']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        
        <div class="report-card">
            <h3>Monthly Sales Trend</h3>
            <table>
                <thead>
                    <tr>
                        <th>Month</th>
                        <th>Sales</th>
                        <th>Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $monthly_trend->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo date('M Y', strtotime($row['month'] . '-01')); ?></td>
                            <td><?php echo $row['sales_count']; ?></td>
                            <td><?php echo formatPrice($row['total_revenue']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?> 