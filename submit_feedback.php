<!--
/**
 * FEEDBACK SUBMISSION PAGE
 * 
 * Description: Main page where customers submit their feedback, reviews, and ratings
 * Author: Mr. MUNTU JOTHAM JUNIOR
 * Registration: 2023/ITB/DAY/0867
 * Institution: Uganda Institute of Information and Communications Technology
 * Date: 10th July 2026
 * 
 * Purpose:
 * - Allow customers to submit feedback with or without registration
 * - Collect ratings (1-5 stars)
 * - Categorize feedback (Review, Complaint, Suggestion, Praise)
 * - Store feedback in database linked to customer
 * 
 * Features:
 * - Works for both registered and non-registered customers
 * - Auto-creates customer record if email doesn't exist
 * - Star rating system (1-5)
 * - Feedback type selection
 * - Input validation
 * - Success/error message display
 * 
 * Database Tables Used:
 * - customers (SELECT to check existing, INSERT if new)
 * - feedback (INSERT new feedback records)
 * 
 * Security Features:
 * - Input sanitization with mysqli_real_escape_string()
 * - Email format validation
 * - Required field checking
 * - Rating range validation (1-5)
 */
-->
<?php
// ==========================================
// SESSION MANAGEMENT
// ==========================================
// Start session for potential user tracking
session_start();

// ==========================================
// DATABASE CONNECTION
// ==========================================
// Include database connection file
include 'db_connect.php';

// ==========================================
// INITIALIZE VARIABLES
// ==========================================
$success_message = "";
$error_message = "";

