<?php
// categories.php - Manage categories and add expenses
require_once 'config.php';
requireLogin();

$user_id = $_SESSION['user_id'];
$message = '';
$message_type = '';

// Handle adding new expense
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_expense'])) {
    $amount = floatval($_POST['amount']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $expense_date = mysqli_real_escape_string($conn, $_POST['expense_date']);
    
    $insert_query = "INSERT INTO expenses (user_id, amount, category, description, expense_date) VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $insert_query);
    mysqli_stmt_bind_param($stmt, "idsss", $user_id, $amount, $category, $description, $expense_date);
    
    if (mysqli_stmt_execute($stmt)) {
        $message = "Expense added successfully!";
        $message_type = 'success';
    } else {
        $message = "Error adding expense";
        $message_type = 'error';
    }
}

// Handle adding new category
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_category'])) {
    $category_name = mysqli_real_escape_string($conn, $_POST['category_name']);
    
    $check_query = "SELECT id FROM categories WHERE user_id = ? AND category_name = ?";
    $check_stmt = mysqli_prepare($conn, $check_query);
    mysqli_stmt_bind_param($check_stmt, "is", $user_id, $category_name);
    mysqli_stmt_execute($check_stmt);
    mysqli_stmt_store_result($check_stmt);
    
    if (mysqli_stmt_num_rows($check_stmt) == 0) {
        $insert_query = "INSERT INTO categories (user_id, category_name) VALUES (?, ?)";
        $insert_stmt = mysqli_prepare($conn, $insert_query);
        mysqli_stmt_bind_param($insert_stmt, "is", $user_id, $category_name);
        
        if (mysqli_stmt_execute($insert_stmt)) {
            $message = "Category added successfully!";
            $message_type = 'success';
        } else {
            $message = "Error adding category";
            $message_type = 'error';
        }
    } else {
        $message = "Category already exists";
        $message_type = 'error';
    }
}

// Get user's categories
$cat_query = "SELECT * FROM categories WHERE user_id = ? ORDER BY category_name";
$cat_stmt = mysqli_prepare($conn, $cat_query);
mysqli_stmt_bind_param($cat_stmt, "i", $user_id);
mysqli_stmt_execute($cat_stmt);
$categories = mysqli_stmt_get_result($cat_stmt);

