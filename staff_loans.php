<?php
session_start();
include 'db.php';
if ($_SESSION['role'] !== 'staff') { header("Location: login.php"); exit(); }

if (isset($_GET['forward_id'])) {
    $id = $_GET['forward_id'];
    mysqli_query($conn, "UPDATE loans SET status = 'Forwarded' WHERE id = '$id'");
    header("Location: staff_loans.php");
}

$loan_query = mysqli_query($conn, "SELECT loans.*, users.full_name FROM loans JOIN users ON loans.user_id = users.id WHERE loans.status = 'Pending'");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Process Loans | Bank of Kalyani</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header><div class="brand">🏛️ BANK OF KALYANI</div></header>
    <div class="container">
        <h2 style="color: var(--secondary); margin-bottom: 20px;">Pending Loan Applications</h2>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        <th>Amount</th>
                        <th>Purpose</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($loan_query) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($loan_query)): ?>
                        <tr>
                            <td>#<?php echo $row['id']; ?></td>
                            <td><?php echo $row['full_name']; ?></td>
                            <td>₹ <?php echo number_format($row['amount'], 2); ?></td>
                            <td><?php echo $row['purpose']; ?></td>
                            <td><a href="?forward_id=<?php echo $row['id']; ?>" class="btn" style="padding: 5px 10px; font-size: 0.8rem; width: auto;">Forward to Manager</a></td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" style="text-align:center; padding:30px;">No pending loan applications.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <p style="margin-top:20px;"><a href="staff_dashboard.php" style="color:var(--text-light); text-decoration:none;">← Back to Dashboard</a></p>
    </div>
</body>
</html>