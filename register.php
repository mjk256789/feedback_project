<!--
/**
 * CUSTOMER REGISTRATION PAGE
 * 
 * Description: Allows new customers to create accounts in the system
 * Author: Mr. MUNTU JOTHAM JUNIOR
 * Registration: 2023/ITB/DAY/0867
 * Institution: Uganda Institute of Information and Communications Technology
 * Date: 10th July 2026
 * 
 * Features:
 * - Customer account creation with validation
 * - Email uniqueness checking
 * - Password strength validation
 * - Secure password hashing
 * - Automatic login after registration
 * - Redirect to feedback submission page
 * 
 * Database Tables Used:
 * - customers (INSERT new records)
 * 
 * Security Features:
 * - mysqli_real_escape_string() to prevent SQL injection
 * - password_hash() for secure password storage
 * - Email format validation
 * - Input sanitization
 */
-->
<?php
// ==========================================
// SESSION MANAGEMENT
// ==========================================
// Start session to track user login state
session_start();

// ==========================================
// DATABASE CONNECTION
// ==========================================
// Include database connection file
// This provides $conn variable for database operations
include 'db_connect.php';

// ==========================================
// INITIALIZE VARIABLES
// ==========================================
// Variables to store success and error messages
$success_message = "";
$error_message = "";

// ==========================================
// PROCESS REGISTRATION FORM
// ==========================================
// Check if form was submitted via POST method
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // ==========================================
    // STEP 1: GET AND SANITIZE FORM DATA
    // ==========================================
    // Get form data and remove extra spaces
    // mysqli_real_escape_string() prevents SQL injection attacks
    $customer_name = mysqli_real_escape_string($conn, trim($_POST['customer_name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $phone = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $password = $_POST['password'];  // Don't escape password (will be hashed)
    $confirm_password = $_POST['confirm_password'];
    
    // ==========================================
    // STEP 2: VALIDATION CHECKS
    // ==========================================
    // Array to store all validation errors
    $errors = [];
    
    // Validate customer name
    if (empty($customer_name)) {
        $errors[] = "Customer name is required";
    }
    
    // Validate email address
    if (empty($email)) {
        $errors[] = "Email address is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Check if email format is valid (must contain @ and domain)
        $errors[] = "Invalid email format";
    }
    
    // Validate phone number
    if (empty($phone)) {
        $errors[] = "Phone number is required";
    }
    
    // Validate password
    if (empty($password)) {
        $errors[] = "Password is required";
    } elseif (strlen($password) < 6) {
        // Enforce minimum password length for security
        $errors[] = "Password must be at least 6 characters";
    }
    
    // Check if passwords match
    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match";
    }
    
    // ==========================================
    // STEP 3: CHECK FOR DUPLICATE EMAIL
    // ==========================================
    // Only check if no validation errors so far
    if (empty($errors)) {
        // Query to check if email already exists in database
        $check_email_query = "SELECT * FROM customers WHERE email = '$email'";
        $result = mysqli_query($conn, $check_email_query);
        
        // If email exists, add error
        if (mysqli_num_rows($result) > 0) {
            $errors[] = "Email address already registered";
        }
    }
    
    // ==========================================
    // STEP 4: INSERT NEW CUSTOMER
    // ==========================================
    // If no errors, proceed with registration
    if (empty($errors)) {
        // Hash password for security
        // Never store plain text passwords in database!
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // SQL query to insert new customer
        $insert_query = "INSERT INTO customers (customer_name, email, phone, password) 
                        VALUES ('$customer_name', '$email', '$phone', '$hashed_password')";
        
        // Execute the query
        if (mysqli_query($conn, $insert_query)) {
            // Registration successful!
            $success_message = "Registration successful! You can now submit feedback.";
            
            // Get the ID of the newly created customer
            $customer_id = mysqli_insert_id($conn);
            
            // ==========================================
            // STEP 5: CREATE SESSION (AUTO-LOGIN)
            // ==========================================
            // Store customer information in session
            $_SESSION['customer_id'] = $customer_id;
            $_SESSION['customer_name'] = $customer_name;
            $_SESSION['customer_email'] = $email;
            
            // Redirect to feedback page after 2 seconds
            header("refresh:2;url=submit_feedback.php");
        } else {
            // Database error occurred
            $error_message = "Registration failed. Please try again.";
        }
    } else {
        // ==========================================
        // DISPLAY VALIDATION ERRORS
        // ==========================================
        // Combine all errors into one message
        $error_message = implode("<br>", $errors);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Registration - Feedback System</title>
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
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .registration-container {
            background-color: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 500px;
        }

        .registration-container h2 {
            text-align: center;
            color: #333;
            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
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
        input[type="password"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }

        input:focus {
            outline: none;
            border-color: #667eea;
        }

        .register-btn {
            width: 100%;
            padding: 12px;
            background-color: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            font-weight: bold;
            margin-top: 10px;
        }

        .register-btn:hover {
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
            text-align: center;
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
    </style>
</head>
<body>

    <div class="registration-container">
        <h2>Customer Registration</h2>
        <p class="subtitle">Create your account to submit feedback</p>

        <!-- Display success message -->
        <?php if (!empty($success_message)): ?>
            <div class="success">
                ✓ <?php echo $success_message; ?>
                <br><small>Redirecting to feedback page...</small>
            </div>
        <?php endif; ?>

        <!-- Display error message -->
        <?php if (!empty($error_message)): ?>
            <div class="error">
                ✗ <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <!-- Registration Form -->
        <form method="POST" action="">
            
            <!-- Full Name -->
            <div class="form-group">
                <label for="customer_name">Full Name <span class="required">*</span></label>
                <input 
                    type="text" 
                    id="customer_name" 
                    name="customer_name" 
                    required 
                    placeholder="Enter your full name"
                    value="<?php echo isset($_POST['customer_name']) ? htmlspecialchars($_POST['customer_name']) : ''; ?>"
                >
            </div>

            <!-- Email Address -->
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

            <!-- Phone Number -->
            <div class="form-group">
                <label for="phone">Phone Number <span class="required">*</span></label>
                <input 
                    type="tel" 
                    id="phone" 
                    name="phone" 
                    required 
                    placeholder="Enter your phone number"
                    value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>"
                >
            </div>

            <!-- Password -->
            <div class="form-group">
                <label for="password">Password <span class="required">*</span></label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    required 
                    placeholder="Create a password (min 6 characters)"
                >
            </div>

            <!-- Confirm Password -->
            <div class="form-group">
                <label for="confirm_password">Confirm Password <span class="required">*</span></label>
                <input 
                    type="password" 
                    id="confirm_password" 
                    name="confirm_password" 
                    required 
                    placeholder="Confirm your password"
                >
            </div>

            <!-- Submit Button -->
            <button type="submit" class="register-btn">Register Now</button>

        </form>

        <!-- Links -->
        <div class="links">
            <p>Already have an account? <a href="submit_feedback.php">Submit Feedback</a></p>
            <p><a href="index.php">← Back to Home</a></p>
        </div>
    </div>

</body>
</html>
