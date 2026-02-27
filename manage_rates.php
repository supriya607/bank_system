<?php
session_start();
include 'db.php';

// Security check: Only Managers can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'manager') {
    header("Location: login.php");
    exit();
}

$status = "";

// Process the update when the Manager clicks "Update"
if (isset($_POST['save_rate'])) {
    $type = $_POST['type']; // FD or RD
    $new_rate = mysqli_real_escape_string($conn, $_POST['new_rate']);

    $sql = "UPDATE interest_rates SET rate = '$new_rate' WHERE type = '$type'";
    if (mysqli_query($conn, $sql)) {
        $status = "<p style='color:green; font-weight:bold;'>Updated $type rate to $new_rate% successfully!</p>";
    } else {
        $status = "<p style='color:red;'>Error: " . mysqli_error($conn) . "</p>";
    }
}

// Fetch current rates to display in the forms
$rates_res = mysqli_query($conn, "SELECT * FROM interest_rates");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Rates | Bank of Kalyani</title>
    <style>
        body { font-family: sans-serif; background: #f4f4f4; padding: 20px; }
        .card { background: white; padding: 30px; border-radius: 8px; max-width: 600px; margin: auto; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .rate-row { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #eee; padding: 15px 0; }
        input[type="number"] { width: 80px; padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
        .update-btn { background: #002147; color: white; border: none; padding: 8px 15px; border-radius: 4px; cursor: pointer; }
        .update-btn:hover { background: #D4AF37; color: #002147; }
        h2 { color: #002147; border-left: 5px solid #D4AF37; padding-left: 10px; }
    </style>
</head>
<body>

<div class="card">
    <h2>Interest Rate Management</h2>
    <?php echo $status; ?>
    
    <p>Adjust the current annual interest rates for the bank below:</p>

    <?php while($row = mysqli_fetch_assoc($rates_res)): ?>
    <div class="rate-row">
        <div>
            <strong><?php echo $row['type']; ?> Deposit</strong><br>
            <small>Last updated: <?php echo $row['updated_at']; ?></small>
        </div>
        <form method="POST" style="display:flex; gap:10px; align-items:center;">
            <input type="hidden" name="type" value="<?php echo $row['type']; ?>">
            <input type="number" step="0.01" name="new_rate" value="<?php echo $row['rate']; ?>"> %
            <button type="submit" name="save_rate" class="update-btn">Save</button>
        </form>
    </div>
    <?php endwhile; ?>

    <br>
    <a href="manager_dashboard.php" style="text-decoration:none; color:#002147;">← Back to Dashboard</a>
</div>

</body>
</html>