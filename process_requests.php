<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'staff') { header("Location: login.php"); exit(); }

// Handle Approval/Rejection
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    $status = ($_GET['action'] == 'approve') ? 'Approved' : 'Rejected';
    
    mysqli_query($conn, "UPDATE requests SET status = '$status' WHERE request_id = '$id'");
    header("Location: process_requests.php");
}

// Fetch all pending FD/RD requests with user names
$query = "SELECT r.*, u.full_name FROM requests r JOIN users u ON r.user_id = u.id WHERE r.status = 'Pending'";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Process Requests | Bank of Kalyani</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Process FD / RD Requests</h2>
        <table class="table" style="width:100%; border-collapse: collapse; margin-top:20px;">
            <thead>
                <tr style="background: #f4f4f4;">
                    <th>Customer</th>
                    <th>Type</th>
                    <th>Details</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $row['full_name']; ?></td>
                    <td><strong><?php echo $row['request_type']; ?></strong></td>
                    <td><?php echo $row['details']; ?></td>
                    <td>
                        <a href="?action=approve&id=<?php echo $row['request_id']; ?>" style="color: green; font-weight:bold;">Approve</a> | 
                        <a href="?action=reject&id=<?php echo $row['request_id']; ?>" style="color: red; font-weight:bold;">Reject</a>
                    </td>
                </tr>
                <?php endwhile; ?>
                <?php if(mysqli_num_rows($result) == 0) echo "<tr><td colspan='4'>No pending requests.</td></tr>"; ?>
            </tbody>
        </table>
        <br><a href="staff_dashboard.php">Back to Dashboard</a>
    </div>
</body>
</html>