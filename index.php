<?php 
session_start();
// Checking if the user is already logged in to redirect them to the correct dashboard
if (isset($_SESSION['user_id']) && isset($_SESSION['role'])) {
    $dashboard = $_SESSION['role'] . "_dashboard.php";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Bank of Kalyani</title>
    <link rel="stylesheet" href="style.css">
    <style> 
        /* Specific Styles for the Landing Page */
        .hero { 
            background: linear-gradient(135deg, #002147 0%, #003366 100%); 
            color: white; 
            padding: 6rem 2rem; 
            text-align: center; 
            border-radius: 15px; 
            margin-top: 20px; 
            border-bottom: 5px solid #D4AF37; /* Gold Accent */
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        } 
        .hero h1 { 
            font-size: 3.5rem; 
            margin-bottom: 20px; 
            font-weight: 800;
            color: #D4AF37; /* Gold Branding */
        } 
        .hero p { 
            font-size: 1.3rem; 
            margin-bottom: 35px; 
            opacity: 0.9;
            letter-spacing: 0.5px;
        } 
        .features { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); 
            gap: 30px; 
            margin-top: 50px; 
            padding-bottom: 50px;
        } 
        .feature-card { 
            background: white; 
            padding: 40px 30px; 
            border: 1px solid #eee; 
            border-radius: 12px; 
            box-shadow: 0 6px 15px rgba(0,0,0,0.05); 
            text-align: center; 
            transition: all 0.3s ease; 
        } 
        .feature-card:hover { 
            transform: translateY(-10px);
            border-color: #D4AF37;
        } 
        .feature-icon { 
            font-size: 3rem; 
            color: #002147; 
            margin-bottom: 25px; 
        } 
        .btn-hero { 
            background: #D4AF37; /* Gold Button */
            color: #002147; 
            padding: 18px 45px; 
            border-radius: 8px; 
            font-size: 1.2rem; 
            font-weight: bold; 
            text-decoration: none; 
            display: inline-block; 
            transition: all 0.3s; 
            text-transform: uppercase;
        } 
        .btn-hero:hover { 
            background: white;
            color: #002147;
            box-shadow: 0 5px 20px rgba(0,0,0,0.3); 
        } 
        h3 {
            color: #002147;
            margin-bottom: 15px;
            font-size: 1.5rem;
        }
    </style>
</head>
<body>

<header>
    <div class="brand">🏛️ BANK OF KALYANI</div>
    <nav>
        <?php if (!isset($_SESSION['user_id'])): ?>
            <a href="login.php" class="btn">Login</a>
        <?php else: ?>
            <a href="logout.php" class="btn">Logout</a>
        <?php endif; ?>
    </nav>
</header>

<div class="container">
    <div class="hero"> 
        <h1>Welcome to Bank of Kalyani</h1> 
        <p>Traditional Values. Modern Banking. Secure Future.</p> 
        
        <?php if (!isset($_SESSION['user_id'])): ?> 
            <a href="register.php" class="btn-hero">Open an Account Today</a> 
        <?php else: ?> 
            <a href="<?php echo $dashboard; ?>" class="btn-hero">Go to My Dashboard</a> 
        <?php endif; ?> 
    </div> 

    <div class="features"> 
        <div class="feature-card"> 
            <div class="feature-icon">🏦</div> 
            <h3>State-of-the-Art Security</h3> 
            <p>Your assets are protected by the latest multi-layer encryption and 24/7 monitoring systems.</p> 
        </div> 

        <div class="feature-card"> 
            <div class="feature-icon">💳</div> 
            <h3>Instant Transfers</h3> 
            <p>Move funds, pay bills, and manage your ATM cards with zero delay and maximum efficiency.</p> 
        </div> 

        <div class="feature-card"> 
            <div class="feature-icon">📈</div> 
            <h3>Flexible Loans</h3> 
            <p>Quick approval process for personal and business loans with the most competitive interest rates.</p> 
        </div> 
    </div> 
</div>

<footer style="text-align: center; padding: 40px; color: #666; font-size: 0.9rem;">
    &copy; <?php echo date("Y"); ?> Bank of Kalyani. All Rights Reserved. <br>
    <em>A simulated academic banking project.</em>
</footer>

</body>
</html>