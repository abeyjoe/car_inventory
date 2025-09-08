<?php
require_once 'includes/header.php';

// Redirect to login if not logged in
if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = clean($_POST['first_name']);
    $last_name = clean($_POST['last_name']);
    $email = clean($_POST['email']);
    $phone = clean($_POST['phone']);
    $address = clean($_POST['address']);
    
    // Validate inputs
    if (empty($first_name)) {
        $error = "First name is required";
    } elseif (empty($last_name)) {
        $error = "Last name is required";
    } elseif (empty($email)) {
        $error = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format";
    } elseif (empty($phone)) {
        $error = "Phone number is required";
    } else {
        // Check if email already exists
        $stmt = $conn->prepare("SELECT customer_id FROM customers WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $error = "Email already exists";
        } else {
            // Insert new customer
            $stmt = $conn->prepare("INSERT INTO customers (first_name, last_name, email, phone, address) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $first_name, $last_name, $email, $phone, $address);
            
            if ($stmt->execute()) {
                $success = "Customer added successfully!";
                
                // Redirect to customers page after 2 seconds
                header("refresh:2;url=customers.php");
            } else {
                $error = "Error adding customer: " . $conn->error;
            }
        }
    }
}
?>

<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-user-plus"></i> Add New Customer</h2>
    </div>
    
    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    
    <form action="" method="post" class="form">
        <div class="form-group">
            <label for="first_name">First Name</label>
            <input type="text" name="first_name" id="first_name" class="form-control" required>
        </div>
        
        <div class="form-group">
            <label for="last_name">Last Name</label>
            <input type="text" name="last_name" id="last_name" class="form-control" required>
        </div>
        
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" class="form-control" required>
        </div>
        
        <div class="form-group">
            <label for="phone">Phone</label>
            <input type="tel" name="phone" id="phone" class="form-control" required>
        </div>
        
        <div class="form-group">
            <label for="address">Address</label>
            <textarea name="address" id="address" class="form-control" rows="3"></textarea>
        </div>
        
        <div class="form-group">
            <button type="submit" class="btn btn-success">Add Customer</button>
            <a href="customers.php" class="btn">Cancel</a>
        </div>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?> 