// ==========================================
// PROCESS FEEDBACK SUBMISSION
// ==========================================
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Get form data
    $customer_name = mysqli_real_escape_string($conn, trim($_POST['customer_name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $phone = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $review_message = mysqli_real_escape_string($conn, trim($_POST['review_message']));
    $rating = intval($_POST['rating']);
    $feedback_type = mysqli_real_escape_string($conn, $_POST['feedback_type']);
    
    // Validation
    $errors = [];
    
    if (empty($customer_name)) {
        $errors[] = "Name is required";
    }
    
    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }
    
    if (empty($review_message)) {
        $errors[] = "Feedback message is required";
    }
    
    if ($rating < 1 || $rating > 5) {
        $errors[] = "Please select a valid rating";
    }
    
    // If no errors, process the feedback
    if (empty($errors)) {
        
        // Check if customer exists by email
        $check_customer_query = "SELECT customer_id FROM customers WHERE email = '$email'";
        $customer_result = mysqli_query($conn, $check_customer_query);
        
        if (mysqli_num_rows($customer_result) > 0) {
            // Customer exists, get their ID
            $customer_row = mysqli_fetch_assoc($customer_result);
            $customer_id = $customer_row['customer_id'];
        } else {
            // Customer doesn't exist, create a new record with temporary password
            $temp_password = password_hash('password123', PASSWORD_DEFAULT);
            $insert_customer = "INSERT INTO customers (customer_name, email, phone, password) 
                               VALUES ('$customer_name', '$email', '$phone', '$temp_password')";
            
            if (mysqli_query($conn, $insert_customer)) {
                $customer_id = mysqli_insert_id($conn);
            } else {
                $errors[] = "Failed to process customer information";
            }
        }
        
        // Insert feedback if customer_id is available
        if (!empty($customer_id)) {
            $insert_feedback = "INSERT INTO feedback (customer_id, review_message, rating, feedback_type) 
                               VALUES ($customer_id, '$review_message', $rating, '$feedback_type')";
            
            if (mysqli_query($conn, $insert_feedback)) {
                $success_message = "Thank you! Your feedback has been submitted successfully. We appreciate your input!";
                
                // Clear form by redirecting
                header("refresh:3;url=submit_feedback.php");
            } else {
                $error_message = "Failed to submit feedback. Please try again.";
            }
        }
    } else {
        $error_message = implode("<br>", $errors);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Feedback - Customer Feedback System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 700px;
            margin: 40px auto;
            background-color: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-weight: bold;
        }

        input[type="text"],
        input[type="email"],
        input[type="tel"],
        textarea,
        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            font-family: Arial, sans-serif;
        }

        textarea {
            resize: vertical;
            min-height: 120px;
        }

        input:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: #667eea;
        }

        .rating-group {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .rating-option {
            flex: 1;
            min-width: 60px;
        }

        .rating-option input[type="radio"] {
            display: none;
        }

        .rating-option label {
            display: block;
            padding: 12px;
            text-align: center;
            background-color: #f0f0f0;
            border: 2px solid #ddd;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .rating-option input[type="radio"]:checked + label {
            background-color: #667eea;
            color: white;
            border-color: #667eea;
        }

        .rating-option label:hover {
            background-color: #e0e0e0;
        }

        .submit-btn {
            width: 100%;
            padding: 15px;
            background-color: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            font-weight: bold;
            margin-top: 10px;
        }

        .submit-btn:hover {
            background-color: #5568d3;
        }

        .success {
            background-color: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
            border: 1px solid #c3e6cb;
        }

        .error {
            background-color: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #f5c6cb;
        }

        .links {
            text-align: center;
            margin-top: 20px;
            color: #666;
        }

        .links a {
            color: #667eea;
            text-decoration: none;
            font-weight: bold;
        }

        .links a:hover {
            text-decoration: underline;
        }

        .required {
            color: red;
        }

        .info-box {
            background-color: #e7f3ff;
            border-left: 4px solid #2196F3;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .info-box p {
            margin: 0;
            color: #0c5ba0;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>📝 Submit Your Feedback</h2>
        <p class="subtitle">We value your opinion! Help us improve our services.</p>

        <!-- Information Box -->
        <div class="info-box">
            <p>💡 Your feedback helps us understand your needs and improve our services. All submissions are reviewed by our team.</p>
        </div>

        <!-- Display success message -->
        <?php if (!empty($success_message)): ?>
            <div class="success">
                ✓ <?php echo $success_message; ?>
            </div>
        <?php endif; ?>

        <!-- Display error message -->
        <?php if (!empty($error_message)): ?>
            <div class="error">
                ✗ <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <!-- Feedback Form -->
        <form method="POST" action="">
            
            <!-- Customer Name -->
            <div class="form-group">
                <label for="customer_name">Your Name <span class="required">*</span></label>
                <input 
                    type="text" 
                    id="customer_name" 
                    name="customer_name" 
                    required 
                    placeholder="Enter your full name"
                    value="<?php echo isset($_POST['customer_name']) ? htmlspecialchars($_POST['customer_name']) : ''; ?>"
                >
            </div>

            <!-- Email -->
            <div class="form-group">
                <label for="email">Email Address <span class="required">*</span></label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    required 
                    placeholder="Enter your email address"
                    value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                >
            </div>

            <!-- Phone -->
            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input 
                    type="tel" 
                    id="phone" 
                    name="phone" 
                    placeholder="Enter your phone number (optional)"
                    value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>"
                >
            </div>

            <!-- Feedback Type -->
            <div class="form-group">
                <label for="feedback_type">Feedback Type <span class="required">*</span></label>
                <select id="feedback_type" name="feedback_type" required>
                    <option value="">-- Select Type --</option>
                    <option value="review" <?php echo (isset($_POST['feedback_type']) && $_POST['feedback_type'] == 'review') ? 'selected' : ''; ?>>Review</option>
                    <option value="complaint" <?php echo (isset($_POST['feedback_type']) && $_POST['feedback_type'] == 'complaint') ? 'selected' : ''; ?>>Complaint</option>
                    <option value="suggestion" <?php echo (isset($_POST['feedback_type']) && $_POST['feedback_type'] == 'suggestion') ? 'selected' : ''; ?>>Suggestion</option>
                    <option value="praise" <?php echo (isset($_POST['feedback_type']) && $_POST['feedback_type'] == 'praise') ? 'selected' : ''; ?>>Praise</option>
                </select>
            </div>

            <!-- Rating -->
            <div class="form-group">
                <label>Rate Our Service <span class="required">*</span></label>
                <div class="rating-group">
                    <div class="rating-option">
                        <input type="radio" id="rating1" name="rating" value="1" required>
                        <label for="rating1">⭐<br>1</label>
                    </div>
                    <div class="rating-option">
                        <input type="radio" id="rating2" name="rating" value="2">
                        <label for="rating2">⭐⭐<br>2</label>
                    </div>
                    <div class="rating-option">
                        <input type="radio" id="rating3" name="rating" value="3">
                        <label for="rating3">⭐⭐⭐<br>3</label>
                    </div>
                    <div class="rating-option">
                        <input type="radio" id="rating4" name="rating" value="4">
                        <label for="rating4">⭐⭐⭐⭐<br>4</label>
                    </div>
                    <div class="rating-option">
                        <input type="radio" id="rating5" name="rating" value="5">
                        <label for="rating5">⭐⭐⭐⭐⭐<br>5</label>
                    </div>
                </div>
            </div>

            <!-- Feedback Message -->
            <div class="form-group">
                <label for="review_message">Your Feedback <span class="required">*</span></label>
                <textarea 
                    id="review_message" 
                    name="review_message" 
                    required 
                    placeholder="Share your experience, suggestions, or concerns with us..."
                ><?php echo isset($_POST['review_message']) ? htmlspecialchars($_POST['review_message']) : ''; ?></textarea>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="submit-btn">Submit Feedback</button>

        </form>

        <!-- Links -->
        <div class="links">
            <p>New customer? <a href="register.php">Register Here</a></p>
            <p><a href="index.php">← Back to Home</a></p>
        </div>
    </div>

</body>
</html>
