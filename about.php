<?php
// about.php - About Us page
session_start();

// Database connection (optional - only if you need to track page visits)
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'expense_tracker';

$conn = mysqli_connect($host, $user, $pass, $dbname);

// Check login status for navigation
$is_logged_in = isset($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EXPENSE TRACKER · ABOUT US</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <style>
    * { margin:0; padding:0; box-sizing:border-box; font-family:'Inter',sans-serif; }
    body { background:#e8f0fe; display:flex; flex-direction:column; min-height:100vh; }
    
    /* Navigation */
    .navbar { background:#0a2647; padding:1rem 2rem; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; }
    .logo { display:flex; align-items:center; gap:10px; }
    .logo i { font-size:1.8rem; color:#7ab2f7; }
    .logo span { font-weight:600; font-size:1.4rem; color:white; }
    .nav-links { display:flex; gap:2rem; list-style:none; flex-wrap:wrap; }
    .nav-links a { text-decoration:none; color:#d9eaff; font-weight:500; font-size:1.1rem; padding:0.5rem 0; border-bottom:2px solid transparent; display:flex; align-items:center; gap:6px; }
    .nav-links a i { color:#7aa9f0; }
    .nav-links a:hover { border-bottom-color:#7ab2f7; color:white; }
    
    /* Main Content */
    .page-container { flex:1; max-width:1200px; width:100%; margin:0 auto; padding:2rem 1.5rem; }
    .page { background:#ffffff; border-radius:28px; padding:2.5rem 2.2rem; box-shadow:0 20px 30px -10px rgba(8,40,80,0.25); border:1px solid rgba(42,92,170,0.1); }
    .page h2 { font-family:Georgia,serif; font-weight:700; text-transform:uppercase; font-size:2.2rem; margin-bottom:1.5rem; display:flex; align-items:center; gap:12px; color:#0a2647; border-left:8px solid #3b82f6; padding-left:1.2rem; }
    .page h2 i { color:#3b82f6; font-size:2rem; }
    
    /* About Section */
    .about-section { display:flex; flex-direction:column; gap:1.8rem; }
    .about-feature { display:flex; gap:1.5rem; align-items:center; background:#ecf3ff; padding:1.2rem 1.8rem; border-radius:18px; border:1px solid #b9d4fd; }
    .about-feature i { font-size:2.2rem; min-width:60px; color:#1e4a8b; }
    .about-feature h3 { font-family:Georgia,serif; text-transform:uppercase; color:#0d3d75; margin-bottom:0.5rem; }
    
    /* Footer */
    footer { text-align:center; padding:1.5rem; color:#2f4d7a; background:white; border-top:1px solid #b5cef0; }
    
    /* Login/Register buttons for non-logged in users */
    .auth-buttons {
      display: flex;
      gap: 1rem;
    }
    .auth-btn {
      background: transparent;
      color: white;
      border: 1px solid white;
      padding: 0.5rem 1.5rem;
      border-radius: 50px;
      text-decoration: none;
      font-weight: 500;
    }
    .auth-btn:hover {
      background: white;
      color: #0a2647;
    }
  </style>
</head>
<body>
  <nav class="navbar">
    <div class="logo">
      <i class="fas fa-calculator"></i>
      <span>EXPENSE TRACKER</span>
    </div>
    
    <?php if ($is_logged_in): ?>
      <!-- Navigation for logged-in users -->
      <ul class="nav-links">
        <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
        <li><a href="profile.php"><i class="fas fa-user-circle"></i> Profile</a></li>
        <li><a href="categories.php"><i class="fas fa-tags"></i> Categories</a></li>
        <li><a href="graph.php"><i class="fas fa-chart-line"></i> Graph</a></li>
        <li><a href="about.php"><i class="fas fa-users"></i> About Us</a></li>
        <li><a href="feedback.php"><i class="fas fa-star"></i> Feedback</a></li>
        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
      </ul>
    <?php else: ?>
      <!-- Navigation for guests -->
      <ul class="nav-links">
        <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
        <li><a href="about.php"><i class="fas fa-users"></i> About Us</a></li>
        <li><a href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a></li>
        <li><a href="register.php"><i class="fas fa-user-plus"></i> Register</a></li>
      </ul>
    <?php endif; ?>
  </nav>
  
  <div class="page-container">
    <section class="page">
      <h2><i class="fas fa-smile"></i> ABOUT US</h2>
      
      <div class="about-section">
        <p style="font-size:1.2rem; color:#153e6f;">
          We're a tiny team on a mission to make expense tracking 
          <strong>simple, friendly & insightful</strong>. No spreadsheets — just clarity.
        </p>
        
        <div class="about-feature">
          <i class="fas fa-bullseye"></i>
          <div>
            <h3>OUR GOAL</h3>
            <p style="color:#1d4b85;">
              Help you understand where your money goes without judgement. Over 10k users trust us.
            </p>
          </div>
        </div>
        
        <div class="about-feature">
          <i class="fas fa-heart"></i>
          <div>
            <h3>WHY WE BUILT THIS</h3>
            <p style="color:#1d4b85;">
              Because we realized budgeting apps felt like homework. We built expense tracker 
              to feel like a friendly finance pal.
            </p>
          </div>
        </div>
        
        <div class="about-feature">
          <i class="fas fa-hand-sparkles"></i>
          <div>
            <h3>MEET THE FOUNDER</h3>
            <p style="color:#1d4b85;">
              Alex — once a serial overspender, now a frugal enthusiast. 
              "If I can do it, anyone can".
            </p>
          </div>
        </div>
      </div>
    </section>
  </div>
  
  <footer>
    <i class="fas fa-calculator" style="color:#0a2647;"></i> 
    EXPENSE TRACKER · 2025 · ₹ INR
    <?php if ($is_logged_in): ?>
      <br><small>You are logged in</small>
    <?php else: ?>
      <br><small><a href="login.php" style="color:#2f4d7a;">Login</a> to track your expenses</small>
    <?php endif; ?>
  </footer>
</body>
</html>
