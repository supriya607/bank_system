<?php
session_start();
include 'db.php';
if ($_SESSION['role'] !== 'staff') { header("Location: login.php"); exit(); }

$query = "SELECT users.full_name, users.email, users.mobile, accounts.account_number, accounts.balance 
          FROM users JOIN accounts ON users.id = accounts.user_id";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Customer Management | Bank of Kalyani</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header><div class="brand">🏛️ BANK OF KALYANI</div></header>
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2 style="color: var(--secondary);">Customer Directory</h2>
            <a href="staff_dashboard.php" style="color:var(--primary); text-decoration:none;">← Back to Dashboard</a>
        </div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Customer Name</th>
                        <th>Account No</th>
                        <th>Mobile</th>
                        <th>Balance</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><strong><?php echo $row['full_name']; ?></strong><br><small><?php echo $row['email']; ?></small></td>
                        <td><?php echo $row['account_number']; ?></td>
                        <td><?php echo $row['mobile']; ?></td>
                        <td>₹ <?php echo number_format($row['balance'], 2); ?></td>
                        <td><span class="status-badge status-active">Verified</span></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>