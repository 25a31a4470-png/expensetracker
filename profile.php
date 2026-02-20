 <?php
// profile.php - Fixed version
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

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']); // Changed to fullname
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $default_payment = mysqli_real_escape_string($conn, $_POST['default_payment']);
    
    $update_query = "UPDATE users SET fullname = '$fullname', phone = '$phone', location = '$location', default_payment = '$default_payment' WHERE id = $user_id";
    
    if (mysqli_query($conn, $update_query)) {
        $_SESSION['user_name'] = $fullname;
        $message = "Profile updated successfully!";
        $message_type = 'success';
    } else {
        $message = "Error updating profile: " . mysqli_error($conn);
        $message_type = 'error';
    }
}

// Get current user data
$query = "SELECT * FROM users WHERE id = $user_id";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EXPENSE TRACKER · PROFILE</title>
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
    
    /* Messages */
    .message { padding:1rem; border-radius:10px; margin-bottom:1.5rem; }
    .message.success { background:#c6f6d5; color:#22543d; border-left:4px solid #48bb78; }
    .message.error { background:#fed7d7; color:#742a2a; border-left:4px solid #f56565; }
    
    /* Profile View */
    .profile-details { background:#f1f7ff; border-radius:28px; padding:2rem; border:1px solid #b8d2fc; margin-top:1rem; }
    .profile-row { display:flex; align-items:center; gap:1.5rem; padding:1.2rem 0; border-bottom:1px solid #c7dfff; }
    .profile-row:last-child { border-bottom:none; }
    .profile-label { font-weight:600; min-width:140px; color:#0a2647; font-size:1.1rem; }
    .profile-value { color:#1e4a8b; font-size:1.1rem; }
    
    /* Profile Edit */
    .profile-edit-form { background:#f1f7ff; border-radius:28px; padding:2rem; border:1px solid #b8d2fc; margin-top:1rem; }
    .form-group { margin-bottom:1.5rem; }
    .form-group label { display:block; margin-bottom:0.5rem; color:#0a2647; font-weight:600; }
    .form-group input { width:100%; padding:0.9rem 1.2rem; border:2px solid #bed5f5; border-radius:24px; font-size:1rem; background:white; }
    .form-group input:focus { outline:none; border-color:#3b82f6; }
    
    .btn { background:#0a2647; color:white; border:none; padding:0.9rem 2.2rem; border-radius:40px; font-size:1rem; font-weight:500; cursor:pointer; display:inline-flex; align-items:center; gap:8px; transition:0.2s; }
    .btn i { color:#9ac0ff; }
    .btn:hover { background:#1e3a6b; }
    .btn-secondary { background:#4a5568; }
    .btn-secondary:hover { background:#2d3748; }
    .btn-danger { background:#c53030; }
    .btn-danger:hover { background:#9b2c2c; }
    .button-group { display:flex; gap:1rem; margin-top:2rem; flex-wrap:wrap; }
    
    footer { text-align:center; padding:1.5rem; color:#2f4d7a; background:white; border-top:1px solid #b5cef0; }
    
    /* Hide/show modes */
    .edit-mode { display:none; }
    .view-mode { display:block; }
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
      <h2><i class="fas fa-user-circle"></i> PROFILE DETAILS</h2>
      <p style="color:#1d4b85; margin-bottom:1.5rem;">Your personal information and account settings.</p>
      
      <?php if ($message): ?>
        <div class="message <?php echo $message_type; ?>">
          <?php echo $message; ?>
        </div>
      <?php endif; ?>
      
      <!-- VIEW MODE -->
      <div id="viewMode" class="view-mode">
        <div class="profile-details">
          <div class="profile-row">
            <span class="profile-label"><i class="fas fa-user"></i> FULL NAME</span>
            <span class="profile-value"><?php echo htmlspecialchars($user['fullname']); ?></span> <!-- Changed to fullname -->
          </div>
          <div class="profile-row">
            <span class="profile-label"><i class="fas fa-envelope"></i> EMAIL</span>
            <span class="profile-value"><?php echo htmlspecialchars($user['email']); ?></span>
          </div>
          <div class="profile-row">
            <span class="profile-label"><i class="fas fa-phone"></i> PHONE</span>
            <span class="profile-value"><?php echo htmlspecialchars($user['phone'] ?: 'Not provided'); ?></span>
          </div>
          <div class="profile-row">
            <span class="profile-label"><i class="fas fa-map-marker-alt"></i> LOCATION</span>
            <span class="profile-value"><?php echo htmlspecialchars($user['location'] ?: 'Not provided'); ?></span>
          </div>
          <div class="profile-row">
            <span class="profile-label"><i class="fas fa-calendar"></i> MEMBER SINCE</span>
            <span class="profile-value"><?php echo date('F Y', strtotime($user['created_at'])); ?></span>
          </div>
          <div class="profile-row">
            <span class="profile-label"><i class="fas fa-credit-card"></i> DEFAULT PAYMENT</span>
            <span class="profile-value"><?php echo htmlspecialchars($user['default_payment'] ?: 'Not set'); ?></span>
          </div>
        </div>
        <div class="button-group">
          <button class="btn" onclick="showEditMode()"><i class="fas fa-edit"></i> EDIT PROFILE</button>
          <a href="logout.php" class="btn btn-danger"><i class="fas fa-sign-out-alt"></i> LOGOUT</a>
        </div>
      </div>
      
      <!-- EDIT MODE -->
      <div id="editMode" class="edit-mode">
        <form method="POST" action="profile.php" class="profile-edit-form">
          <div class="form-group">
            <label><i class="fas fa-user"></i> Full Name</label>
            <input type="text" name="fullname" value="<?php echo htmlspecialchars($user['fullname']); ?>" required> <!-- Changed to fullname -->
          </div>
          
          <div class="form-group">
            <label><i class="fas fa-envelope"></i> Email (cannot be changed)</label>
            <input type="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
          </div>
          
          <div class="form-group">
            <label><i class="fas fa-phone"></i> Phone Number</label>
            <input type="text" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
          </div>
          
          <div class="form-group">
            <label><i class="fas fa-map-marker-alt"></i> Location</label>
            <input type="text" name="location" value="<?php echo htmlspecialchars($user['location'] ?? ''); ?>">
          </div>
          
          <div class="form-group">
            <label><i class="fas fa-credit-card"></i> Default Payment Method</label>
            <input type="text" name="default_payment" value="<?php echo htmlspecialchars($user['default_payment'] ?? ''); ?>" placeholder="e.g., HDFC Bank ****1234">
          </div>
          
          <div class="button-group">
            <button type="submit" name="update_profile" class="btn"><i class="fas fa-save"></i> SAVE CHANGES</button>
            <button type="button" class="btn btn-secondary" onclick="showViewMode()"><i class="fas fa-times"></i> CANCEL</button>
          </div>
        </form>
      </div>
      
    </section>
  </div>
  
  <footer>
    <i class="fas fa-calculator" style="color:#0a2647;"></i> EXPENSE TRACKER · 2025 · ₹ INR
    <br><small>Logged in as: <?php echo htmlspecialchars($user['email']); ?></small>
  </footer>
  
  <script>
    function showEditMode() {
      document.getElementById('viewMode').style.display = 'none';
      document.getElementById('editMode').style.display = 'block';
    }
    
    function showViewMode() {
      document.getElementById('viewMode').style.display = 'block';
      document.getElementById('editMode').style.display = 'none';
    }
  </script>
</body>
</html>