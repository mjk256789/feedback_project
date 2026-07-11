<?php
// Start session to check if admin is logged in
session_start();

// Check if user is logged in as administrator
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Include database connection file
include 'db_connect.php';

// Handle feedback status update
if (isset($_POST['update_status'])) {
    $feedback_id = intval($_POST['feedback_id']);
    $new_status = mysqli_real_escape_string($conn, $_POST['status']);
    
    $update_query = "UPDATE feedback SET status = '$new_status' WHERE feedback_id = $feedback_id";
    mysqli_query($conn, $update_query);
}

// Handle admin response
if (isset($_POST['submit_response'])) {
    $feedback_id = intval($_POST['feedback_id']);
    $admin_response = mysqli_real_escape_string($conn, $_POST['admin_response']);
    
    $response_query = "UPDATE feedback 
                       SET admin_response = '$admin_response', 
                           response_date = NOW(), 
                           status = 'responded' 
                       WHERE feedback_id = $feedback_id";
    mysqli_query($conn, $response_query);
}

// Handle delete feedback
if (isset($_GET['delete'])) {
    $feedback_id = intval($_GET['delete']);
    $delete_query = "DELETE FROM feedback WHERE feedback_id = $feedback_id";
    mysqli_query($conn, $delete_query);
    header("Location: admin_dashboard.php");
    exit();
}

// Get statistics
$total_feedback_query = "SELECT COUNT(*) as total FROM feedback";
$total_feedback_result = mysqli_query($conn, $total_feedback_query);
$total_feedback = mysqli_fetch_assoc($total_feedback_result)['total'];

$pending_query = "SELECT COUNT(*) as total FROM feedback WHERE status = 'pending'";
$pending_result = mysqli_query($conn, $pending_query);
$pending_count = mysqli_fetch_assoc($pending_result)['total'];

$avg_rating_query = "SELECT AVG(rating) as avg_rating FROM feedback";
$avg_rating_result = mysqli_query($conn, $avg_rating_query);
$avg_rating = round(mysqli_fetch_assoc($avg_rating_result)['avg_rating'], 2);

$total_customers_query = "SELECT COUNT(*) as total FROM customers";
$total_customers_result = mysqli_query($conn, $total_customers_query);
$total_customers = mysqli_fetch_assoc($total_customers_result)['total'];

// Get all feedback with customer details
$feedback_query = "SELECT f.*, c.customer_name, c.email, c.phone 
                   FROM feedback f 
                   INNER JOIN customers c ON f.customer_id = c.customer_id 
                   ORDER BY f.date_submitted DESC";
