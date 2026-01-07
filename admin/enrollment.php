<?php
session_start();
require_once "../admin/db.php";

// Admin only
if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit;
}
// Approve schedule
if (isset($_GET['approve_schedule'])) {
    $id = (int) $_GET['approve_schedule'];

    $stmt = $conn->prepare("UPDATE enrollment_schedule SET status = 'approved' WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: enrollment.php");
    exit;
}

// Reject schedule
if (isset($_GET['reject_schedule'])) {
    $id = (int) $_GET['reject_schedule'];

    $stmt = $conn->prepare("UPDATE enrollment_schedule SET status = 'rejected' WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: enrollment.php");
    exit;
}

// Approve student
if (isset($_GET['approve_student'])) {
    $id = (int) $_GET['approve_student'];

    $stmt = $conn->prepare("UPDATE student_applications SET status = 'approved' WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: enrollment.php");
    exit;
}

// Reject student
if (isset($_GET['reject_student'])) {
    $id = (int) $_GET['reject_student'];

    $stmt = $conn->prepare("UPDATE student_applications SET status = 'rejected' WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: enrollment.php");
    exit;
}
// =======================
// ADD NEW SCHEDULE
// =======================
if (isset($_POST['add_schedule'])) {

    $date  = $_POST['schedule_date'];
    $time  = $_POST['schedule_time'];
    $slots = (int) $_POST['slot_limit'];

    $stmt = $conn->prepare("
        INSERT INTO enrollment_schedule (schedule_date, schedule_time, slot_limit)
        VALUES (?, ?, ?)
    ");
    $stmt->bind_param("ssi", $date, $time, $slots);
    $stmt->execute();

    header("Location: enrollment.php");
    exit;
}


$siteName = "HCC SYSTEM";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Enrollment Management | <?php echo $siteName; ?></title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
:root {
    --hccp-blue: #2c5aa0;
    --hccp-dark-blue: #1e4a8a;
    --hccp-gold: #ffcc00;
    --hccp-orange: #ff9900;
    --hccp-light-blue: #e8f0fe;
    --hccp-teal: #0b4f6c;
    --hccp-success: #28a745;
    --hccp-danger: #e53935;
    --hccp-warning: #ffc107;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

body {
    display: flex;
    min-height: 100vh;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
}

/* PAGE CONTENT - CENTERED */
.page-content {
    flex: 1;
    padding: 20px;
    margin-left: 240px;
    width: calc(100% - 240px);
    display: flex;
    flex-direction: column;
    align-items: center;
}

/* MAIN CONTENT CONTAINER */
.content-container {
    width: 100%;
    max-width: 1200px;
}

/* PAGE HEADER - CENTERED */
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
    padding-bottom: 20px;
    border-bottom: 2px solid #e0e6ef;
    width: 100%;
}

.page-header h1 {
    color: var(--hccp-blue);
    font-size: 2rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 12px;
}

.page-header h1 i {
    color: var(--hccp-gold);
    font-size: 1.8rem;
}

.header-actions {
    display: flex;
    gap: 12px;
}

.header-btn {
    padding: 10px 18px;
    background: white;
    color: var(--hccp-blue);
    border: 2px solid var(--hccp-blue);
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.95rem;
    box-shadow: 0 3px 10px rgba(0,0,0,0.05);
}

.header-btn:hover {
    background: var(--hccp-blue);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(44, 90, 160, 0.2);
}

.header-btn.primary {
    background: var(--hccp-blue);
    color: white;
    border-color: var(--hccp-blue);
}

.header-btn.primary:hover {
    background: var(--hccp-dark-blue);
    border-color: var(--hccp-dark-blue);
}

/* STATS OVERVIEW */
.stats-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 20px;
    margin-bottom: 25px;
    width: 100%;
}

.stat-card {
    background: white;
    padding: 22px;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    text-align: center;
    transition: transform 0.3s ease;
    border-top: 4px solid var(--hccp-blue);
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 18px rgba(0,0,0,0.1);
}

.stat-icon {
    font-size: 2.2rem;
    color: var(--hccp-blue);
    margin-bottom: 15px;
}

.stat-number {
    font-size: 1.9rem;
    font-weight: 700;
    color: var(--hccp-blue);
    margin: 10px 0;
}

.stat-label {
    color: #666;
    font-size: 0.95rem;
    font-weight: 600;
}