// Get recent expenses
$expense_query = "SELECT * FROM expenses WHERE user_id = ? ORDER BY expense_date DESC LIMIT 10";
$expense_stmt = mysqli_prepare($conn, $expense_query);
mysqli_stmt_bind_param($expense_stmt, "i", $user_id);
mysqli_stmt_execute($expense_stmt);
$expenses = mysqli_stmt_get_result($expense_stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EXPENSE TRACKER · CATEGORIES</title>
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
    
    .categories-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 1rem;
      margin: 2rem 0;
    }
    .category-card {
      background: #f1f7ff;
      border-radius: 15px;
      padding: 1.2rem;
      border: 1px solid #b8d2fc;
      display: flex;
      align-items: center;
      gap: 1rem;
    }
    .category-card i {
      font-size: 1.5rem;
      color: #3b82f6;
    }
    .category-card span {
      font-size: 1.1rem;
      font-weight: 500;
    }
    
    .add-section {
      background: #f1f7ff;
      border-radius: 28px;
      padding: 2rem;
      margin: 2rem 0;
      border: 1px solid #b8d2fc;
    }
    .form-group {
      margin-bottom: 1rem;
    }
    .form-group label {
      display: block;
      margin-bottom: 0.5rem;
      font-weight: 500;
      color: #0a2647;
    }
    .form-group input, .form-group select, .form-group textarea {
      width: 100%;
      padding: 0.8rem;
      border: 2px solid #bed5f5;
      border-radius: 10px;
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
      padding: 0.8rem 1.5rem;
      border-radius: 10px;
      font-size: 1rem;
      font-weight: 500;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }
    .btn:hover { background: #1e3a6b; }
    
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 2rem;
    }
    th, td {
      padding: 1rem;
      text-align: left;
      border-bottom: 1px solid #e2e8f0;
    }
    th {
      background: #f1f7ff;
      color: #0a2647;
      font-weight: 600;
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
      <h2><i class="fas fa-list"></i> EXPENSE CATEGORIES</h2>
      <p style="margin-bottom:0.5rem; color:#1d4b85;">Manage your categories and add expenses</p>
      
      <?php if ($message): ?>
        <div class="message <?php echo $message_type; ?>"><?php echo $message; ?></div>
      <?php endif; ?>
      
      <!-- Add Expense Form -->
      <div class="add-section">
        <h3 style="margin-bottom:1rem;"><i class="fas fa-plus-circle"></i> Add New Expense</h3>
        <form method="POST" action="">
          <div class="form-group">
            <label>Amount (₹)</label>
            <input type="number" step="0.01" name="amount" required>
          </div>
          <div class="form-group">
            <label>Category</label>
            <select name="category" required>
              <option value="">Select Category</option>
              <?php 
              mysqli_data_seek($categories, 0);
              while($cat = mysqli_fetch_assoc($categories)): 
              ?>
                <option value="<?php echo htmlspecialchars($cat['category_name']); ?>">
                  <?php echo htmlspecialchars($cat['category_name']); ?>
                </option>
              <?php endwhile; ?>
            </select>
          </div>
          <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="2" required></textarea>
          </div>
          <div class="form-group">
            <label>Date</label>
            <input type="date" name="expense_date" value="<?php echo date('Y-m-d'); ?>" required>
          </div>
          <button type="submit" name="add_expense" class="btn"><i class="fas fa-save"></i> Save Expense</button>
        </form>
      </div>
      
      <!-- Add Category Form -->
      <div class="add-section">
        <h3 style="margin-bottom:1rem;"><i class="fas fa-folder-plus"></i> Add New Category</h3>
        <form method="POST" action="">
          <div class="form-group">
            <label>Category Name</label>
            <input type="text" name="category_name" required placeholder="e.g., Groceries, Travel, etc.">
          </div>
          <button type="submit" name="add_category" class="btn"><i class="fas fa-plus"></i> Add Category</button>
        </form>
      </div>
      
      <!-- Categories List -->
      <h3 style="margin:2rem 0 1rem;">Your Categories</h3>
      <div class="categories-grid">
        <?php 
        mysqli_data_seek($categories, 0);
        while($cat = mysqli_fetch_assoc($categories)): 
        ?>
          <div class="category-card">
            <i class="fas fa-tag"></i>
            <span><?php echo htmlspecialchars($cat['category_name']); ?></span>
          </div>
        <?php endwhile; ?>
      </div>
      
      <!-- Recent Expenses -->
      <h3 style="margin:2rem 0 1rem;">Recent Expenses</h3>
      <table>
        <thead>
          <tr>
            <th>Date</th>
            <th>Category</th>
            <th>Description</th>
            <th>Amount</th>
          </tr>
        </thead>
        <tbody>
          <?php if (mysqli_num_rows($expenses) > 0): ?>
            <?php while($expense = mysqli_fetch_assoc($expenses)): ?>
            <tr>
              <td><?php echo date('d M Y', strtotime($expense['expense_date'])); ?></td>
              <td><?php echo htmlspecialchars($expense['category']); ?></td>
              <td><?php echo htmlspecialchars($expense['description']); ?></td>
              <td><strong>₹<?php echo number_format($expense['amount'], 2); ?></strong></td>
            </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="4" style="text-align:center; padding:2rem;">No expenses yet</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </section>
  </div>
  
  <footer><i class="fas fa-calculator" style="color:#0a2647;"></i> EXPENSE TRACKER · 2025 · ₹ INR</footer>
</body>
</html>