$feedback_result = mysqli_query($conn, $feedback_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Feedback System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }

        /* Header */
        .header {
            background-color: #333;
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            font-size: 24px;
        }

        .header-right {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .header-right a {
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            background-color: #667eea;
            border-radius: 5px;
            transition: all 0.3s;
        }

        .header-right a:hover {
            background-color: #5568d3;
        }

        /* Container */
        .container {
            max-width: 1400px;
            margin: 30px auto;
            padding: 0 20px;
        }

        /* Statistics Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background-color: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            text-align: center;
        }

        .stat-card h3 {
            font-size: 36px;
            margin-bottom: 10px;
            color: #667eea;
        }

        .stat-card p {
            color: #666;
            font-size: 16px;
        }

        /* Feedback Table Section */
        .feedback-section {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .feedback-section h2 {
            margin-bottom: 20px;
            color: #333;
            border-bottom: 3px solid #667eea;
            padding-bottom: 10px;
        }

        /* Feedback Card Layout */
        .feedback-card {
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .feedback-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 15px;
        }

        .customer-info h4 {
            color: #333;
            margin-bottom: 5px;
        }

        .customer-info p {
            color: #666;
            font-size: 14px;
            margin: 2px 0;
        }

        .feedback-meta {
            text-align: right;
        }

        .rating {
            font-size: 18px;
            color: #ff9800;
            margin-bottom: 5px;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            margin-top: 5px;
        }

        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }

        .status-responded {
            background-color: #d4edda;
            color: #155724;
        }

        .status-resolved {
            background-color: #d1ecf1;
            color: #0c5460;
        }

        .feedback-type {
            display: inline-block;
            padding: 3px 10px;
            background-color: #e7f3ff;
            color: #0066cc;
            border-radius: 3px;
            font-size: 12px;
            margin-bottom: 5px;
        }

        .feedback-message {
            background-color: white;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
            border-left: 3px solid #667eea;
        }

        .admin-response-box {
            background-color: #e8f5e9;
            padding: 15px;
            border-radius: 5px;
            margin-top: 15px;
            border-left: 3px solid #4caf50;
        }

        .admin-response-box h5 {
            color: #2e7d32;
            margin-bottom: 8px;
        }

        /* Response Form */
        .response-form {
            margin-top: 15px;
        }

        .response-form textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            resize: vertical;
            min-height: 80px;
            font-family: Arial, sans-serif;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
            margin-top: 15px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s;
        }

        .btn-primary {
            background-color: #667eea;
            color: white;
        }

        .btn-primary:hover {
            background-color: #5568d3;
        }

        .btn-success {
            background-color: #28a745;
            color: white;
        }

        .btn-success:hover {
            background-color: #218838;
        }

        .btn-danger {
            background-color: #dc3545;
            color: white;
        }

        .btn-danger:hover {
            background-color: #c82333;
        }

        .btn-warning {
            background-color: #ffc107;
            color: #333;
        }

        .btn-warning:hover {
            background-color: #e0a800;
        }

        select {
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .toggle-response {
            background-color: #007bff;
            color: white;
        }

        .toggle-response:hover {
            background-color: #0056b3;
        }

        .response-form-container {
            display: none;
            margin-top: 15px;
            padding: 15px;
            background-color: #f0f8ff;
            border-radius: 5px;
        }

        @media (max-width: 768px) {
            .feedback-header {
                flex-direction: column;
            }

            .feedback-meta {
                text-align: left;
                margin-top: 10px;
            }

            .action-buttons {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
        }
    </style>

    <script>
        function toggleResponse(feedbackId) {
            var form = document.getElementById('response-form-' + feedbackId);
            if (form.style.display === 'none' || form.style.display === '') {
                form.style.display = 'block';
            } else {
                form.style.display = 'none';
            }
        }

        function confirmDelete(feedbackId) {
            if (confirm('Are you sure you want to delete this feedback? This action cannot be undone.')) {
                window.location.href = 'admin_dashboard.php?delete=' + feedbackId;
            }
        }
    </script>
</head>
<body>

    <!-- Header -->
    <div class="header">
        <h1>📊 Admin Dashboard</h1>
        <div class="header-right">
            <span>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
            <a href="reports.php">📈 Reports</a>
            <a href="logout.php">🚪 Logout</a>
        </div>
    </div>

    <!-- Main Container -->
    <div class="container">

        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <h3><?php echo $total_feedback; ?></h3>
                <p>Total Feedback</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $pending_count; ?></h3>
                <p>Pending Reviews</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $avg_rating; ?>/5</h3>
                <p>Average Rating</p>
            </div>
            <div class="stat-card">
                <h3><?php echo $total_customers; ?></h3>
                <p>Total Customers</p>
            </div>
        </div>

        <!-- Feedback Section -->
        <div class="feedback-section">
            <h2>Customer Feedback Management</h2>

            <?php if (mysqli_num_rows($feedback_result) > 0): ?>
                <?php while ($feedback = mysqli_fetch_assoc($feedback_result)): ?>
                    <div class="feedback-card">
                        
                        <!-- Feedback Header -->
                        <div class="feedback-header">
                            <div class="customer-info">
                                <h4><?php echo htmlspecialchars($feedback['customer_name']); ?></h4>
                                <p>📧 <?php echo htmlspecialchars($feedback['email']); ?></p>
                                <?php if ($feedback['phone']): ?>
                                    <p>📱 <?php echo htmlspecialchars($feedback['phone']); ?></p>
                                <?php endif; ?>
                            </div>
                            <div class="feedback-meta">
                                <div class="rating">
                                    <?php 
                                    for ($i = 0; $i < $feedback['rating']; $i++) {
                                        echo "⭐";
                                    }
                                    echo " (" . $feedback['rating'] . "/5)";
                                    ?>
                                </div>
                                <span class="feedback-type"><?php echo strtoupper($feedback['feedback_type']); ?></span>
                                <br>
                                <span class="status-badge status-<?php echo $feedback['status']; ?>">
                                    <?php echo strtoupper($feedback['status']); ?>
                                </span>
                                <p style="font-size: 12px; color: #999; margin-top: 5px;">
                                    <?php echo date('M d, Y H:i', strtotime($feedback['date_submitted'])); ?>
                                </p>
                            </div>
                        </div>

                        <!-- Feedback Message -->
                        <div class="feedback-message">
                            <strong>Customer Feedback:</strong>
                            <p><?php echo nl2br(htmlspecialchars($feedback['review_message'])); ?></p>
                        </div>

                        <!-- Admin Response (if exists) -->
                        <?php if ($feedback['admin_response']): ?>
                            <div class="admin-response-box">
                                <h5>✅ Admin Response:</h5>
                                <p><?php echo nl2br(htmlspecialchars($feedback['admin_response'])); ?></p>
                                <p style="font-size: 12px; color: #666; margin-top: 8px;">
                                    Responded on: <?php echo date('M d, Y H:i', strtotime($feedback['response_date'])); ?>
                                </p>
                            </div>
                        <?php endif; ?>

                        <!-- Action Buttons -->
                        <div class="action-buttons">
                            
                            <!-- Update Status Form -->
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="feedback_id" value="<?php echo $feedback['feedback_id']; ?>">
                                <select name="status" required>
                                    <option value="">Change Status</option>
                                    <option value="pending" <?php echo ($feedback['status'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
                                    <option value="responded" <?php echo ($feedback['status'] == 'responded') ? 'selected' : ''; ?>>Responded</option>
                                    <option value="resolved" <?php echo ($feedback['status'] == 'resolved') ? 'selected' : ''; ?>>Resolved</option>
                                </select>
                                <button type="submit" name="update_status" class="btn btn-warning">Update</button>
                            </form>

                            <!-- Toggle Response Form Button -->
                            <button type="button" class="btn toggle-response" onclick="toggleResponse(<?php echo $feedback['feedback_id']; ?>)">
                                📝 Respond
                            </button>

                            <!-- Delete Button -->
                            <button type="button" class="btn btn-danger" onclick="confirmDelete(<?php echo $feedback['feedback_id']; ?>)">
                                🗑️ Delete
                            </button>
                        </div>

                        <!-- Response Form (Hidden by default) -->
                        <div id="response-form-<?php echo $feedback['feedback_id']; ?>" class="response-form-container">
                            <form method="POST">
                                <input type="hidden" name="feedback_id" value="<?php echo $feedback['feedback_id']; ?>">
                                <label><strong>Write Your Response:</strong></label>
                                <textarea name="admin_response" required placeholder="Enter your response to the customer..."><?php echo htmlspecialchars($feedback['admin_response']); ?></textarea>
                                <button type="submit" name="submit_response" class="btn btn-success" style="margin-top: 10px;">
                                    ✉️ Send Response
                                </button>
                            </form>
                        </div>

                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="text-align: center; padding: 40px; color: #999;">No feedback available yet.</p>
            <?php endif; ?>

        </div>

    </div>

</body>
</html>

<?php mysqli_close($conn); ?>
