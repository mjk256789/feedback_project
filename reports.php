<?php
// Start session to check if admin is logged in
session_start();

// Check if user is logged in as administrator
if (!isset($_SESSION['admin_id'])) {
    // If not logged in, redirect to login page
    header("Location: login.php");
    exit();
}

// Include database connection file
include 'db_connect.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Feedback Reports</title>
    <style>
        /* Basic styling for the page */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }

        /* Navigation bar styling */
        .navbar {
            background-color: #333;
            color: white;
            padding: 15px;
            text-align: center;
        }

        /* Container for the reports */
        .container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            background-color: white;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        /* Report section styling */
        .report-section {
            margin-bottom: 30px;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        /* Section title styling */
        .report-section h2 {
            color: #333;
            border-bottom: 2px solid #007bff;
            padding-bottom: 10px;
        }

        /* Table styling */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        table th {
            background-color: #007bff;
            color: white;
            padding: 12px;
            text-align: left;
        }

        table td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }

        table tr:hover {
            background-color: #f5f5f5;
        }

        /* Statistics box styling */
        .stats-box {
            display: inline-block;
            width: 30%;
            padding: 20px;
            margin: 10px;
            background-color: #007bff;
            color: white;
            border-radius: 5px;
            text-align: center;
        }

        .stats-box h3 {
            margin: 0;
            font-size: 36px;
        }

        .stats-box p {
            margin: 5px 0 0 0;
        }

        /* Print button styling */
        .print-btn {
            background-color: #28a745;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin-bottom: 20px;
        }

        .print-btn:hover {
            background-color: #218838;
        }

        /* Hide print button when printing */
        @media print {
            .print-btn, .navbar {
                display: none;
            }
        }
    </style>
