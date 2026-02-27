<?php
session_start();
include 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$user_id = $_SESSION['user_id'];

// Check if user already has a card
$card_res = mysqli_query($conn, "SELECT * FROM atm_cards WHERE user_id = '$user_id'");
$card = mysqli_fetch_assoc($card_res);

if (isset($_POST['request_card'])) {
    $card_num = "4500" . rand(1000, 9999) . rand(1000, 9999) . rand(1000, 9999);
    $expiry = date('m/y', strtotime('+5 years'));
    $cvv = rand(100, 999);
    
    mysqli_query($conn, "INSERT INTO atm_cards (user_id, card_number, expiry_date, cvv) VALUES ('$user_id', '$card_num', '$expiry', '$cvv')");
    header("Location: atm_card.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>ATM Management | Bank of Kalyani</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .atm-card-ui {
            background: linear-gradient(135deg, var(--secondary) 0%, var(--primary) 100%);
            width: 350px; height: 200px;
            border-radius: 15px;
            padding: 25px;
            color: white;
            position: relative;
            margin: 0 auto 30px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        }
        .chip { background: #ffd700; width: 45px; height: 35px; border-radius: 5px; margin-bottom: 20px; }
        .card-num { font-size: 1.4rem; letter-spacing: 3px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <header><div class="brand">🏛️ BANK OF KALYANI</div></header>
    <div class="container" style="text-align: center;">
        <h2 style="color: var(--secondary); margin-bottom: 30px;">ATM Card Management</h2>

        <?php if($card): ?>
            <div class="atm-card-ui">
                <div style="display: flex; justify-content: space-between;">
                    <div class="chip"></div>
                    <span style="font-weight: bold; font-style: italic;">VISA</span>
                </div>
                <div class="card-num"><?php echo implode(' ', str_split($card['card_number'], 4)); ?></div>
                <div style="display: flex; gap: 40px; font-size: 0.8rem; text-transform: uppercase;">
                    <div><span>Expiry</span><br><strong><?php echo $card['expiry_date']; ?></strong></div>
                    <div><span>CVV</span><br><strong>***</strong></div>
                </div>
                <div style="position: absolute; bottom: 25px; right: 25px;"><?php echo $_SESSION['name']; ?></div>
            </div>
            <p>Status: <span class="status-badge status-active"><?php echo $card['status']; ?></span></p>
        <?php else: ?>
            <div class="form-container">
                <p style="color: var(--text-light); margin-bottom: 20px;">You do not have an ATM card linked to this account.</p>
                <form method="POST">
                    <button type="submit" name="request_card" class="btn">Request New ATM Card</button>
                </form>
            </div>
        <?php endif; ?>

        <p style="margin-top: 30px;"><a href="customer_dashboard.php" style="color:var(--text-light); text-decoration: none;">← Back to Dashboard</a></p>
    </div>
</body>
</html>