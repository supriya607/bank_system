<?php
session_start();
include 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$user_id = $_SESSION['user_id'];
$loan_query = mysqli_query($conn, "SELECT * FROM loans WHERE user_id = '$user_id' ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Loans | Bank of Kalyani</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header><div class="brand">🏛️ BANK OF KALYANI</div></header>
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2 style="color: var(--secondary);">My Loan Applications</h2>
            <a href="apply_loan.php" class="btn" style="width: auto;">Apply New Loan</a>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Amount</th>
                        <th>Tenure</th>
                        <th>Purpose</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($loan_query) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($loan_query)): ?>
                        <tr>
                            <td><?php echo date('d M Y', strtotime($row['created_at'])); ?></td>
                            <td style="font-weight: bold;">₹ <?php echo number_format($row['amount'], 2); ?></td>
                            <td><?php echo $row['tenure_months']; ?> Months</td>
                            <td><?php echo $row['purpose']; ?></td>
                            <td>
                                <span class="status-badge <?php 
                                    echo ($row['status'] == 'Approved') ? 'status-active' : (($row['status'] == 'Rejected') ? 'status-frozen' : ''); 
                                ?>">
                                    <?php echo $row['status']; ?>
                                </span>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" style="text-align:center; padding: 30px; color: var(--text-light);">No loan applications found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <p style="margin-top: 20px;"><a href="customer_dashboard.php" style="color:var(--text-light);">← Back to Dashboard</a></p>
    </div>
</body>
</html>