/* SECTION CARDS - CENTERED */
.section {
    background: white;
    padding: 25px;
    margin-bottom: 25px;
    border-radius: 10px;
    box-shadow: 0 6px 20px rgba(44, 90, 160, 0.08);
    width: 100%;
    border-top: 5px solid var(--hccp-blue);
    transition: transform 0.3s ease;
}

.section:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(44, 90, 160, 0.15);
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 2px solid #e0e6ef;
}

.section h2 {
    font-size: 1.4rem;
    color: var(--hccp-blue);
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 10px;
}

.section h2 i {
    color: var(--hccp-gold);
    font-size: 1.2rem;
}

.section-actions {
    display: flex;
    gap: 10px;
}

.section-btn {
    padding: 8px 16px;
    background: var(--hccp-light-blue);
    color: var(--hccp-blue);
    border: 2px solid var(--hccp-light-blue);
    border-radius: 6px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 0.9rem;
    display: flex;
    align-items: center;
    gap: 6px;
}

.section-btn:hover {
    background: var(--hccp-blue);
    color: white;
    border-color: var(--hccp-blue);
}

/* TABLE STYLING */
.table-container {
    background: white;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}

table {
    width: 100%;
    border-collapse: collapse;
}

thead {
    background: linear-gradient(to right, var(--hccp-blue), var(--hccp-dark-blue));
}

th {
    padding: 16px;
    color: white;
    font-weight: 600;
    text-align: left;
    font-size: 0.95rem;
    border: none;
}

th i {
    margin-right: 8px;
    font-size: 0.9rem;
}

td {
    padding: 15px;
    border-bottom: 1px solid #e0e6ef;
    color: #444;
    font-size: 0.95rem;
}

tr {
    transition: background-color 0.2s ease;
}

tr:hover {
    background-color: var(--hccp-light-blue);
}

/* STATUS BADGES */
.status-badge {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 600;
    display: inline-block;
}

