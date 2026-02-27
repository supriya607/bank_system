<?php
session_start();
include 'db.php';
if ($_SESSION['role'] !== 'manager') { header("Location: login.php"); exit(); }

// Toggle Account Status logic
if (isset($_GET['toggle_id']) && isset($_GET['current_status'])) {
    $id = $_GET['toggle_id'];
    $new_status = ($_GET['current_status'] == 'Active') ? 'Frozen' : 'Active';
    mysqli_query($conn, "UPDATE accounts SET status = '$new_status' WHERE id = '$id'");
    header("Location: manage_accounts.php");
}

$query = "SELECT accounts.id, accounts.account_number, users.full_name, users.email, accounts.balance, accounts.status 
          FROM accounts JOIN users ON accounts.user_id = users.id";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Accounts | Bank of Kalyani</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header><div class="brand">🏛️ BANK OF KALYANI</div></header>
    <div class="container">
        <h2 style="color: var(--secondary); margin-bottom: 20px;">Customer Account Control</h2>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Account No</th>
                        <th>Customer</th>
                        <th>Email</th>
                        <th>Balance</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><strong><?php echo $row['account_number']; ?></strong></td>
                        <td><?php echo $row['full_name']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td>₹ <?php echo number_format($row['balance'], 2); ?></td>
                        <td>
                            <span class="status-badge <?php echo ($row['status'] == 'Active') ? 'status-active' : 'status-frozen'; ?>">
                                <?php echo $row['status']; ?>
                            </span>
                        </td>
                        <td>
                            <a href="?toggle_id=<?php echo $row['id']; ?>&current_status=<?php echo $row['status']; ?>" 
                               class="btn" style="padding: 5px 10px; font-size: 0.75rem; width: auto; background: <?php echo ($row['status'] == 'Active') ? 'var(--danger)' : 'var(--primary)'; ?>">
                                <?php echo ($row['status'] == 'Active') ? 'Freeze' : 'Activate'; ?>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <p style="margin-top:20px;"><a href="manager_dashboard.php" style="color:var(--text-light); text-decoration:none;">← Back to Dashboard</a></p>
    </div>
</body>
</html>