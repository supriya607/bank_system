<?php
session_start();
include 'db.php';

// 1. SECURITY: Only allow Staff to view this page
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'staff') {
    header("Location: login.php");
    exit();
}

// 2. FETCH STATISTICS
// Count Customers
$user_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM users");
$cust_count = mysqli_fetch_assoc($user_query)['total'] ?? 0;

// Count Pending Loans
$loan_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM loans WHERE status = 'Pending'");
$loan_pending = mysqli_fetch_assoc($loan_query)['total'] ?? 0;

// Count Pending FD/RD/ATM Requests
$req_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM requests WHERE status = 'Pending'");
$investment_pending = mysqli_fetch_assoc($req_query)['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Staff Dashboard | Bank of Kalyani</title>
    <link rel="stylesheet" href="style.css">
    <style>
        :root { --primary: #002147; --accent: #D4AF37; --bg: #f4f7f6; }
        body { font-family: 'Segoe UI', sans-serif; margin: 0; background: var(--bg); }
        header { background: var(--primary); color: white; padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; }
        .container { max-width: 1200px; margin: 30px auto; padding: 0 20px; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; }
        .stat-card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); border-top: 5px solid var(--accent); }
        .stat-card h4 { margin: 0; color: #666; font-size: 0.9rem; text-transform: uppercase; }
        .stat-card .amount { font-size: 2.2rem; font-weight: bold; margin: 15px 0; color: var(--primary); }
        .btn { background: var(--primary); color: white; padding: 10px 18px; text-decoration: none; border-radius: 6px; font-size: 0.85rem; display: inline-block; transition: 0.3s; }
        .btn:hover { background: var(--accent); color: var(--primary); }
        .status-badge { padding: 4px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: bold; background: #fff3cd; color: #856404; }
    </style>
</head>
<body>

<header>
    <div style="font-size: 1.4rem; font-weight: bold;">🏛️ BANK OF KALYANI <span style="font-weight: normal; font-size: 0.9rem; margin-left: 10px;">| STAFF PORTAL</span></div>
    <div>Welcome, <strong><?php echo $_SESSION['name']; ?></strong> | <a href="logout.php" style="color: var(--accent); text-decoration: none;">Logout</a></div>
</header>

<div class="container">
    <h2 style="color: var(--primary); margin-bottom: 30px;">Administrative Overview</h2>
    
    <div class="stats-grid">
        <div class="stat-card">
            <h4>Total Customers</h4>
            <div class="amount"><?php echo $cust_count; ?></div>
            <a href="view_customers.php" class="btn">Manage Users</a>
        </div>

        <div class="stat-card" style="border-top-color: #27ae60;">
            <h4>Investment Requests <span class="status-badge">Action Required</span></h4>
            <div class="amount" style="color: #27ae60;"><?php echo $investment_pending; ?> <span style="font-size: 1rem;">Pending</span></div>
            <a href="process_requests.php" class="btn" style="background: #27ae60;">Review FD/RD</a>
        </div>

        <div class="stat-card" style="border-top-color: #e67e22;">
            <h4>Loan Applications <span class="status-badge">Action Required</span></h4>
            <div class="amount" style="color: #e67e22;"><?php echo $loan_pending; ?> <span style="font-size: 1rem;">Pending</span></div>
            <a href="staff_loans.php" class="btn" style="background: #e67e22;">Verify Loans</a>
        </div>
    </div>

    <div style="margin-top: 40px; background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.08);">
        <h3 style="margin-top: 0; color: var(--primary);">System Quick Actions</h3>
        <hr style="border: 0; border-top: 1px solid #eee;">
        <p style="color: #777;">Select a module from the cards above to begin processing customer requests.</p>
    </div>
</div>

</body>
</html>