<?php
session_start();
include 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

if (isset($_POST['apply_loan'])) {
    $user_id = $_SESSION['user_id'];
    $amount = mysqli_real_escape_string($conn, $_POST['amount']);
    $tenure = mysqli_real_escape_string($conn, $_POST['tenure']);
    $purpose = mysqli_real_escape_string($conn, $_POST['purpose']);

    $sql = "INSERT INTO loans (user_id, amount, tenure_months, purpose, status) 
            VALUES ('$user_id', '$amount', '$tenure', '$purpose', 'Pending')";
    
    if (mysqli_query($conn, $sql)) {
        $success = "Loan application submitted successfully!";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Apply Loan | Bank of Kalyani</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header><div class="brand">🏛️ BANK OF KALYANI</div></header>
    <div class="form-container">
        <h2 style="color: var(--secondary); margin-bottom: 20px;">Loan Application</h2>
        
        <?php if(isset($success)) echo "<div class='status-badge status-active' style='display:block; margin-bottom:15px; text-align:center;'>$success</div>"; ?>
        
        <form method="POST">
            <label>Loan Amount (₹)</label>
            <input type="number" name="amount" required placeholder="e.g. 50000">
            
            <label>Tenure (Months)</label>
            <select name="tenure" required>
                <option value="12">12 Months (1 Year)</option>
                <option value="24">24 Months (2 Years)</option>
                <option value="36">36 Months (3 Years)</option>
                <option value="60">60 Months (5 Years)</option>
            </select>
            
            <label>Purpose of Loan</label>
            <textarea name="purpose" required placeholder="Education, Home Repair, Business, etc."></textarea>
            
            <button type="submit" name="apply_loan" class="btn">Submit Application</button>
        </form>
        <p style="text-align: center; margin-top: 20px;"><a href="customer_dashboard.php" style="color:var(--text-light);">← Back to Dashboard</a></p>
    </div>
</body>
</html>