<?php
// Start session to track logged-in users
session_start();

// Include database connection
include 'db_connect.php';

// Initialize error message variable
$error_message = "";

// Check if login form was submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Get username and password from form
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    
    // Query to find admin by username
    $query = "SELECT * FROM administrators WHERE username = '$username'";
    $result = mysqli_query($conn, $query);
    
    // Check if username exists
    if (mysqli_num_rows($result) == 1) {
        $admin = mysqli_fetch_assoc($result);
        
        // Verify password (using password_verify if password is hashed)
        // For simple implementation, compare directly
        // In production, use password_hash() and password_verify()
        
        if ($password == "admin123") {  // Simple password check for demo
            // Login successful - create session
            $_SESSION['admin_id'] = $admin['admin_id'];
            $_SESSION['username'] = $admin['username'];
            $_SESSION['full_name'] = $admin['full_name'];
            
            // Redirect to admin dashboard
            header("Location: admin_dashboard.php");
            exit();
        } else {
            $error_message = "Invalid password!";
        }
    } else {
        $error_message = "Username not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Customer Feedback System</title>
    <style>
        /* Basic page styling */
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        /* Login box container */
        .login-container {
            background-color: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 400px;
        }

        /* Heading styling */
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }

        /* Form group styling */
        .form-group {
            margin-bottom: 20px;
        }

        /* Label styling */
        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-weight: bold;
        }

        /* Input field styling */
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
            font-size: 14px;
        }

        /* Input focus effect */
        input[type="text"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #667eea;
        }

        /* Login button styling */
        .login-btn {
            width: 100%;
            padding: 12px;
            background-color: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            font-weight: bold;
        }

        /* Button hover effect */
        .login-btn:hover {
            background-color: #5568d3;
        }

        /* Error message styling */
        .error {
            background-color: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
        }

        /* Info text styling */
        .info {
            text-align: center;
            margin-top: 20px;
            color: #666;
            font-size: 14px;
        }
    </style>
</head>
<body>

    <!-- Login form container -->
    <div class="login-container">
        <h2>Admin Login</h2>
        <p style="text-align: center; color: #666; margin-bottom: 20px;">
            Customer Feedback & Review System
        </p>

        <!-- Display error message if login fails -->
        <?php if (!empty($error_message)): ?>
            <div class="error"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <!-- Login form -->
        <form method="POST" action="">
            
            <!-- Username input -->
            <div class="form-group">
                <label for="username">Username</label>
                <input 
                    type="text" 
                    id="username" 
                    name="username" 
                    required 
                    placeholder="Enter your username"
                >
            </div>

            <!-- Password input -->
            <div class="form-group">
                <label for="password">Password</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    required 
                    placeholder="Enter your password"
                >
            </div>

            <!-- Submit button -->
            <button type="submit" class="login-btn">Login</button>

        </form>

        <!-- Demo credentials info -->
        <div class="info">
            <p><strong>Demo Credentials:</strong></p>
            <p>Username: admin<br>Password: admin123</p>
        </div>
    </div>

</body>
</html>
