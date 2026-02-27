<?php
session_start();
include 'db.php';
if ($_SESSION['role'] !== 'manager') { header("Location: login.php"); exit(); }

// Loan Decision Logic
if (isset($_GET['action']) && isset($_GET['loan_id'])) {
    $loan_id = $_GET['loan_id'];
    $action = $_GET['action']; // 'Approved' or 'Rejected'

    if ($action == 'Approved') {
        // Fetch loan details to get amount and user_id
        $loan_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM loans WHERE id = '$loan_id'"));
        $amount = $loan_data['amount'];
        $u_id = $loan_data['user_id'];

        // 1. Update Loan Status
        mysqli_query($conn, "UPDATE loans SET status = 'Approved' WHERE id = '$loan_id'");
        // 2. Credit the Customer's Account
        mysqli_query($conn, "UPDATE accounts SET balance = balance + $amount WHERE user_id = '$u_id'");
        // 3. Log the Transaction
        $acc_id = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id FROM accounts WHERE user_id = '$u_id'"))['id'];
        mysqli_query($conn, "INSERT INTO transactions (account_id, type, amount, description) VALUES ('$acc_id', 'Loan Credit', '$amount', 'Approved Loan Disbursement')");
    } else {
        mysqli_query($conn, "UPDATE loans SET status = 'Rejected' WHERE id = '$loan_id'");
    }
    header("Location: manage_loans.php");
}

$loan_query = mysqli_query($conn, "SELECT loans.*, users.full_name FROM loans JOIN users ON loans.user_id = users.id WHERE loans.status = 'Forwarded'");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Loans | Bank of Kalyani</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header><div class="brand">🏛️ BANK OF KALYANI</div></header>
    <div class="container">
        <h2 style="color: var(--secondary); margin-bottom: 20px;">Review Forwarded Loan Requests</h2>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        <th>Amount</th>
                        <th>Purpose</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($loan_query) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($loan_query)): ?>
                        <tr>
                            <td>#<?php echo $row['id']; ?></td>
                            <td><strong><?php echo $row['full_name']; ?></strong></td>
                            <td>₹ <?php echo number_format($row['amount'], 2); ?></td>
                            <td><?php echo $row['purpose']; ?></td>
                            <td><?php echo date('d M Y', strtotime($row['created_at'])); ?></td>
                            <td style="display: flex; gap: 5px;">
                                <a href="?action=Approved&loan_id=<?php echo $row['id']; ?>" class="btn" style="padding: 5px 10px; font-size: 0.75rem; width: auto; background: var(--success);">Approve</a>
                                <a href="?action=Rejected&loan_id=<?php echo $row['id']; ?>" class="btn" style="padding: 5px 10px; font-size: 0.75rem; width: auto; background: var(--danger);">Reject</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6" style="text-align:center; padding:30px;">No pending approvals for forwarded loans.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <p style="margin-top:20px;"><a href="manager_dashboard.php" style="color:var(--text-light); text-decoration:none;">← Back to Dashboard</a></p>
    </div>
</body>
</html>
