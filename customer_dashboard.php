<?php
session_start();
include 'db.php'; // Ensure db.php contains your mysqli connection logic

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch Account Details
$acc_query = mysqli_query($conn, "SELECT * FROM accounts WHERE user_id = '$user_id'");
$acc = mysqli_fetch_assoc($acc_query);
$account_id = $acc['id'];

// Fetch Recent Transactions
$trans_query = mysqli_query($conn, "SELECT * FROM transactions WHERE account_id = '$account_id' ORDER BY created_at DESC LIMIT 5");

// NEW: Fetch Pending/Recent Investment Requests (FD/RD/Loan)
$req_query = mysqli_query($conn, "SELECT * FROM requests WHERE user_id = '$user_id' ORDER BY requested_date DESC LIMIT 3");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard | Bank of Kalyani</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Supplementary styles for the new features */
        .investment-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-top: 20px; }
        .invest-card { background: #fff; padding: 15px; border-radius: 8px; border-left: 5px solid var(--primary); box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .status-pending { background: #fff3cd; color: #856404; padding: 2px 8px; border-radius: 4px; font-size: 0.8em; }
        .status-approved { background: #d4edda; color: #155724; padding: 2px 8px; border-radius: 4px; font-size: 0.8em; }
    </style>
</head>
<body>
    <header>
        <div class="brand">🏛️ BANK OF KALYANI</div>
        <div>Welcome, <?php echo $_SESSION['name']; ?> | <a href="logout.php" style="color:white; text-decoration:none;">Logout</a></div>
    </header>

    <div class="app-container">
        <nav class="sidebar">
            <a href="customer_dashboard.php" class="active">🏠 Overview</a>
            <a href="deposit.php">💰 Deposit</a>
            <a href="withdraw.php">💸 Withdraw</a>
            <hr style="border: 0.5px solid #444; margin: 10px 0;">
            <a href="apply_investment.php?type=FD">📈 Open Fixed Deposit</a>
            <a href="apply_investment.php?type=RD">🗓️ Start Recurring Deposit</a>
            <a href="apply_loan.php">📜 Apply for Loan</a>
            <a href="view_loan.php">🔍 My Loans</a>
            <a href="atm_card.php">💳 ATM Card</a>
        </nav>

        <main>
            <div style="margin-bottom: 20px;">
                <h2 style="color: var(--secondary);">Account Dashboard</h2>
                <p style="color: var(--text-light);">Account Number: <strong><?php echo $acc['account_number']; ?></strong></p>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <h4>Current Balance</h4>
                    <div class="amount">₹ <?php echo number_format($acc['balance'], 2); ?></div>
                </div>
                <div class="stat-card">
                    <h4>Account Status</h4>
                    <div style="margin-top:10px;">
                        <span class="status-badge <?php echo ($acc['status'] == 'Active') ? 'status-active' : 'status-frozen'; ?>">
                            <?php echo $acc['status']; ?>
                        </span>
                    </div>
                </div>
            </div>

            <h3 style="margin-top: 30px; color: var(--secondary);">Investment Opportunities</h3>
            <div class="investment-grid">
                <div class="invest-card">
                    <h5>Fixed Deposit</h5>
                    <p style="font-size: 0.9em; color: #666;">Secure your future with high returns.</p>
                    <a href="apply_investment.php?type=FD" class="btn-small">Apply Now →</a>
                </div>
                <div class="invest-card">
                    <h5>Recurring Deposit</h5>
                    <p style="font-size: 0.9em; color: #666;">Save small amounts monthly.</p>
                    <a href="apply_investment.php?type=RD" class="btn-small">Apply Now →</a>
                </div>
            </div>

            <h3 style="margin-top: 30px; margin-bottom: 15px; color: var(--secondary);">Recent Transactions</h3>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Type</th>
                            <th>Description</th>
                            <th>Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($trans_query) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($trans_query)): ?>
                            <tr>
                                <td><?php echo date('d M Y, h:i A', strtotime($row['created_at'])); ?></td>
                                <td><span class="status-badge status-active"><?php echo $row['type']; ?></span></td>
                                <td><?php echo $row['description']; ?></td>
                                <td style="font-weight:bold; color: <?php echo ($row['type'] == 'Withdrawal') ? 'var(--danger)' : 'var(--success)'; ?>">
                                    <?php echo ($row['type'] == 'Withdrawal') ? '-' : '+'; ?> ₹ <?php echo number_format($row['amount'], 2); ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="4" style="text-align:center; color:var(--text-light);">No recent transactions found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <h3 style="margin-top: 30px; margin-bottom: 15px; color: var(--secondary);">Request Status (FD/RD/Loans)</h3>
            <div class="table-wrapper">
                <table style="background: #fdfdfd;">
                    <thead>
                        <tr>
                            <th>Request Date</th>
                            <th>Product</th>
                            <th>Details</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($req_query) > 0): ?>
                            <?php while($req = mysqli_fetch_assoc($req_query)): ?>
                            <tr>
                                <td><?php echo date('d M Y', strtotime($req['requested_date'])); ?></td>
                                <td><strong><?php echo $req['request_type']; ?></strong></td>
                                <td style="font-size: 0.85em;"><?php echo $req['details']; ?></td>
                                <td>
                                    <span class="<?php echo ($req['status'] == 'Approved') ? 'status-approved' : 'status-pending'; ?>">
                                        <?php echo $req['status']; ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="4" style="text-align:center;">No active requests.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </main>
    </div>
</body>
</html>