.status-pending {
    background: linear-gradient(to right, #fff3cd, #ffeaa7);
    color: #856404;
    border: 1px solid #ffeaa7;
}

.status-enrolled {
    background: linear-gradient(to right, #d4edda, #c3e6cb);
    color: #155724;
    border: 1px solid #c3e6cb;
}

.status-approved {
    background: linear-gradient(to right, #e8f0fe, #d4e3fc);
    color: var(--hccp-blue);
    border: 1px solid #d4e3fc;
}

.status-rejected {
    background: linear-gradient(to right, #f8d7da, #f5c6cb);
    color: #721c24;
    border: 1px solid #f5c6cb;
}

/* ACTION BUTTONS */
.action-buttons {
    display: flex;
    gap: 8px;
}

.btn {
    padding: 8px 16px;
    border-radius: 6px;
    cursor: pointer;
    font-size: 0.9rem;
    border: none;
    font-weight: 600;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.btn.approve {
    background: linear-gradient(to right, var(--hccp-success), #218838);
    color: white;
    box-shadow: 0 3px 10px rgba(40, 167, 69, 0.2);
}

.btn.approve:hover {
    background: linear-gradient(to right, #218838, #1e7e34);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
}

.btn.reject {
    background: linear-gradient(to right, var(--hccp-danger), #d32f2f);
    color: white;
    box-shadow: 0 3px 10px rgba(229, 57, 53, 0.2);
}

.btn.reject:hover {
    background: linear-gradient(to right, #d32f2f, #c62828);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(229, 57, 53, 0.3);
}

.btn.view {
    background: linear-gradient(to right, #17a2b8, #138496);
    color: white;
    box-shadow: 0 3px 10px rgba(23, 162, 184, 0.2);
}

.btn.view:hover {
    background: linear-gradient(to right, #138496, #117a8b);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(23, 162, 184, 0.3);
}

/* COURSE BADGES */
.course-badge {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 600;
    display: inline-block;
}

.badge-bsit {
    background: linear-gradient(to right, #e8f0fe, #d4e3fc);
    color: var(--hccp-blue);
    border: 1px solid #d4e3fc;
}

.badge-bsed {
    background: linear-gradient(to right, #d4edda, #c3e6cb);
    color: var(--hccp-success);
    border: 1px solid #c3e6cb;
}

.badge-bsba {
    background: linear-gradient(to right, #fff3cd, #ffeaa7);
    color: #856404;
    border: 1px solid #ffeaa7;
}

/* DATE AND TIME STYLING */
.datetime-cell {
    font-weight: 600;
    color: var(--hccp-blue);
}

.datetime-cell small {
    display: block;
    font-weight: normal;
    color: #666;
    font-size: 0.85rem;
    margin-top: 4px;
}

/* RESPONSIVE DESIGN */
@media (max-width: 992px) {
    .page-content {
        margin-left: 70px;
        width: calc(100% - 70px);
        padding: 15px;
    }
    
    .content-container {
        max-width: 100%;
    }
    
    .section-header {
        flex-direction: column;
        gap: 15px;
        align-items: flex-start;
    }
    
    .section-actions {
        width: 100%;
        flex-wrap: wrap;
    }
    
    .section-btn {
        flex: 1;
        min-width: 120px;
        justify-content: center;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .btn {
        width: 100%;
        justify-content: center;
    }
}

@media (max-width: 768px) {
    .page-header {
        flex-direction: column;
        gap: 15px;
        align-items: center;
        text-align: center;
    }
    
    .page-header h1 {
        justify-content: center;
    }
    
    .header-actions {
        flex-wrap: wrap;
        justify-content: center;
    }
    
    .header-btn {
        flex: 1;
        min-width: 140px;
        justify-content: center;
    }
    
    .stats-container {
        grid-template-columns: 1fr;
        gap: 15px;
    }
    
    table {
        display: block;
        overflow-x: auto;
    }
    
    th, td {
        padding: 12px 8px;
        font-size: 0.9rem;
    }
}

/* Small screen adjustments */
@media (max-width: 480px) {
    .page-content {
        padding: 12px;
    }
    
    .page-header h1 {
        font-size: 1.6rem;
    }
    
    .stat-card {
        padding: 18px;
    }
    
    .section {
        padding: 20px;
    }
}

/* Center table content */
td:nth-child(2), /* Date column */
td:nth-child(3), /* Time column */
td:nth-child(4), /* Status column */
td:nth-child(5) { /* Action column */
    text-align: center;
}

th:nth-child(2),
th:nth-child(3),
th:nth-child(4),
th:nth-child(5) {
    text-align: center;
}

/* Center the action buttons */
th:last-child,
td:last-child {
    text-align: center;
}

td:last-child .action-buttons {
    justify-content: center;
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<?php require "../components/sidebar.php"; ?>

<!-- PAGE CONTENT -->
<div class="page-content">
    <div class="content-container">
    
        <!-- PAGE HEADER -->
        <div class="page-header">
            <h1><i class="fas fa-user-graduate"></i> Enrollment Management</h1>
            <div class="header-actions">
                <button class="header-btn" onclick="exportEnrollmentData()">
                    <i class="fas fa-download"></i> Export
                </button>
                <button class="header-btn primary" onclick="addNewEnrollment()">
                    <i class="fas fa-plus-circle"></i> New Enrollment
                </button>
            </div>
        </div>

        <!-- STATISTICS -->
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-number">24</div>
                <div class="stat-label">Pending Appointments</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-user-check"></i>
                </div>
                <div class="stat-number">18</div>
                <div class="stat-label">Approval Requests</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-number">156</div>
                <div class="stat-label">Total Enrolled</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-book"></i>
                </div>
                <div class="stat-number">45</div>
                <div class="stat-label">Active Subjects</div>
            </div>
        </div>

        <!-- ENROLLMENT SCHEDULING -->
        <div class="section">
            <div class="section-header">
                <h2><i class="fas fa-calendar-alt"></i> Enrollment Scheduling Appointment</h2>
                <div class="section-actions">
                    <button class="section-btn" onclick="viewAllSchedules()">
                        <i class="fas fa-list"></i> View All
                    </button>
                    <button class="btn add" onclick="openAddSchedule()">
    <i class="fas fa-plus"></i> Add Schedule
</button>

                </div>
            </div>
            
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th><i class="fas fa-user"></i> Student Name</th>
                            <th><i class="fas fa-calendar-day"></i> Preferred Date</th>
                            <th><i class="fas fa-clock"></i> Time Slot</th>
                            <th><i class="fas fa-phone"></i> Contact</th>
                            <th><i class="fas fa-info-circle"></i> Status</th>
                            <th><i class="fas fa-cogs"></i> Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <strong>Juan Dela Cruz</strong><br>
                                <small style="color: #666;">Student ID: 2026-001</small>
                            </td>
                            <td class="datetime-cell">
                                March 12, 2026<br>
                                <small>Wednesday</small>
                            </td>
                            <td class="datetime-cell">
                                10:00 AM<br>
                                <small>1 hour slot</small>
                            </td>
                            <td>09171234567</td>
                            <td><span class="status-badge status-pending">Pending Review</span></td>
                            <td>
                                <div class="action-buttons">
                                    <a class="btn approve"
                                                    href="?approve_schedule=1"
                                                    onclick="return confirm('Approve this schedule?')">
                                                    <i class="fas fa-check"></i> Approve
                                                    </a>

                                    <button class="btn view" onclick="viewScheduleDetails(1)">
                                        <i class="fas fa-eye"></i> View
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <strong>Maria Santos</strong><br>
                                <small style="color: #666;">Student ID: 2026-002</small>
                            </td>
                            <td class="datetime-cell">
                                March 13, 2026<br>
                                <small>Thursday</small>
                            </td>
                            <td class="datetime-cell">
                                2:30 PM<br>
                                <small>1 hour slot</small>
                            </td>
                            <td>09178889900</td>
                            <td><span class="status-badge status-pending">Awaiting Confirmation</span></td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn approve" onclick="approveSchedule(2)">
                                        <i class="fas fa-check"></i> Approve
                                    </button>
                                    <a class="btn reject"
   href="?reject_schedule=2"
   onclick="return confirm('Reject this schedule?')">
   <i class="fas fa-times"></i> Reject
</a>

                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <strong>Pedro Reyes</strong><br>
                                <small style="color: #666;">Student ID: 2026-003</small>
                            </td>
                            <td class="datetime-cell">
                                March 14, 2026<br>
                                <small>Friday</small>
                            </td>
                            <td class="datetime-cell">
                                9:00 AM<br>
                                <small>1 hour slot</small>
                            </td>
                            <td>09179998877</td>
                            <td><span class="status-badge status-approved">Confirmed</span></td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn view" onclick="viewScheduleDetails(3)">
                                        <i class="fas fa-eye"></i> View
                                    </button>
                                    <button class="btn" onclick="rescheduleAppointment(3)" style="background: linear-gradient(to right, #6c757d, #5a6268); color: white;">
                                        <i class="fas fa-calendar-plus"></i> Reschedule
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- STUDENT APPROVAL REQUEST -->
        <div class="section">
            <div class="section-header">
                <h2><i class="fas fa-user-check"></i> Student Approval Request</h2>
                <div class="section-actions">
                    <button class="section-btn" onclick="viewAllRequests()">
                        <i class="fas fa-list"></i> All Requests
                    </button>
                    <button class="section-btn" onclick="filterPendingRequests()">
                        <i class="fas fa-filter"></i> Pending Only
                    </button>
                </div>
            </div>
            
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th><i class="fas fa-user"></i> Student Name</th>
                            <th><i class="fas fa-id-card"></i> Student ID</th>
                            <th><i class="fas fa-book"></i> Course</th>
                            <th><i class="fas fa-graduation-cap"></i> Year Level</th>
                            <th><i class="fas fa-calendar"></i> Submission Date</th>
                            <th><i class="fas fa-cogs"></i> Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <strong>Pedro Reyes</strong><br>
                                <small style="color: #666;">New Applicant</small>
                            </td>
                            <td><strong>2026-003</strong></td>
                            <td><span class="course-badge badge-bsit">BSIT</span></td>
                            <td><strong>1st Year</strong></td>
                            <td>March 10, 2026</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn approve" onclick="approveStudent(3)">
                                        <i class="fas fa-check"></i> Approve
                                    </button>
                                    <button class="btn reject" onclick="rejectStudent(3)">
                                        <i class="fas fa-times"></i> Reject
                                    </button>
                                    <button class="btn view" onclick="viewStudentApplication(3)">
                                        <i class="fas fa-eye"></i> View
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <strong>Ana Cruz</strong><br>
                                <small style="color: #666;">Transfer Student</small>
                            </td>
                            <td><strong>2026-004</strong></td>
                            <td><span class="course-badge badge-bsed">BSED</span></td>
                            <td><strong>2nd Year</strong></td>
                            <td>March 11, 2026</td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn approve" onclick="approveStudent(4)">
                                        <i class="fas fa-check"></i> Approve
                                    </button>
                                    <button class="btn reject" onclick="rejectStudent(4)">
                                        <i class="fas fa-times"></i> Reject
                                    </button>
                                    <button class="btn view" onclick="viewStudentApplication(4)">
                                        <i class="fas fa-eye"></i> View
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- MASTERLIST -->
        <div class="section">
            <div class="section-header">
                <h2><i class="fas fa-list-alt"></i> Enrollment Masterlist</h2>
                <div class="section-actions">
                    <button class="section-btn" onclick="exportMasterlist()">
                        <i class="fas fa-file-export"></i> Export
                    </button>
                    <button class="section-btn" onclick="searchMasterlist()">
                        <i class="fas fa-search"></i> Search
                    </button>
                </div>
            </div>
            
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th><i class="fas fa-id-badge"></i> Student ID</th>
                            <th><i class="fas fa-user"></i> Name</th>
                            <th><i class="fas fa-book"></i> Course</th>
                            <th><i class="fas fa-graduation-cap"></i> Year Level</th>
                            <th><i class="fas fa-calendar"></i> Enrollment Date</th>
                            <th><i class="fas fa-info-circle"></i> Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>2026-001</strong></td>
                            <td>
                                <strong>Juan Dela Cruz</strong><br>
                                <small style="color: #666;">Regular Student</small>
                            </td>
                            <td><span class="course-badge badge-bsit">BS Information Technology</span></td>
                            <td><strong>1st Year</strong></td>
                            <td>March 1, 2026</td>
                            <td><span class="status-badge status-enrolled">Enrolled</span></td>
                        </tr>
                        <tr>
                            <td><strong>2025-045</strong></td>
                            <td>
                                <strong>Maria Santos</strong><br>
                                <small style="color: #666;">Honor Student</small>
                            </td>
                            <td><span class="course-badge badge-bsed">BS Education</span></td>
                            <td><strong>2nd Year</strong></td>
                            <td>Feb 28, 2026</td>
                            <td><span class="status-badge status-enrolled">Enrolled</span></td>
                        </tr>
                        <tr>
                            <td><strong>2025-078</strong></td>
                            <td>
                                <strong>John Smith</strong><br>
                                <small style="color: #666;">International Student</small>
                            </td>
                            <td><span class="course-badge badge-bsba">BS Business Admin</span></td>
                            <td><strong>3rd Year</strong></td>
                            <td>Feb 25, 2026</td>
                            <td><span class="status-badge status-approved">Approved</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- SUBJECTS -->
        <div class="section">
            <div class="section-header">
                <h2><i class="fas fa-book-open"></i> Subjects & Course Offerings</h2>
                <div class="section-actions">
                    <button class="section-btn" onclick="addNewSubject()">
                        <i class="fas fa-plus"></i> Add Subject
                    </button>
                    <button class="section-btn" onclick="manageInstructors()">
                        <i class="fas fa-chalkboard-teacher"></i> Manage Instructors
                    </button>
                </div>
            </div>
            
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th><i class="fas fa-hashtag"></i> Subject Code</th>
                            <th><i class="fas fa-book"></i> Subject Name</th>
                            <th><i class="fas fa-weight"></i> Units</th>
                            <th><i class="fas fa-clock"></i> Schedule</th>
                            <th><i class="fas fa-chalkboard-teacher"></i> Instructor</th>
                            <th><i class="fas fa-users"></i> Available Slots</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>IT101</strong></td>
                            <td>Introduction to Programming</td>
                            <td><strong>3</strong></td>
                            <td>MWF 8:00-9:30 AM</td>
                            <td>
                                <strong>Prof. Reyes</strong><br>
                                <small style="color: #666;">IT Department</small>
                            </td>
                            <td>
                                <span style="color: var(--hccp-success); font-weight: bold;">15/30</span><br>
                                <small style="color: #666;">50% filled</small>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>IT102</strong></td>
                            <td>Data Structures and Algorithms</td>
                            <td><strong>3</strong></td>
                            <td>TTH 10:00-11:30 AM</td>
                            <td>
                                <strong>Prof. Cruz</strong><br>
                                <small style="color: #666;">IT Department</small>
                            </td>
                            <td>
                                <span style="color: var(--hccp-warning); font-weight: bold;">28/30</span><br>
                                <small style="color: #666;">93% filled</small>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>ED101</strong></td>
                            <td>Principles of Teaching</td>
                            <td><strong>3</strong></td>
                            <td>MWF 1:00-2:30 PM</td>
                            <td>
                                <strong>Dr. Santos</strong><br>
                                <small style="color: #666;">Education Department</small>
                            </td>
                            <td>
                                <span style="color: var(--hccp-success); font-weight: bold;">20/25</span><br>
                                <small style="color: #666;">80% filled</small>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div> <!-- End content-container -->
</div> <!-- End page-content -->

<script>
// Action functions
function approveSchedule(scheduleId) {
    if (confirm(`Approve enrollment schedule #${scheduleId}?`)) {
        showNotification(`Schedule #${scheduleId} has been approved.`, 'success');
    }
}

function rejectSchedule(scheduleId) {
    if (confirm(`Reject enrollment schedule #${scheduleId}?`)) {
        showNotification(`Schedule #${scheduleId} has been rejected.`, 'info');
    }
}

function viewScheduleDetails(scheduleId) {
    showNotification(`Loading schedule details #${scheduleId}...`, 'info');
}

function approveStudent(studentId) {
    if (confirm(`Approve student application #${studentId}?`)) {
        showNotification(`Student #${studentId} has been approved.`, 'success');
    }
}

function rejectStudent(studentId) {
    if (confirm(`Reject student application #${studentId}?`)) {
        showNotification(`Student #${studentId} has been rejected.`, 'info');
    }
}

function viewStudentApplication(studentId) {
    showNotification(`Viewing application details for student #${studentId}...`, 'info');
}

function viewAllSchedules() {
    showNotification('Loading all enrollment schedules...', 'info');
}

function addNewSchedule() {
    showNotification('Opening new schedule form...', 'info');
}

function viewAllRequests() {
    showNotification('Loading all approval requests...', 'info');
}

function filterPendingRequests() {
    showNotification('Filtering pending requests only...', 'info');
}

function exportMasterlist() {
    showNotification('Exporting enrollment masterlist to Excel...', 'success');
}

function searchMasterlist() {
    showNotification('Opening search panel...', 'info');
}

function addNewSubject() {
    showNotification('Opening new subject form...', 'info');
}

function manageInstructors() {
    showNotification('Opening instructor management...', 'info');
}

function exportEnrollmentData() {
    showNotification('Exporting enrollment data to Excel...', 'success');
}

function addNewEnrollment() {
    showNotification('Opening new enrollment form...', 'info');
}

function rescheduleAppointment(appointmentId) {
    showNotification(`Rescheduling appointment #${appointmentId}...`, 'info');
}

// Notification function
function showNotification(message, type = 'info') {
    // Remove existing notification
    const existingNotification = document.querySelector('.notification');
    if (existingNotification) {
        existingNotification.remove();
    }
    
    // Create new notification
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.innerHTML = `
        <div style="
            position: fixed;
            top: 15px;
            right: 15px;
            background: ${type === 'success' ? '#d4edda' : type === 'error' ? '#f8d7da' : '#d1ecf1'};
            color: ${type === 'success' ? '#155724' : type === 'error' ? '#721c24' : '#0c5460'};
            padding: 12px 20px;
            border-radius: 6px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.15);
            border-left: 3px solid ${type === 'success' ? '#28a745' : type === 'error' ? '#e53935' : '#17a2b8'};
            z-index: 9999;
            display: flex;
            align-items: center;
            gap: 8px;
            animation: slideIn 0.3s ease;
            font-size: 0.9rem;
        ">
            <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'}"></i>
            ${message}
        </div>
    `;
    
    document.body.appendChild(notification);
    
    // Auto-remove after 3 seconds
    setTimeout(() => {
        notification.remove();
    }, 3000);
}

// Add hover effects to table rows
document.addEventListener('DOMContentLoaded', function() {
    const tableRows = document.querySelectorAll('table tbody tr');
    tableRows.forEach(row => {
        row.addEventListener('mouseenter', function() {
            this.style.backgroundColor = 'var(--hccp-light-blue)';
        });
        
        row.addEventListener('mouseleave', function() {
            this.style.backgroundColor = '';
        });
    });
});
function openAddSchedule() {
    document.getElementById("addScheduleModal").style.display = "flex";
}

function closeAddSchedule() {
    document.getElementById("addScheduleModal").style.display = "none";
}
</script>
<!-- ADD SCHEDULE MODAL -->
<div class="modal" id="addScheduleModal">
    <div class="modal-content">
        <h2>Add Enrollment Schedule</h2>

        <form method="POST">
            <input type="date" name="schedule_date" required>
            <input type="time" name="schedule_time" required>
            <input type="number" name="slot_limit" placeholder="Number of Slots" required>

            <button type="submit" name="add_schedule">
                <i class="fas fa-save"></i> Save Schedule
            </button>
        </form>

        <div class="close" onclick="closeAddSchedule()">Cancel</div>
    </div>
</div>


</body>
</html>