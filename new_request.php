<?php
// Inside new_request.php logic
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $type = $_POST['request_type']; // FD or RD
    $amount = $_POST['amount'];
    $duration = $_POST['months'];
    $details = "Amount: $amount, Duration: $duration months";
    
    $stmt = $conn->prepare("INSERT INTO requests (user_id, request_type, details, status) VALUES (?, ?, ?, 'Pending')");
    $stmt->bind_param("iss", $_SESSION['id'], $type, $details);
    $stmt->execute();
}
?>
<form method="POST">
    <label>Select Investment Type:</label>
    <select name="request_type" class="form-control">
        <option value="FD">Fixed Deposit (FD)</option>
        <option value="RD">Recurring Deposit (RD)</option>
    </select>
    <label>Amount:</label>
    <input type="number" name="amount" class="form-control" required>
    <label>Duration (Months):</label>
    <input type="number" name="months" class="form-control" required>
    <button type="submit" class="btn btn-primary mt-3">Submit Application</button>
</form>