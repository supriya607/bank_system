<?php
include 'config.php';
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    foreach($_POST['rates'] as $type => $rate) {
        $stmt = $conn->prepare("UPDATE interest_rates SET rate_percent = ? WHERE type = ?");
        $stmt->bind_param("ds", $rate, $type);
        $stmt->execute();
    }
    $msg = "Rates updated successfully!";
}

$rates = $conn->query("SELECT * FROM interest_rates");
?>
<div class="container mt-5">
    <h3>Manage Interest Rates</h3>
    <form method="POST">
        <?php while($row = $rates->fetch_assoc()): ?>
            <div class="form-group">
                <label><?php echo $row['type']; ?> Rate (%)</label>
                <input type="number" step="0.01" name="rates[<?php echo $row['type']; ?>]" 
                       value="<?php echo $row['rate_percent']; ?>" class="form-control">
            </div>
        <?php endwhile; ?>
        <button type="submit" class="btn btn-success">Update Rates</button>
    </form>
</div>