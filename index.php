<?php
// index.php - Fixed version
session_start();

// Database connection
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'expense_tracker';

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Check if user is logged in
$is_logged_in = isset($_SESSION['user_id']);
$user = null;

if ($is_logged_in) {
    $user_id = $_SESSION['user_id'];
    $query = "SELECT * FROM users WHERE id = $user_id";
    $result = mysqli_query($conn, $query);
    $user = mysqli_fetch_assoc($result);
}

// Static data for demo
$total_income = 48200;
$total_spent = 29500;
$total_savings = $total_income - $total_spent;

$recent_transactions = [
    ['icon' => 'bolt', 'name' => 'Electricity bill', 'amount' => 1124],
    ['icon' => 'cart-shopping', 'name' => 'Supermarket', 'amount' => 873],
    ['icon' => 'credit-card', 'name' => 'EMI payment', 'amount' => 4200]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EXPENSE TRACKER · HOME</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', system-ui, sans-serif; }
    body { background: #e8f0fe; display: flex; flex-direction: column; min-height: 100vh; }
    .navbar {
      background: #0a2647; padding: 1rem 2rem; display: flex; align-items: center;
      justify-content: space-between; flex-wrap: wrap; box-shadow: 0 4px 12px rgba(0,30,60,0.3);
    }
    .logo { display: flex; align-items: center; gap: 10px; }
    .logo i { font-size: 1.8rem; color: #7ab2f7; }
    .logo span { font-weight: 600; font-size: 1.4rem; color: white; letter-spacing: 0.5px; }
    .nav-links { display: flex; gap: 2rem; list-style: none; flex-wrap: wrap; }
    .nav-links a {
      text-decoration: none; color: #d9eaff; font-weight: 500; font-size: 1.1rem;
      padding: 0.5rem 0; border-bottom: 2px solid transparent; transition: 0.2s;
      display: flex; align-items: center; gap: 6px;
    }
    .nav-links a i { font-size: 1rem; color: #7aa9f0; }
    .nav-links a:hover { border-bottom-color: #7ab2f7; color: white; }
    .nav-links a:hover i { color: #a3c6ff; }
    
    /* Welcome Banner - Simplified */
    .welcome-banner {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      padding: 1.5rem 2rem;
      border-radius: 28px;
      margin-bottom: 2rem;
    }
    .welcome-text h1 {
      font-family: Georgia, serif;
      font-size: 2rem;
      margin-bottom: 0.5rem;
    }
    
    .page-container { flex: 1; max-width: 1200px; width: 100%; margin: 0 auto; padding: 2rem 1.5rem; }
    .page { background: #ffffff; border-radius: 28px; padding: 2.5rem 2.2rem; box-shadow: 0 20px 30px -10px rgba(8,40,80,0.25); border: 1px solid rgba(42,92,170,0.1); }
    .page h2 {
      font-family: Georgia, 'Times New Roman', Times, serif; font-weight: 700; text-transform: uppercase;
      font-size: 2.2rem; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 12px;
      color: #0a2647; border-left: 8px solid #3b82f6; padding-left: 1.2rem;
    }
    .page h2 i { color: #3b82f6; font-size: 2rem; }
    .stats-grid { display: flex; flex-wrap: wrap; gap: 2rem; margin: 2rem 0 2.5rem; }
    .stat-card {
      background: #f5faff; border-radius: 24px; padding: 1.8rem; flex: 1 1 200px;
      border: 1px solid #c7dfff; box-shadow: 0 8px 16px rgba(24,60,120,0.05); text-align: center;
    }
    .stat-card i {
      font-size: 2.4rem; background: #d4e4ff; width: 70px; height: 70px; border-radius: 30px;
      display: flex; align-items: center; justify-content: center; color: #0f3b7a; margin: 0 auto 1rem;
    }
    .stat-card h3 { font-family: Georgia, serif; font-size: 1.3rem; color: #1d4b85; margin-bottom: 0.5rem; text-transform: uppercase; }
    .stat-card .value { font-size: 2.6rem; font-weight: 700; color: #0a2647; }
    .badge { background: #d1e0fd; color: #10355e; padding: 0.25rem 1rem; border-radius: 40px; font-size: 0.9rem; display: inline-block; margin-top: 0.5rem; }
    .recent-transactions { background: #e1edff; border-radius: 24px; padding: 1.5rem; border: 1px solid #b3cefd; }
    .recent-transactions h3 { font-family: Georgia, serif; text-transform: uppercase; color: #0a2647; margin-bottom: 1rem; }
    
    /* Quick Actions */
    .quick-actions {
      display: flex;
      gap: 1rem;
      margin-top: 2rem;
      flex-wrap: wrap;
    }
    .action-btn {
      background: #0a2647;
      color: white;
      padding: 1rem 2rem;
      border-radius: 50px;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 10px;
      transition: 0.2s;
    }
    .action-btn:hover {
      background: #1e3a6b;
      transform: translateY(-2px);
    }
    .action-btn i { color: #9ac0ff; }
    
    footer { text-align: center; padding: 1.5rem; color: #2f4d7a; background: white; border-top: 1px solid #b5cef0; }
  </style>
</head>
<body>
  <nav class="navbar">
    <div class="logo"><i class="fas fa-calculator"></i><span>EXPENSE TRACKER</span></div>
    <ul class="nav-links">
      <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
      <li><a href="profile.php"><i class="fas fa-user-circle"></i> Profile</a></li>
      <li><a href="categories.php"><i class="fas fa-tags"></i> Categories</a></li>
      <li><a href="graph.php"><i class="fas fa-chart-line"></i> Graph</a></li>
      <li><a href="about.html"><i class="fas fa-users"></i> About Us</a></li>
      <li><a href="feedback.php"><i class="fas fa-star"></i> Feedback</a></li>
      <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
  </nav>
  
  <div class="page-container">
    <!-- Welcome Banner - Just "Welcome Back!" without name -->
    <div class="welcome-banner">
      <div class="welcome-text">
        <h1>Welcome Back! 👋</h1>
        <p><i class="fas fa-map-marker-alt"></i> Track your expenses easily</p>
      </div>
    </div>
    
    <section class="page">
      <h2><i class="fas fa-chart-pie"></i> DASHBOARD · HOME</h2>
      <p style="font-size:1.2rem; color:#193b67; margin-bottom:1rem;">Your financial snapshot (₹)</p>
      
      <div class="stats-grid">
        <div class="stat-card">
          <i class="fas fa-arrow-down" style="background:#c7e0ff; color:#0d5e2b;"></i>
          <h3>💰 INCOME</h3>
          <div class="value">₹<?php echo number_format($total_income); ?></div>
          <span class="badge"><i class="fa-regular fa-calendar"></i> this month</span>
        </div>
        
        <div class="stat-card">
          <i class="fas fa-arrow-up" style="background:#ffe1d4; color:#b13e3e;"></i>
          <h3>💸 SPENT</h3>
          <div class="value">₹<?php echo number_format($total_spent); ?></div>
          <span class="badge">⬇️ <?php echo $total_income > 0 ? round(($total_spent/$total_income)*100) : 0; ?>% of income</span>
        </div>
        
        <div class="stat-card">
          <i class="fas fa-piggy-bank" style="background:#d4e4ff;"></i>
          <h3>🏦 SAVINGS</h3>
          <div class="value">₹<?php echo number_format($total_savings); ?></div>
          <span class="badge"><i class="fa-regular fa-circle-check"></i> Savings rate: <?php echo $total_income > 0 ? round(($total_savings/$total_income)*100) : 0; ?>%</span>
        </div>
      </div>
      
      <div class="recent-transactions">
        <h3><i class="fa-regular fa-clock" style="color:#2463c7;"></i> RECENT ACTIVITY</h3>
        <ul style="list-style:none;">
          <?php foreach ($recent_transactions as $expense): ?>
            <li style="display:flex; justify-content:space-between; padding:0.7rem 0; border-bottom:1px solid #aec9f5;">
              <span>
                <i class="fas fa-<?php echo $expense['icon']; ?>" style="margin-right:12px; color:#1e5bc0;"></i>
                <?php echo htmlspecialchars($expense['name']); ?>
              </span>
              <strong>-₹<?php echo number_format($expense['amount']); ?></strong>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
      
      <!-- Quick Actions -->
      <div class="quick-actions">
        <a href="categories.php" class="action-btn">
          <i class="fas fa-plus-circle"></i> Add Expense
        </a>
        <a href="profile.php" class="action-btn">
          <i class="fas fa-user-cog"></i> Profile Settings
        </a>
        <a href="graph.php" class="action-btn">
          <i class="fas fa-chart-bar"></i> View Analytics
        </a>
      </div>
    </section>
  </div>
  
  <footer>
    <i class="fas fa-calculator" style="color:#0a2647;"></i> EXPENSE TRACKER · 2025 · ₹ INR
  </footer>
</body>
</html>