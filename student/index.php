<?php
session_start();
require_once '../admin/db.php';
if (!isset($_SESSION['student'])) {
    header("Location: ../index.php");
    exit();
}

// Get student information
$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();

// Current page for active nav
$current_page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Portal | Arayat Institute</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-blue: #2c5aa0;
            --dark-blue: #1e4a8a;
            --gold: #ffcc00;
            --light-blue: #e8f0fe;
            --light-gray: #f5f7fa;
            --text-dark: #333;
            --text-light: #666;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: var(--light-gray);
            min-height: 100vh;
        }

        /* HEADER */
        .header {
            background: linear-gradient(to right, var(--primary-blue), var(--dark-blue));
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
        }

        .logo-section {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo {
            width: 50px;
            height: 50px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-blue);
            font-size: 1.5rem;
            font-weight: bold;
        }

        .institute-name h1 {
            font-size: 1.4rem;
            margin-bottom: 5px;
        }

        .institute-name p {
            font-size: 0.9rem;
            opacity: 0.9;
        }

        /* NAVIGATION */
        .nav-container {
            margin-top: 80px;
            background: white;
            padding: 0 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .student-nav {
            display: flex;
            gap: 20px;
            border-bottom: 2px solid #eee;
        }

        .nav-item {
            padding: 15px 0;
            text-decoration: none;
            color: var(--text-light);
            font-weight: 500;
            position: relative;
            transition: all 0.3s ease;
        }

        .nav-item:hover {
            color: var(--primary-blue);
        }

        .nav-item.active {
            color: var(--primary-blue);
            font-weight: 600;
        }

        .nav-item.active::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 100%;
            height: 3px;
            background: var(--gold);
        }

        /* MAIN CONTENT */
        .main-content {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 30px;
        }

        /* WELCOME BANNER */
        .welcome-banner {
            background: linear-gradient(135deg, var(--primary-blue), var(--dark-blue));
            color: white;
            padding: 40px;
            border-radius: 15px;
            text-align: center;
            margin-bottom: 30px;
            box-shadow: 0 8px 25px rgba(44, 90, 160, 0.2);
            position: relative;
            overflow: hidden;
        }

        .welcome-banner::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 200%;
            background: rgba(255, 255, 255, 0.1);
            transform: rotate(30deg);
        }

        .welcome-banner h2 {
            font-size: 2.2rem;
            margin-bottom: 10px;
            position: relative;
        }

        .welcome-banner p {
            font-size: 1.1rem;
            opacity: 0.95;
            max-width: 600px;
            margin: 0 auto;
            position: relative;
        }

        /* DASHBOARD CARDS */
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-top: 4px solid var(--gold);
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.12);
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .card-header i {
            color: var(--primary-blue);
            font-size: 1.3rem;
        }

        .card-header h3 {
            color: var(--text-dark);
            font-size: 1.2rem;
        }

        /* PROFILE SECTION */
        .profile-container {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            margin-bottom: 30px;
        }

        .profile-header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #eee;
        }

        .profile-header h2 {
            color: var(--primary-blue);
            font-size: 1.8rem;
            margin-bottom: 10px;
        }

        .profile-header p {
            color: var(--text-light);
        }

        .profile-avatar {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, var(--primary-blue), var(--dark-blue));
            border-radius: 50%;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2.5rem;
            font-weight: bold;
            border: 4px solid var(--gold);
        }

        .profile-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .info-group {
            margin-bottom: 20px;
        }

        .info-label {
            font-size: 0.85rem;
            color: var(--text-light);
            margin-bottom: 5px;
            font-weight: 600;
        }

        .info-value {
            font-size: 1.1rem;
            color: var(--text-dark);
            padding: 10px;
            background: var(--light-blue);
            border-radius: 8px;
            border-left: 4px solid var(--primary-blue);
        }

        .profile-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
        }

        .tab-btn {
            padding: 12px 25px;
            background: var(--light-blue);
            border: none;
            border-radius: 8px;
            color: var(--text-dark);
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .tab-btn:hover {
            background: var(--primary-blue);
            color: white;
        }

        .tab-btn.active {
            background: var(--primary-blue);
            color: white;
        }

        /* GRADES TABLE */
        .grades-container {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            overflow-x: auto;
        }

        .grades-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .grades-header h2 {
            color: var(--primary-blue);
            font-size: 1.8rem;
            margin-bottom: 15px;
        }

        .student-info {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 30px;
            padding: 20px;
            background: var(--light-blue);
            border-radius: 10px;
        }

        .info-item {
            display: flex;
            flex-direction: column;
        }

        .info-item .label {
            font-size: 0.85rem;
            color: var(--text-light);
            margin-bottom: 5px;
        }

        .info-item .value {
            font-size: 1.1rem;
            color: var(--text-dark);
            font-weight: 600;
        }

        .grades-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .grades-table th {
            background: var(--primary-blue);
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }

        .grades-table td {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }

        .grades-table tr:hover {
            background: var(--light-blue);
        }

        .status-badge {
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .status-enrolled {
            background: #d4edda;
            color: #155724;
        }

        /* ANNOUNCEMENTS */
        .announcements-list {
            margin-top: 20px;
        }

        .announcement-item {
            padding: 20px;
            border-left: 4px solid var(--primary-blue);
            background: var(--light-blue);
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .announcement-date {
            font-size: 0.85rem;
            color: var(--text-light);
            margin-bottom: 5px;
        }

        .announcement-title {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 10px;
        }

        /* RESPONSIVE DESIGN */
        @media (max-width: 768px) {
            .header {
                padding: 15px 20px;
                flex-direction: column;
                gap: 15px;
            }

            .main-content {
                padding: 0 20px;
            }

            .nav-container {
                padding: 0 20px;
            }

            .student-nav {
                overflow-x: auto;
                padding-bottom: 5px;
            }

            .dashboard-grid {
                grid-template-columns: 1fr;
            }

            .welcome-banner {
                padding: 30px 20px;
            }

            .welcome-banner h2 {
                font-size: 1.8rem;
            }

            .grades-table {
                font-size: 0.9rem;
            }

            .grades-table th,
            .grades-table td {
                padding: 10px;
            }

            .student-info {
                flex-direction: column;
                gap: 15px;
            }
        }

        /* FOOTER */
        .footer {
            text-align: center;
            padding: 20px;
            color: var(--text-light);
            font-size: 0.9rem;
            border-top: 1px solid #eee;
            margin-top: 50px;
            background: white;
        }
    </style>
</head>
<body>
    <!-- HEADER -->
    <div class="header">
        <div class="logo-section">
            <div class="logo">
                AI
            </div>
            <div class="institute-name">
                <h1>Arayat Institute</h1>
                <p>Digital Enrollment System</p>
            </div>
        </div>
        <div class="user-info">
            <span>Welcome, <strong><?php echo htmlspecialchars($student['first_name'] ?? 'Student'); ?></strong></span>
        </div>
    </div>

    <!-- NAVIGATION -->
    <div class="nav-container">
        <nav class="student-nav">
            <a href="?page=dashboard" class="nav-item <?php echo $current_page == 'dashboard' ? 'active' : ''; ?>">
                <i class="fas fa-home"></i> Dashboard
            </a>
            <a href="?page=profile" class="nav-item <?php echo $current_page == 'profile' ? 'active' : ''; ?>">
                <i class="fas fa-user"></i> My Profile
            </a>
            <a href="?page=grades" class="nav-item <?php echo $current_page == 'grades' ? 'active' : ''; ?>">
                <i class="fas fa-graduation-cap"></i> E-Grades
            </a>
            <a href="?page=schedule" class="nav-item <?php echo $current_page == 'schedule' ? 'active' : ''; ?>">
                <i class="fas fa-calendar-alt"></i> Schedule
            </a>
            <a href="?page=announcements" class="nav-item <?php echo $current_page == 'announcements' ? 'active' : ''; ?>">
                <i class="fas fa-bullhorn"></i> Announcements
            </a>
            <a href="../admin/logout.php" class="nav-item" style="margin-left: auto;">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </nav>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <?php if ($current_page == 'dashboard'): ?>
            <!-- DASHBOARD PAGE -->
            <div class="welcome-banner">
                <h2>Welcome To Arayat Institute</h2>
                <p>Digital Enrollment System</p>
            </div>

            <div class="dashboard-grid">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-user-circle"></i>
                        <h3>My Profile</h3>
                    </div>
                    <div class="info-group">
                        <div class="info-label">Student ID</div>
                        <div class="info-value"><?php echo htmlspecialchars($student['student_id'] ?? 'ST-001'); ?></div>
                    </div>
                    <div class="info-group">
                        <div class="info-label">Full Name</div>
                        <div class="info-value"><?php echo htmlspecialchars(($student['last_name'] ?? '') . ', ' . ($student['first_name'] ?? '') . ' ' . ($student['middle_name'] ?? '')); ?></div>
                    </div>
                    <div class="info-group">
                        <div class="info-label">Course</div>
                        <div class="info-value"><?php echo htmlspecialchars($student['course'] ?? 'BS INFORMATION TECHNOLOGY'); ?></div>
                    </div>
                    <a href="?page=profile" style="display: inline-block; margin-top: 15px; color: var(--primary-blue); text-decoration: none; font-weight: 500;">
                        View Full Profile <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-chart-line"></i>
                        <h3>Academic Summary</h3>
                    </div>
                    <div class="info-group">
                        <div class="info-label">Year & Section</div>
                        <div class="info-value"><?php echo htmlspecialchars($student['year_level'] ?? 'III') . ' - ' . ($student['section'] ?? 'A'); ?></div>
                    </div>
                    <div class="info-group">
                        <div class="info-label">Status</div>
                        <div class="info-value">
                            <span class="status-badge status-enrolled">Enrolled</span>
                        </div>
                    </div>
                    <div class="info-group">
                        <div class="info-label">Overall GPA</div>
                        <div class="info-value">1.25</div>
                    </div>
                    <a href="?page=grades" style="display: inline-block; margin-top: 15px; color: var(--primary-blue); text-decoration: none; font-weight: 500;">
                        View Grades <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-calendar-check"></i>
                        <h3>Today's Schedule</h3>
                    </div>
                    <div class="info-group">
                        <div class="info-label">Current Day</div>
                        <div class="info-value"><?php echo date('l, F j, Y'); ?></div>
                    </div>
                    <div class="info-group">
                        <div class="info-label">Classes Today</div>
                        <div class="info-value">3 Classes</div>
                    </div>
                    <div class="info-group">
                        <div class="info-label">Next Class</div>
                        <div class="info-value">Web Development (9:00 AM)</div>
                    </div>
                    <a href="?page=schedule" style="display: inline-block; margin-top: 15px; color: var(--primary-blue); text-decoration: none; font-weight: 500;">
                        View Full Schedule <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <!-- ANNOUNCEMENTS -->
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-bullhorn"></i>
                    <h3>Latest Announcements</h3>
                </div>
                <div class="announcements-list">
                    <div class="announcement-item">
                        <div class="announcement-date">November 15, 2024</div>
                        <div class="announcement-title">Midterm Examination Schedule Released</div>
                        <p>Check your student portal for the complete midterm exam schedule. All exams will be held in your regular classrooms.</p>
                    </div>
                    <div class="announcement-item">
                        <div class="announcement-date">November 10, 2024</div>
                        <div class="announcement-title">Tuition Fee Payment Deadline</div>
                        <p>Reminder: Tuition fee payment for the current semester is due on November 30, 2024.</p>
                    </div>
                </div>
            </div>

        <?php elseif ($current_page == 'profile'): ?>
            <!-- PROFILE PAGE -->
            <div class="profile-container">
                <div class="profile-header">
                    <div class="profile-avatar">
                        <?php echo strtoupper(substr($student['first_name'] ?? 'A', 0, 1)); ?>
                    </div>
                    <h2>Basic Profile</h2>
                    <p>Manage your personal information and account settings</p>
                </div>

                <div class="profile-tabs">
                    <button class="tab-btn active">Personal Information</button>
                    <button class="tab-btn">Guardian Information</button>
                    <button class="tab-btn">Educational Background</button>
                    <button class="tab-btn">Change Password</button>
                </div>

                <div class="profile-grid">
                    <div class="info-group">
                        <div class="info-label">Username</div>
                        <div class="info-value">arbs@student</div>
                    </div>
                    
                    <div class="info-group">
                        <div class="info-label">First Name</div>
                        <div class="info-value">Arby</div>
                    </div>
                    
                    <div class="info-group">
                        <div class="info-label">Middle Name</div>
                        <div class="info-value">Castro</div>
                    </div>
                    
                    <div class="info-group">
                        <div class="info-label">Last Name</div>
                        <div class="info-value">Mungcal</div>
                    </div>
                    
                    <div class="info-group">
                        <div class="info-label">Phone Number</div>
                        <div class="info-value">943181256</div>
                    </div>
                    
                    <div class="info-group">
                        <div class="info-label">Email Address</div>
                        <div class="info-value">arbs@gmail.com</div>
                    </div>
                    
                    <div class="info-group">
                        <div class="info-label">Sex</div>
                        <div class="info-value">Male</div>
                    </div>
                    
                    <div class="info-group">
                        <div class="info-label">Birthdate</div>
                        <div class="info-value">08/30/2005</div>
                    </div>
                    
                    <div class="info-group" style="grid-column: span 2;">
                        <div class="info-label">Home Address</div>
                        <div class="info-value">Campo Venzon, Arayat, Pampanga</div>
                    </div>
                </div>

                <div style="text-align: center; margin-top: 30px;">
                    <button style="padding: 12px 30px; background: var(--primary-blue); color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 8px;">
                        <i class="fas fa-edit"></i> Edit Profile
                    </button>
                </div>
            </div>

        <?php elseif ($current_page == 'grades'): ?>
            <!-- E-GRADES PAGE -->
            <div class="grades-container">
                <div class="grades-header">
                    <h2>E-grades</h2>
                </div>

                <div class="student-info">
                    <div class="info-item">
                        <div class="label">Name</div>
                        <div class="value">Mungcal, Arby Castro</div>
                    </div>
                    <div class="info-item">
                        <div class="label">Course</div>
                        <div class="value">BS INFORMATION TECHNOLOGY</div>
                    </div>
                    <div class="info-item">
                        <div class="label">Year & Section</div>
                        <div class="value">III - A</div>
                    </div>
                    <div class="info-item">
                        <div class="label">Status</div>
                        <div class="value">
                            <span class="status-badge status-enrolled">Enrolled</span>
                        </div>
                    </div>
                </div>

                <table class="grades-table">
                    <thead>
                        <tr>
                            <th>Subject</th>
                            <th>Instructor</th>
                            <th>Prelim</th>
                            <th>Midterm</th>
                            <th>Finals</th>
                            <th>Average</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Web Development</td>
                            <td>Prof. John Smith</td>
                            <td>1.25</td>
                            <td>1.50</td>
                            <td>1.00</td>
                            <td>1.25</td>
                            <td><span style="color: green; font-weight: 600;">PASSED</span></td>
                        </tr>
                        <tr>
                            <td>Database Management</td>
                            <td>Prof. Maria Garcia</td>
                            <td>1.50</td>
                            <td>1.25</td>
                            <td>1.00</td>
                            <td>1.25</td>
                            <td><span style="color: green; font-weight: 600;">PASSED</span></td>
                        </tr>
                        <tr>
                            <td>Networking</td>
                            <td>Prof. Robert Lee</td>
                            <td>1.75</td>
                            <td>2.00</td>
                            <td>1.50</td>
                            <td>1.75</td>
                            <td><span style="color: green; font-weight: 600;">PASSED</span></td>
                        </tr>
                        <tr>
                            <td>Software Engineering</td>
                            <td>Prof. Sarah Johnson</td>
                            <td>1.00</td>
                            <td>1.25</td>
                            <td>1.00</td>
                            <td>1.08</td>
                            <td><span style="color: green; font-weight: 600;">PASSED</span></td>
                        </tr>
                        <tr>
                            <td>Data Structures</td>
                            <td>Prof. Michael Brown</td>
                            <td>2.00</td>
                            <td>1.75</td>
                            <td>1.50</td>
                            <td>1.75</td>
                            <td><span style="color: green; font-weight: 600;">PASSED</span></td>
                        </tr>
                    </tbody>
                </table>

                <div style="margin-top: 30px; padding: 20px; background: #f8f9fa; border-radius: 8px;">
                    <h4 style="color: var(--primary-blue); margin-bottom: 15px;">Grading System Legend</h4>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                        <div>
                            <strong>1.00 - 1.50:</strong> Excellent
                        </div>
                        <div>
                            <strong>1.51 - 2.00:</strong> Very Good
                        </div>
                        <div>
                            <strong>2.01 - 2.50:</strong> Good
                        </div>
                        <div>
                            <strong>2.51 - 3.00:</strong> Satisfactory
                        </div>
                        <div>
                            <strong>3.01 - 5.00:</strong> Failed
                        </div>
                    </div>
                </div>
            </div>

        <?php elseif ($current_page == 'schedule'): ?>
            <!-- SCHEDULE PAGE -->
            <div class="profile-container">
                <div class="profile-header">
                    <h2>Class Schedule</h2>
                    <p>Academic Year 2024-2025 | Semester 1</p>
                </div>

                <div style="overflow-x: auto;">
                    <table class="grades-table">
                        <thead>
                            <tr>
                                <th>Time</th>
                                <th>Monday</th>
                                <th>Tuesday</th>
                                <th>Wednesday</th>
                                <th>Thursday</th>
                                <th>Friday</th>
                                <th>Saturday</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>7:00 - 8:30</td>
                                <td>Web Development<br><small>Room 101</small></td>
                                <td>Networking<br><small>Room 201</small></td>
                                <td>Web Development<br><small>Room 101</small></td>
                                <td>Networking<br><small>Room 201</small></td>
                                <td>Research<br><small>Room 301</small></td>
                                <td>-</td>
                            </tr>
                            <tr>
                                <td>8:30 - 10:00</td>
                                <td>Database Management<br><small>Room 102</small></td>
                                <td>Software Engineering<br><small>Room 202</small></td>
                                <td>Database Management<br><small>Room 102</small></td>
                                <td>Software Engineering<br><small>Room 202</small></td>
                                <td>Elective<br><small>Room 302</small></td>
                                <td>-</td>
                            </tr>
                            <tr>
                                <td>10:00 - 11:30</td>
                                <td>Lunch Break</td>
                                <td>Lunch Break</td>
                                <td>Lunch Break</td>
                                <td>Lunch Break</td>
                                <td>Lunch Break</td>
                                <td>-</td>
                            </tr>
                            <tr>
                                <td>1:00 - 2:30</td>
                                <td>Data Structures<br><small>Room 103</small></td>
                                <td>Elective<br><small>Room 203</small></td>
                                <td>Data Structures<br><small>Room 103</small></td>
                                <td>Elective<br><small>Room 203</small></td>
                                <td>PE<br><small>Gym</small></td>
                                <td>-</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        <?php elseif ($current_page == 'announcements'): ?>
            <!-- ANNOUNCEMENTS PAGE -->
            <div class="profile-container">
                <div class="profile-header">
                    <h2>Announcements</h2>
                    <p>Latest updates and important notices</p>
                </div>

                <div class="announcements-list">
                    <div class="announcement-item">
                        <div class="announcement-date">November 20, 2024</div>
                        <div class="announcement-title">Final Examination Schedule</div>
                        <p>The final examination schedule for Semester 1 has been posted. Please check your student portal for your specific schedule. All exams will be held in your regular classrooms unless otherwise specified.</p>
                    </div>
                    
                    <div class="announcement-item">
                        <div class="announcement-date">November 18, 2024</div>
                        <div class="announcement-title">Library Extended Hours</div>
                        <p>During the final examination period (Dec 1-15), the library will be open until 10:00 PM from Monday to Saturday. Sunday hours remain 9:00 AM - 5:00 PM.</p>
                    </div>
                    
                    <div class="announcement-item">
                        <div class="announcement-date">November 15, 2024</div>
                        <div class="announcement-title">Midterm Examination Schedule Released</div>
                        <p>Check your student portal for the complete midterm exam schedule. All exams will be held in your regular classrooms.</p>
                    </div>
                    
                    <div class="announcement-item">
                        <div class="announcement-date">November 10, 2024</div>
                        <div class="announcement-title">Tuition Fee Payment Deadline</div>
                        <p>Reminder: Tuition fee payment for the current semester is due on November 30, 2024. Late payments will incur a penalty fee.</p>
                    </div>
                    
                    <div class="announcement-item">
                        <div class="announcement-date">November 5, 2024</div>
                        <div class="announcement-title">Student Organization Fair</div>
                        <p>Join us for the Annual Student Organization Fair on November 25, 2024, at the Student Center from 9:00 AM to 4:00 PM. Meet representatives from various clubs and organizations.</p>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- FOOTER -->
    <div class="footer">
        <p>&copy; 2024 Arayat Institute - Digital Enrollment System. All rights reserved.</p>
        <p style="margin-top: 5px; font-size: 0.8rem;">Student Portal v2.0</p>
    </div>

    <script>
        // Tab functionality for profile page
        document.querySelectorAll('.tab-btn').forEach(button => {
            button.addEventListener('click', function() {
                // Remove active class from all buttons
                document.querySelectorAll('.tab-btn').forEach(btn => {
                    btn.classList.remove('active');
                });
                // Add active class to clicked button
                this.classList.add('active');
                
                // Here you would typically load the corresponding tab content
                console.log('Switching to tab:', this.textContent);
            });
        });

        // Active navigation highlighting
        document.querySelectorAll('.nav-item').forEach(item => {
            if (item.classList.contains('active')) {
                item.addEventListener('click', function(e) {
                    e.preventDefault();
                });
            }
        });

        // Add hover effect to table rows
        document.querySelectorAll('.grades-table tr').forEach(row => {
            row.addEventListener('mouseenter', function() {
                this.style.backgroundColor = '#e8f0fe';
            });
            row.addEventListener('mouseleave', function() {
                this.style.backgroundColor = '';
            });
        });

        // Current date display
        const currentDate = new Date();
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        console.log('Welcome to Arayat Institute Student Portal');
        console.log('Current Date:', currentDate.toLocaleDateString('en-US', options));
    </script>
</body>
</html>