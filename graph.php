<?php
// graph.php - Expense analytics with charts
require_once 'config.php';
requireLogin();

$user_id = $_SESSION['user_id'];

// Get category-wise totals for current month
$month_start = date('Y-m-01');
$month_end = date('Y-m-t');

$cat_query = "SELECT category, SUM(amount) as total 
              FROM expenses 
              WHERE user_id = ? AND expense_date BETWEEN ? AND ?
              GROUP BY category 
              ORDER BY total DESC";
$cat_stmt = mysqli_prepare($conn, $cat_query);
mysqli_stmt_bind_param($cat_stmt, "iss", $user_id, $month_start, $month_end);
mysqli_stmt_execute($cat_stmt);
$cat_result = mysqli_stmt_get_result($cat_stmt);

// Prepare data for charts
$categories = [];
$amounts = [];
$total_spent = 0;

while ($row = mysqli_fetch_assoc($cat_result)) {
    $categories[] = $row['category'];
    $amounts[] = $row['total'];
    $total_spent += $row['total'];
}

// Get daily expenses for line chart
$daily_query = "SELECT expense_date, SUM(amount) as total 
                FROM expenses 
                WHERE user_id = ? AND expense_date BETWEEN ? AND ?
                GROUP BY expense_date 
                ORDER BY expense_date";
$daily_stmt = mysqli_prepare($conn, $daily_query);
mysqli_stmt_bind_param($daily_stmt, "iss", $user_id, $month_start, $month_end);
mysqli_stmt_execute($daily_stmt);
$daily_result = mysqli_stmt_get_result($daily_stmt);

$dates = [];
$daily_totals = [];

while ($row = mysqli_fetch_assoc($daily_result)) {
    $dates[] = date('d M', strtotime($row['expense_date']));
    $daily_totals[] = $row['total'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EXPENSE TRACKER · GRAPH</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    * { margin:0; padding:0; box-sizing:border-box; font-family:'Inter',sans-serif; }
    body { background:#e8f0fe; display:flex; flex-direction:column; min-height:100vh; }
    .navbar { background:#0a2647; padding:1rem 2rem; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; }
    .logo { display:flex; align-items:center; gap:10px; }
    .logo i { font-size:1.8rem; color:#7ab2f7; }
    .logo span { font-weight:600; font-size:1.4rem; color:white; }
    .nav-links { display:flex; gap:2rem; list-style:none; flex-wrap:wrap; }
    .nav-links a { text-decoration:none; color:#d9eaff; font-weight:500; font-size:1.1rem; padding:0.5rem 0; border-bottom:2px solid transparent; display:flex; align-items:center; gap:6px; }
    .nav-links a i { color:#7aa9f0; }
    .nav-links a:hover { border-bottom-color:#7ab2f7; color:white; }
    .page-container { flex:1; max-width:1200px; width:100%; margin:0 auto; padding:2rem 1.5rem; }
    .page { background:#ffffff; border-radius:28px; padding:2.5rem 2.2rem; box-shadow:0 20px 30px -10px rgba(8,40,80,0.25); border:1px solid rgba(42,92,170,0.1); }
    .page h2 { font-family:Georgia,serif; font-weight:700; text-transform:uppercase; font-size:2.2rem; margin-bottom:1.5rem; display:flex; align-items:center; gap:12px; color:#0a2647; border-left:8px solid #3b82f6; padding-left:1.2rem; }
    .page h2 i { color:#3b82f6; font-size:2rem; }
    
    .chart-container {
      margin: 2rem 0;
      padding: 1rem;
      background: #f8fafc;
      border-radius: 20px;
    }
    
    .stats-summary {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 1rem;
      margin: 2rem 0;
    }
    .stat-box {
      background: #f1f7ff;
      padding: 1.5rem;
      border-radius: 15px;
      text-align: center;
    }
    .stat-box .label {
      color: #64748b;
      font-size: 0.9rem;
      text-transform: uppercase;
    }
    .stat-box .value {
      font-size: 2rem;
      font-weight: 700;
      color: #0a2647;
    }
    
    footer { text-align:center; padding:1.5rem; color:#2f4d7a; background:white; border-top:1px solid #b5cef0; }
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
    <section class="page">
      <h2><i class="fas fa-chart-bar"></i> SPENDING ANALYTICS</h2>
      <p style="color:#1d4b85; margin-bottom:1.5rem;">Visual breakdown of your expenses for <?php echo date('F Y'); ?></p>
      
      <!-- Summary Stats -->
      <div class="stats-summary">
        <div class="stat-box">
          <div class="label">Total Spent</div>
          <div class="value">₹<?php echo number_format($total_spent, 2); ?></div>
        </div>
        <div class="stat-box">
          <div class="label">Categories Used</div>
          <div class="value"><?php echo count($categories); ?></div>
        </div>
        <div class="stat-box">
          <div class="label">Daily Average</div>
          <div class="value">₹<?php echo count($dates) > 0 ? number_format($total_spent / count($dates), 2) : '0'; ?></div>
        </div>
      </div>
      
      <!-- Category Pie Chart -->
      <div class="chart-container">
        <h3 style="margin-bottom:1rem;">Spending by Category</h3>
        <canvas id="categoryChart" style="max-height:400px;"></canvas>
      </div>
      
      <!-- Daily Line Chart -->
      <div class="chart-container">
        <h3 style="margin-bottom:1rem;">Daily Spending Trend</h3>
        <canvas id="dailyChart" style="max-height:400px;"></canvas>
      </div>
      
    </section>
  </div>
  
  <footer><i class="fas fa-calculator" style="color:#0a2647;"></i> EXPENSE TRACKER · 2025 · ₹ INR</footer>
  
  <script>
    // Category Chart
    const categoryCtx = document.getElementById('categoryChart').getContext('2d');
    new Chart(categoryCtx, {
      type: 'pie',
      data: {
        labels: <?php echo json_encode($categories); ?>,
        datasets: [{
          data: <?php echo json_encode($amounts); ?>,
          backgroundColor: [
            '#0a2647', '#1e4a8b', '#3b82f6', '#6190e8',
            '#7aa9f0', '#9ac0ff', '#b5d1ff', '#d4e4ff',
            '#0f3b7a', '#2d5a9c', '#4a7ac7', '#6699ff'
          ]
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: { position: 'bottom' },
          tooltip: {
            callbacks: {
              label: function(context) {
                let value = context.raw;
                let total = <?php echo $total_spent; ?>;
                let percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                return `${context.label}: ₹${value.toFixed(2)} (${percentage}%)`;
              }
            }
          }
        }
      }
    });
    
    // Daily Chart
    const dailyCtx = document.getElementById('dailyChart').getContext('2d');
    new Chart(dailyCtx, {
      type: 'line',
      data: {
        labels: <?php echo json_encode($dates); ?>,
        datasets: [{
          label: 'Daily Spending (₹)',
          data: <?php echo json_encode($daily_totals); ?>,
          borderColor: '#0a2647',
          backgroundColor: 'rgba(10, 38, 71, 0.1)',
          tension: 0.4,
          fill: true
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: { display: false }
        },
        scales: {
          y: {
            beginAtZero: true,
            ticks: {
              callback: function(value) {
                return '₹' + value;
              }
            }
          }
        }
      }
    });
  </script>
</body>
</html>