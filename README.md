# Customer Feedback and Review System for Businesses

## Project Overview
This is a complete implementation of the **Customer Feedback and Review System for Businesses** project.

The system is a web-based platform that enables businesses to collect, manage, and analyze customer feedback efficiently. It provides customers with an easy way to submit reviews, ratings, complaints, and suggestions, while giving administrators powerful tools to monitor feedback and generate reports.

---

## Features Implemented

### Customer Features
1. **Home Page** - Professional landing page with system information
2. **Customer Registration** - New customers can create accounts
3. **Feedback Submission** - Easy-to-use form for submitting feedback
4. **Rating System** - 1 to 5 star rating for services
5. **Feedback Types** - Review, Complaint, Suggestion, or Praise
6. **Anonymous Feedback** - Submit feedback without registration

### Administrator Features
1. **Admin Login** - Secure authentication system
2. **Dashboard** - Comprehensive overview of all feedback
3. **Feedback Management** - View, respond to, and manage all feedback
4. **Status Updates** - Mark feedback as pending, responded, or resolved
5. **Response System** - Reply to customer feedback directly
6. **Delete Feedback** - Remove inappropriate or spam feedback
7. **Reports Generation** - Detailed statistical reports

### Report Features
1. **Overall Statistics** - Total customers, feedback count, average ratings
2. **Recent Feedback** - Latest 10 feedback submissions
3. **Rating Distribution** - Breakdown of ratings by star level
4. **Customer Complaints** - List of low-rated feedback for immediate action
5. **Monthly Trends** - Feedback patterns over time
6. **Print Functionality** - Generate printable PDF reports

---

## Files Included

1. **index.php** - Home page with system overview
2. **register.php** - Customer registration page
3. **submit_feedback.php** - Feedback submission form
4. **login.php** - Administrator login page
5. **admin_dashboard.php** - Main admin dashboard for feedback management
6. **reports.php** - Detailed statistical reports page
7. **logout.php** - Session logout script
8. **db_connect.php** - Database connection configuration
9. **database_setup.sql** - SQL script to create database and sample data
10. **README.md** - This documentation file

---

## Installation Instructions

### Step 1: Install XAMPP
1. Download and install XAMPP from https://www.apachefriends.org/
2. Start Apache and MySQL services from XAMPP Control Panel

### Step 2: Create the Database
1. Open your browser and go to: `http://localhost/phpmyadmin`
2. Click on "SQL" tab
3. Copy and paste the contents of `database_setup.sql`
4. Click "Go" to execute the SQL script
5. This will create the database `feedback_db` with sample data

### Step 3: Copy Project Files
1. Copy the `feedback_system` folder to: `C:\xampp\htdocs\`
2. Your files should be in: `C:\xampp\htdocs\feedback_system\`

### Step 4: Access the System

#### For Customers:
1. Open your browser
2. Go to: `http://localhost/feedback_system/`
3. You'll see the home page with navigation options
4. Click "Submit Feedback" to provide feedback
5. Or click "Register" to create a customer account

#### For Administrators:
1. Open your browser
2. Go to: `http://localhost/feedback_system/login.php`
3. Login with these credentials:
   - **Username:** admin
   - **Password:** admin123
4. After login, you'll be redirected to the admin dashboard
5. Navigate to "Reports" to view detailed statistics

---

## System Requirements

### Software Requirements
- XAMPP (includes Apache, MySQL, PHP)
- Web browser (Chrome, Firefox, Edge)

### Hardware Requirements
- Computer with Windows operating system
- Minimum 2GB RAM
- At least 500MB free disk space

---

## How to Use the System

### For Customers

#### Submit Feedback Without Registration
1. Go to `http://localhost/feedback_system/`
2. Click "Submit Feedback"
3. Fill in your name, email, and feedback details
4. Select a rating (1-5 stars)
5. Choose feedback type (Review, Complaint, Suggestion, or Praise)
6. Click "Submit Feedback"

#### Register as a Customer
1. Go to `http://localhost/feedback_system/register.php`
2. Fill in your full name, email, phone number
3. Create a password
4. Click "Register Now"
5. You'll be automatically redirected to submit feedback

### For Administrators

#### View Dashboard
1. Login at `http://localhost/feedback_system/login.php`
2. View statistics: total feedback, pending reviews, average rating
3. Scroll down to see all customer feedback

