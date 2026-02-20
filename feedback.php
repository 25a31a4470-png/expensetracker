<?php
// feedback.php - Feedback page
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
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = '';
$message_type = '';

// Get user data
$query = "SELECT * FROM users WHERE id = $user_id";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

// Handle feedback submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $rating = mysqli_real_escape_string($conn, $_POST['rating']);
    $comment = mysqli_real_escape_string($conn, $_POST['comment']);
    
    // Create table if not exists
    $create_table = "CREATE TABLE IF NOT EXISTS feedback (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        name VARCHAR(100),
        email VARCHAR(100),
        rating VARCHAR(20),
        message TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    mysqli_query($conn, $create_table);
    
    // Insert feedback
    $insert_query = "INSERT INTO feedback (user_id, name, email, rating, message) 
                     VALUES ('$user_id', '$name', '$email', '$rating', '$comment')";
    
    if (mysqli_query($conn, $insert_query)) {
        $message = "Thank you for your feedback!";
        $message_type = 'success';
    } else {
        $message = "Error: " . mysqli_error($conn);
        $message_type = 'error';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EXPENSE TRACKER · FEEDBACK</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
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
    
    .message { padding:1rem; border-radius:10px; margin-bottom:1.5rem; }
    .message.success { background:#c6f6d5; color:#22543d; border-left:4px solid #48bb78; }
    .message.error { background:#fed7d7; color:#742a2a; border-left:4px solid #f56565; }
    
    .feedback-form {
      max-width: 600px;
      margin: 0 auto;
      background: #f1f7ff;
      padding: 2rem;
      border-radius: 28px;
      border: 1px solid #b8d2fc;
    }
    .form-group {
      margin-bottom: 1.5rem;
    }
    .form-group label {
      display: block;
      margin-bottom: 0.5rem;
      color: #0a2647;
      font-weight: 500;
    }
    .form-group input, .form-group select, .form-group textarea {
      width: 100%;
      padding: 0.8rem 1rem;
      border: 2px solid #bed5f5;
      border-radius: 12px;
      font-size: 1rem;
    }
    .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
      outline: none;
      border-color: #3b82f6;
    }
    .btn {
      background: #0a2647;
      color: white;
      border: none;
      padding: 0.9rem 2rem;
      border-radius: 12px;
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      width: 100%;
      justify-content: center;
    }
    .btn:hover { background: #1e3a6b; }
    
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
      <li><a href="about.php"><i class="fas fa-users"></i> About Us</a></li>
      <li><a href="feedback.php"><i class="fas fa-star"></i> Feedback</a></li>
      <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
  </nav>
  
  <div class="page-container">
    <section class="page">
      <h2><i class="fas fa-message"></i> FEEDBACK</h2>
      <p style="color:#1d4b85; margin-bottom:1.5rem;">Help us improve — we read every single comment 💬</p>
      
      <?php if ($message): ?>
        <div class="message <?php echo $message_type; ?>"><?php echo $message; ?></div>
      <?php endif; ?>
      
      <div class="feedback-form">
        <form method="POST" action="feedback.php">
          <div class="form-group">
            <label><i class="far fa-user"></i> Your Name</label>
            <input type="text" name="name" value="<?php echo isset($user['fullname']) ? htmlspecialchars($user['fullname']) : ''; ?>" required>
          </div>
          
          <div class="form-group">
            <label><i class="far fa-envelope"></i> Email Address</label>
            <input type="email" name="email" value="<?php echo isset($user['email']) ? htmlspecialchars($user['email']) : ''; ?>" required>
          </div>
          
          <div class="form-group">
            <label>How would you rate us?</label>
            <select name="rating" required>
              <option value="5">⭐ ⭐ ⭐ ⭐ ⭐ Excellent</option>
              <option value="4">⭐ ⭐ ⭐ ⭐ Good</option>
              <option value="3">⭐ ⭐ ⭐ Okay</option>
              <option value="2">⭐ ⭐ Could be better</option>
              <option value="1">⭐ Meh</option>
            </select>
          </div>
          
          <div class="form-group">
            <label>Your Feedback / Suggestion</label>
            <textarea name="comment" rows="4" required placeholder="Tell us what you think..."></textarea>
          </div>
          
          <button type="submit" class="btn"><i class="fas fa-paper-plane"></i> Send Feedback</button>
        </form>
      </div>
    </section>
  </div>
  
  <footer><i class="fas fa-calculator" style="color:#0a2647;"></i> EXPENSE TRACKER · 2025 · ₹ INR</footer>
</body>
</html>