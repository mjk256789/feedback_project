<!--
/**
 * HOME PAGE - Customer Feedback and Review System
 * 
 * Description: Main landing page of the system
 * Purpose: Introduce the system and provide navigation to other pages
 * Author: Mr. MUNTU JOTHAM JUNIOR
 * Date: 10th July 2026
 * 
 * Features:
 * - Professional hero section with call-to-action buttons
 * - Features showcase grid
 * - Navigation menu to all system pages
 * - Responsive design for mobile devices
 * - Footer with project information
 */
-->
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Character encoding for proper text display -->
    <meta charset="UTF-8">
    
    <!-- Responsive design for mobile devices -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Page title displayed in browser tab -->
    <title>Customer Feedback & Review System</title>
    
    <!-- Embedded CSS styles for the page -->
    <style>
        /* ==========================================
           GLOBAL STYLES - Reset browser defaults
           ========================================== */
        * {
            margin: 0;           /* Remove default margins */
            padding: 0;          /* Remove default padding */
            box-sizing: border-box;  /* Include padding in element width */
        }

        /* Main body styling with gradient background */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;    /* Line spacing for readability */
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;   /* Full viewport height */
        }

        /* ==========================================
           HEADER SECTION - Top navigation bar
           ========================================== */
        header {
            background-color: rgba(255, 255, 255, 0.95);  /* Semi-transparent white */
            padding: 20px 0;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);  /* Subtle shadow */
        }

        /* Container for header content */

        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo h1 {
            color: #667eea;
            font-size: 24px;
        }

        .nav-menu {
            display: flex;
            gap: 20px;
        }

        .nav-menu a {
            text-decoration: none;
            color: #333;
            padding: 10px 20px;
            border-radius: 5px;
            transition: all 0.3s;
            font-weight: 500;
        }

        .nav-menu a:hover {
            background-color: #667eea;
            color: white;
        }

        /* Hero Section */
        .hero {
            max-width: 1200px;
            margin: 80px auto;
            padding: 0 20px;
            text-align: center;
            color: white;
        }

        .hero h2 {
            font-size: 48px;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }

        .hero p {
            font-size: 20px;
            margin-bottom: 40px;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
        }

        .cta-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn {
            padding: 15px 40px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 18px;
            font-weight: bold;
            transition: all 0.3s;
            display: inline-block;
        }

        .btn-primary {
            background-color: white;
            color: #667eea;
        }

        .btn-primary:hover {
            background-color: #f0f0f0;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .btn-secondary {
            background-color: transparent;
            color: white;
            border: 2px solid white;
        }

        .btn-secondary:hover {
            background-color: white;
            color: #667eea;
        }

        /* Features Section */
        .features {
            background-color: white;
            padding: 60px 20px;
        }

        .features-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .features h3 {
            text-align: center;
            font-size: 36px;
            color: #333;
            margin-bottom: 50px;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }

        .feature-card {
            padding: 30px;
            background-color: #f9f9f9;
            border-radius: 10px;
            text-align: center;
            transition: all 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }

        .feature-icon {
            font-size: 48px;
            margin-bottom: 20px;
        }

        .feature-card h4 {
            color: #667eea;
            margin-bottom: 15px;
            font-size: 22px;
        }

        .feature-card p {
            color: #666;
            line-height: 1.8;
        }

        /* Footer */
        footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 30px 20px;
        }

        footer p {
            margin-bottom: 10px;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 20px;
            }

            .hero h2 {
                font-size: 32px;
            }

            .hero p {
                font-size: 16px;
            }

            .cta-buttons {
                flex-direction: column;
                align-items: center;
            }

            .btn {
                width: 100%;
                max-width: 300px;
            }
        }
    </style>
</head>
<body>

    <!-- Header with Navigation -->
    <header>
        <div class="header-content">
            <div class="logo">
                <h1>📝 Feedback System</h1>
            </div>
            <nav class="nav-menu">
                <a href="index.php">Home</a>
                <a href="register.php">Register</a>
                <a href="submit_feedback.php">Submit Feedback</a>
                <a href="login.php">Admin Login</a>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <h2>Customer Feedback & Review System</h2>
        <p>Your opinion matters! Help businesses improve their services by sharing your feedback.</p>
        <div class="cta-buttons">
            <a href="submit_feedback.php" class="btn btn-primary">Submit Feedback</a>
            <a href="register.php" class="btn btn-secondary">Create Account</a>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="features-container">
            <h3>Why Use Our System?</h3>
            <div class="features-grid">
                
                <div class="feature-card">
                    <div class="feature-icon">⚡</div>
                    <h4>Fast & Easy</h4>
                    <p>Submit your feedback in seconds through our simple and intuitive interface.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">🔒</div>
                    <h4>Secure & Private</h4>
                    <p>Your information is protected with advanced security measures and encryption.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">⭐</div>
                    <h4>Rate Services</h4>
                    <p>Provide ratings from 1 to 5 stars to help businesses understand your satisfaction level.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">💬</div>
                    <h4>Share Your Opinion</h4>
                    <p>Write detailed reviews, complaints, or suggestions to help businesses improve.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">📊</div>
                    <h4>Track Responses</h4>
                    <p>Receive timely responses from business administrators to your feedback.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">🌐</div>
                    <h4>24/7 Access</h4>
                    <p>Submit feedback anytime, anywhere with internet access from any device.</p>
                </div>

            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <p><strong>Customer Feedback and Review System for Businesses</strong></p>
        <p>Developed by: Mr. MUNTU JOTHAM JUNIOR</p>
        <p>Uganda Institute of Information and Communications Technology</p>
        <p>&copy; 2026 All Rights Reserved</p>
    </footer>

</body>
</html>