#### Manage Feedback
1. **Change Status**: Use the dropdown to mark feedback as pending, responded, or resolved
2. **Respond to Customers**: Click "Respond" button to write a response
3. **Delete Feedback**: Click "Delete" to remove spam or inappropriate feedback

#### View Reports
1. Click "Reports" in the top navigation
2. View comprehensive statistics and trends
3. Click "Print Report" to generate PDF
4. Reports include:
   - Overall statistics
   - Recent feedback
   - Rating distribution
   - Customer complaints
   - Monthly trends

---

## Database Structure

### Tables Created

#### 1. customers
- `customer_id` - Unique customer ID
- `customer_name` - Customer's full name
- `email` - Customer's email address
- `phone` - Customer's phone number
- `password` - Encrypted password
- `date_registered` - Registration date

#### 2. administrators
- `admin_id` - Unique admin ID
- `username` - Admin username
- `password` - Admin password
- `full_name` - Admin's full name
- `date_created` - Account creation date

#### 3. feedback
- `feedback_id` - Unique feedback ID
- `customer_id` - Reference to customer
- `review_message` - Customer's feedback text
- `rating` - Rating from 1 to 5 stars
- `feedback_type` - Type: complaint, review, suggestion
- `date_submitted` - Submission date
- `status` - Status: pending, responded, resolved
- `admin_response` - Admin's response
- `response_date` - Date of response

---

## Sample Data

The system comes with sample data for testing:

### Sample Admin
- Username: admin
- Password: admin123

### Sample Customers
- 5 sample customers with different names and emails

### Sample Feedback
- 10 sample feedback entries with different ratings
- Mix of positive reviews, complaints, and suggestions
- Different dates for testing monthly trends

---

## Code Features

### Well-Commented Code
- Every section has clear comments explaining what it does
- Comments describe the purpose of queries and calculations
- Easy to understand for beginners

### Simple Design
- Clean and professional interface
- Easy-to-read tables
- Color-coded sections
- Responsive layout

### Security Features
- Session management for admin login
- SQL injection prevention using `mysqli_real_escape_string()`
- Password authentication
- Redirect unauthorized users to login page

---

## Troubleshooting

### Problem: "Database connection failed"
**Solution:** 
- Make sure XAMPP MySQL is running
- Check that database name is correct in `db_connect.php`
- Verify you ran the `database_setup.sql` script

### Problem: "Page not found"
**Solution:**
- Check that files are in `C:\xampp\htdocs\feedback_system\`
- Make sure XAMPP Apache is running
- Use correct URL: `http://localhost/feedback_system/login.php`

### Problem: "Cannot login"
**Solution:**
- Use correct credentials: admin / admin123
- Check that administrators table has data
- Clear browser cookies and try again

### Problem: "No data showing in reports"
**Solution:**
- Make sure you ran the complete `database_setup.sql` script
- Check that sample data was inserted
- Verify tables have data in phpMyAdmin

---

## Future Enhancements

Possible improvements for the system:

1. **Export to Excel/PDF** - Download reports in different formats
2. **Date Range Filters** - Select custom date ranges for reports
3. **Graphical Charts** - Add pie charts and bar graphs
4. **Email Notifications** - Auto-email reports to management
5. **Customer Response** - Allow customers to see admin responses
6. **Mobile App** - Develop mobile version for customers
7. **Real-time Dashboard** - Live updates of feedback statistics

---

## Project Information

**Project Title:** Customer Feedback and Review System for Businesses

**Student:** Mr. MUNTU JOTHAM JUNIOR

**Registration Number:** 2023/ITB/DAY/0867

**Institution:** Uganda Institute of Information and Communications Technology

**Supervisor:** Mr. SSEWAMUWE SIMON

**Date:** 10th July 2026

**Course:** Diploma in Business Information Technology

---

## Technologies Used

- **PHP** - Server-side programming language
- **MySQL** - Database management system
- **HTML** - Web page structure
- **CSS** - Page styling and layout
- **JavaScript** - Client-side interactivity
- **XAMPP** - Local development server

---

## Support

For questions or issues:
1. Review the troubleshooting section above
2. Check that all installation steps were followed
3. Verify XAMPP services are running
4. Ensure database was created properly

---

## License

This project is developed for academic purposes as part of the Diploma in Business Information Technology program.

---

**End of Documentation**