</head>
<body>

    <!-- Navigation bar -->
    <div class="navbar">
        <h1>Customer Feedback Reports</h1>
        <p>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></p>
    </div>

    <!-- Main container -->
    <div class="container">
        
        <!-- Print button -->
        <button class="print-btn" onclick="window.print()">Print Report</button>

        <?php
        // ==========================================
        // SECTION 1: OVERALL STATISTICS
        // ==========================================
        ?>
        <div class="report-section">
            <h2>Overall Statistics</h2>
            
            <?php
            // Count total number of customers
            $customer_query = "SELECT COUNT(*) as total_customers FROM customers";
            $customer_result = mysqli_query($conn, $customer_query);
            $customer_data = mysqli_fetch_assoc($customer_result);
            $total_customers = $customer_data['total_customers'];

            // Count total feedback submissions
            $feedback_query = "SELECT COUNT(*) as total_feedback FROM feedback";
            $feedback_result = mysqli_query($conn, $feedback_query);
            $feedback_data = mysqli_fetch_assoc($feedback_result);
            $total_feedback = $feedback_data['total_feedback'];

            // Calculate average rating
            $rating_query = "SELECT AVG(rating) as avg_rating FROM feedback WHERE rating IS NOT NULL";
            $rating_result = mysqli_query($conn, $rating_query);
            $rating_data = mysqli_fetch_assoc($rating_result);
            $avg_rating = round($rating_data['avg_rating'], 2);
            ?>

            <!-- Display statistics in boxes -->
            <div class="stats-box">
                <h3><?php echo $total_customers; ?></h3>
                <p>Total Customers</p>
            </div>

            <div class="stats-box">
                <h3><?php echo $total_feedback; ?></h3>
                <p>Total Feedback</p>
            </div>

            <div class="stats-box">
                <h3><?php echo $avg_rating; ?>/5</h3>
                <p>Average Rating</p>
            </div>
        </div>

        <?php
        // ==========================================
        // SECTION 2: RECENT FEEDBACK
        // ==========================================
        ?>
        <div class="report-section">
            <h2>Recent Customer Feedback</h2>
            
            <?php
            // Query to get recent feedback with customer details
            $recent_feedback_query = "
                SELECT 
                    f.feedback_id,
                    c.customer_name,
                    c.email,
                    f.review_message,
                    f.rating,
                    f.date_submitted
                FROM feedback f
                INNER JOIN customers c ON f.customer_id = c.customer_id
                ORDER BY f.date_submitted DESC
                LIMIT 10
            ";
            
            $recent_result = mysqli_query($conn, $recent_feedback_query);
            ?>

            <!-- Display feedback in a table -->
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer Name</th>
                        <th>Email</th>
                        <th>Feedback</th>
                        <th>Rating</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Check if there are any feedback records
                    if (mysqli_num_rows($recent_result) > 0) {
                        // Loop through each feedback record
                        while ($row = mysqli_fetch_assoc($recent_result)) {
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($row['feedback_id']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['customer_name']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['review_message']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['rating']) . "/5</td>";
                            echo "<td>" . htmlspecialchars($row['date_submitted']) . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        // Display message if no feedback found
                        echo "<tr><td colspan='6' style='text-align:center'>No feedback available</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <?php
        // ==========================================
        // SECTION 3: RATING DISTRIBUTION
        // ==========================================
        ?>
        <div class="report-section">
            <h2>Rating Distribution</h2>
            
            <?php
            // Query to count feedback for each rating level
            $rating_distribution_query = "
                SELECT 
                    rating,
                    COUNT(*) as count
                FROM feedback
                WHERE rating IS NOT NULL
                GROUP BY rating
                ORDER BY rating DESC
            ";
            
            $rating_dist_result = mysqli_query($conn, $rating_distribution_query);
            ?>

            <!-- Display rating distribution in a table -->
            <table>
                <thead>
                    <tr>
                        <th>Rating</th>
                        <th>Number of Feedback</th>
                        <th>Percentage</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Check if there are rating records
                    if (mysqli_num_rows($rating_dist_result) > 0) {
                        // Loop through each rating level
                        while ($row = mysqli_fetch_assoc($rating_dist_result)) {
                            // Calculate percentage of total feedback
                            $percentage = ($row['count'] / $total_feedback) * 100;
                            
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($row['rating']) . " Stars</td>";
                            echo "<td>" . htmlspecialchars($row['count']) . "</td>";
                            echo "<td>" . round($percentage, 2) . "%</td>";
                            echo "</tr>";
                        }
                    } else {
                        // Display message if no ratings found
                        echo "<tr><td colspan='3' style='text-align:center'>No ratings available</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <?php
        // ==========================================
        // SECTION 4: CUSTOMER COMPLAINTS
        // ==========================================
        ?>
        <div class="report-section">
            <h2>Customer Complaints (Low Ratings)</h2>
            
            <?php
            // Query to get feedback with low ratings (1-2 stars)
            $complaints_query = "
                SELECT 
                    f.feedback_id,
                    c.customer_name,
                    c.email,
                    c.phone,
                    f.review_message,
                    f.rating,
                    f.date_submitted
                FROM feedback f
                INNER JOIN customers c ON f.customer_id = c.customer_id
                WHERE f.rating <= 2
                ORDER BY f.date_submitted DESC
            ";
            
            $complaints_result = mysqli_query($conn, $complaints_query);
            ?>

            <!-- Display complaints in a table -->
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer Name</th>
                        <th>Contact</th>
                        <th>Complaint</th>
                        <th>Rating</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Check if there are any complaints
                    if (mysqli_num_rows($complaints_result) > 0) {
                        // Loop through each complaint
                        while ($row = mysqli_fetch_assoc($complaints_result)) {
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($row['feedback_id']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['customer_name']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['email']) . "<br>" . htmlspecialchars($row['phone']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['review_message']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['rating']) . "/5</td>";
                            echo "<td>" . htmlspecialchars($row['date_submitted']) . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        // Display message if no complaints found
                        echo "<tr><td colspan='6' style='text-align:center'>No complaints found</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <?php
        // ==========================================
        // SECTION 5: MONTHLY FEEDBACK TRENDS
        // ==========================================
        ?>
        <div class="report-section">
            <h2>Monthly Feedback Trends</h2>
            
            <?php
            // Query to count feedback per month
            $monthly_query = "
                SELECT 
                    DATE_FORMAT(date_submitted, '%Y-%m') as month,
                    COUNT(*) as feedback_count,
                    AVG(rating) as avg_rating
                FROM feedback
                GROUP BY DATE_FORMAT(date_submitted, '%Y-%m')
                ORDER BY month DESC
                LIMIT 6
            ";
            
            $monthly_result = mysqli_query($conn, $monthly_query);
            ?>

            <!-- Display monthly trends in a table -->
            <table>
                <thead>
                    <tr>
                        <th>Month</th>
                        <th>Feedback Count</th>
                        <th>Average Rating</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Check if there are monthly records
                    if (mysqli_num_rows($monthly_result) > 0) {
                        // Loop through each month
                        while ($row = mysqli_fetch_assoc($monthly_result)) {
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($row['month']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['feedback_count']) . "</td>";
                            echo "<td>" . round($row['avg_rating'], 2) . "/5</td>";
                            echo "</tr>";
                        }
                    } else {
                        // Display message if no monthly data found
                        echo "<tr><td colspan='3' style='text-align:center'>No monthly data available</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <?php
        // Close database connection
        mysqli_close($conn);
        ?>

    </div>

</body>
</html>
