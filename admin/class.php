<?php

$siteName = "HCC SYSTEM";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Class Management | <?php echo $siteName; ?></title>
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
    --hccp-info: #17a2b8;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

body {
    display: flex;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    min-height: 100vh;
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

/* FILTER SECTION - CENTERED */
.filter-section {
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(44, 90, 160, 0.08);
    margin-bottom: 25px;
    width: 100%;
    border-top: 5px solid var(--hccp-blue);
}

.filter-title {
    color: var(--hccp-blue);
    font-size: 1.3rem;
    font-weight: 600;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.filter-title i {
    color: var(--hccp-gold);
}

.filter-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 20px;
}

.filter-group {
    margin-bottom: 15px;
}

.filter-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #444;
    font-size: 0.95rem;
}

.filter-select {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid #e0e6ef;
    border-radius: 8px;
    font-size: 1rem;
    color: #444;
    cursor: pointer;
    transition: all 0.3s ease;
    background: white;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%232c5aa0' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 16px center;
    background-size: 16px;
}

.filter-select:focus {
    outline: none;
    border-color: var(--hccp-blue);
    box-shadow: 0 0 0 3px rgba(44, 90, 160, 0.1);
}

.filter-actions {
    display: flex;
    gap: 15px;
    justify-content: flex-end;
    padding-top: 15px;
    border-top: 1px solid #e0e6ef;
}

.filter-btn {
    padding: 12px 25px;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 1rem;
}

.filter-btn.primary {
    background: linear-gradient(to right, var(--hccp-blue), var(--hccp-dark-blue));
    color: white;
    box-shadow: 0 4px 12px rgba(44, 90, 160, 0.2);
}

.filter-btn.primary:hover {
    background: linear-gradient(to right, var(--hccp-dark-blue), #153a70);
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(44, 90, 160, 0.3);
}

.filter-btn.secondary {
    background: linear-gradient(to right, #6c757d, #5a6268);
    color: white;
    box-shadow: 0 4px 12px rgba(108, 117, 125, 0.2);
}

.filter-btn.secondary:hover {
    background: linear-gradient(to right, #5a6268, #484e54);
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(108, 117, 125, 0.3);
}

/* TABLE SECTION - CENTERED */
.table-section {
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 6px 20px rgba(44, 90, 160, 0.08);
    width: 100%;
    margin-bottom: 30px;
}

.table-header {
    padding: 20px;
    background: linear-gradient(to right, var(--hccp-blue), var(--hccp-dark-blue));
    color: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.table-header h3 {
    font-size: 1.3rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
}

.table-header h3 i {
    color: var(--hccp-gold);
}

.table-search {
    position: relative;
    width: 300px;
}

.table-search input {
    width: 100%;
    padding: 10px 16px 10px 40px;
    border: 2px solid rgba(255, 255, 255, 0.3);
    border-radius: 6px;
    background: rgba(255, 255, 255, 0.1);
    color: white;
    font-size: 0.95rem;
    transition: all 0.3s ease;
}

.table-search input:focus {
    outline: none;
    border-color: white;
    background: rgba(255, 255, 255, 0.2);
}

.table-search input::placeholder {
    color: rgba(255, 255, 255, 0.7);
}

.table-search i {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: rgba(255, 255, 255, 0.7);
}

/* TABLE STYLING */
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
    font-size: 1rem;
    border: none;
}

th i {
    margin-right: 8px;
    font-size: 0.95rem;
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

/* STUDENT INFO */
.student-info {
    display: flex;
    align-items: center;
    gap: 12px;
}

.student-avatar {
    width: 40px;
    height: 40px;
    background: var(--hccp-light-blue);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--hccp-blue);
    font-weight: 600;
    font-size: 1.1rem;
}

.student-details h4 {
    font-weight: 600;
    color: var(--hccp-blue);
    margin-bottom: 3px;
}

.student-details p {
    color: #666;
    font-size: 0.85rem;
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

/* ACTION BUTTONS */
.action-buttons {
    display: flex;
    gap: 8px;
}

.action-btn {
    padding: 8px 14px;
    border: none;
    border-radius: 6px;
    font-size: 0.9rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    min-width: 100px;
    justify-content: center;
}

.btn-view {
    background: linear-gradient(to right, var(--hccp-info), #138496);
    color: white;
}

.btn-view:hover {
    background: linear-gradient(to right, #138496, #117a8b);
    transform: translateY(-2px);
    box-shadow: 0 3px 10px rgba(23, 162, 184, 0.3);
}

.btn-edit {
    background: linear-gradient(to right, #ffc107, #e0a800);
    color: #212529;
}

.btn-edit:hover {
    background: linear-gradient(to right, #e0a800, #d39e00);
    transform: translateY(-2px);
    box-shadow: 0 3px 10px rgba(255, 193, 7, 0.3);
}

.btn-attendance {
    background: linear-gradient(to right, #6f42c1, #5a32a3);
    color: white;
}

.btn-attendance:hover {
    background: linear-gradient(to right, #5a32a3, #4a2b8c);
    transform: translateY(-2px);
    box-shadow: 0 3px 10px rgba(111, 66, 193, 0.3);
}

/* EMPTY STATE */
.empty-state {
    text-align: center;
    padding: 50px 20px;
    color: #666;
}

.empty-state i {
    font-size: 3.5rem;
    color: #adb5bd;
    margin-bottom: 20px;
}

.empty-state h4 {
    font-size: 1.3rem;
    color: #444;
    margin-bottom: 10px;
}

.empty-state p {
    font-size: 1rem;
    margin-bottom: 25px;
    max-width: 400px;
    margin-left: auto;
    margin-right: auto;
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
    
    .filter-grid {
        grid-template-columns: 1fr;
    }
    
    .table-header {
        flex-direction: column;
        gap: 15px;
        align-items: stretch;
    }
    
    .table-search {
        width: 100%;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .action-btn {
        width: 100%;
        min-width: auto;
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
    
    .filter-actions {
        flex-direction: column;
    }
    
    .filter-btn {
        width: 100%;
        justify-content: center;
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
    
    .filter-section {
        padding: 20px;
    }
}

/* Center table content */
td:nth-child(3), /* Course column */
td:nth-child(4), /* Year column */
td:nth-child(5) { /* Section column */
    text-align: center;
}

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
            <h1><i class="fas fa-chalkboard-teacher"></i> Class Management</h1>
            <div class="header-actions">
                <button class="header-btn" onclick="exportClassData()">
                    <i class="fas fa-download"></i> Export
                </button>
                <button class="header-btn primary" onclick="addNewClass()">
                    <i class="fas fa-plus-circle"></i> New Class
                </button>
            </div>
        </div>

        <!-- STATISTICS -->
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-number">156</div>
                <div class="stat-label">Total Students</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-chalkboard"></i>
                </div>
                <div class="stat-number">12</div>
                <div class="stat-label">Active Classes</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <div class="stat-number">8</div>
                <div class="stat-label">Courses Offered</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-user-check"></i>
                </div>
                <div class="stat-number">94%</div>
                <div class="stat-label">Attendance Rate</div>
            </div>
        </div>

        <!-- FILTER SECTION -->
        <div class="filter-section">
            <div class="filter-title">
                <i class="fas fa-filter"></i> Filter Classes
            </div>
            
            <div class="filter-grid">
                <div class="filter-group">
                    <label for="courseFilter"><i class="fas fa-book"></i> Course</label>
                    <select class="filter-select" id="courseFilter">
                        <option value="">All Courses</option>
                        <option value="bsit">BS Information Technology</option>
                        <option value="bscs">BS Computer Science</option>
                        <option value="bsed">BS Education</option>
                        <option value="bsba">BS Business Administration</option>
                        <option value="bspsy">BS Psychology</option>
                        <option value="bsn">BS Nursing</option>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label for="yearFilter"><i class="fas fa-calendar-alt"></i> Year Level</label>
                    <select class="filter-select" id="yearFilter">
                        <option value="">All Year Levels</option>
                        <option value="1">First Year</option>
                        <option value="2">Second Year</option>
                        <option value="3">Third Year</option>
                        <option value="4">Fourth Year</option>
                        <option value="5">Fifth Year</option>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label for="sectionFilter"><i class="fas fa-layer-group"></i> Section</label>
                    <select class="filter-select" id="sectionFilter">
                        <option value="">All Sections</option>
                        <option value="A">Section A</option>
                        <option value="B">Section B</option>
                        <option value="C">Section C</option>
                        <option value="D">Section D</option>
                        <option value="E">Section E</option>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label for="semesterFilter"><i class="fas fa-calendar"></i> Semester</label>
                    <select class="filter-select" id="semesterFilter">
                        <option value="">All Semesters</option>
                        <option value="1">1st Semester</option>
                        <option value="2">2nd Semester</option>
                        <option value="summer">Summer Term</option>
                    </select>
                </div>
            </div>
            
            <div class="filter-actions">
                <button class="filter-btn secondary" onclick="clearFilters()">
                    <i class="fas fa-eraser"></i> Clear Filters
                </button>
                <button class="filter-btn primary" onclick="applyFilters()">
                    <i class="fas fa-search"></i> Search Classes
                </button>
            </div>
        </div>

        <!-- CLASS TABLE SECTION -->
        <div class="table-section">
            <div class="table-header">
                <h3><i class="fas fa-list-alt"></i> Class List</h3>
                <div class="table-search">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Search students by name or ID...">
                </div>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th><i class="fas fa-user"></i> Student</th>
                        <th><i class="fas fa-id-card"></i> Student ID</th>
                        <th><i class="fas fa-book"></i> Course</th>
                        <th><i class="fas fa-calendar-alt"></i> Year</th>
                        <th><i class="fas fa-layer-group"></i> Section</th>
                        <th><i class="fas fa-cogs"></i> Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <div class="student-info">
                                <div class="student-avatar">JD</div>
                                <div class="student-details">
                                    <h4>Juan Dela Cruz</h4>
                                    <p>Regular Student</p>
                                </div>
                            </div>
                        </td>
                        <td><strong>2025-001</strong></td>
                        <td><span class="course-badge badge-bsit">BSIT</span></td>
                        <td><strong>1st Year</strong></td>
                        <td><span style="font-weight: 600; color: var(--hccp-blue);">A</span></td>
                        <td>
                            <div class="action-buttons">
                                <button class="action-btn btn-view" onclick="viewGrades('2025-001')">
                                    <i class="fas fa-chart-line"></i> Grades
                                </button>
                                <button class="action-btn btn-attendance" onclick="viewAttendance('2025-001')">
                                    <i class="fas fa-clipboard-check"></i> Attendance
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="student-info">
                                <div class="student-avatar">MS</div>
                                <div class="student-details">
                                    <h4>Maria Santos</h4>
                                    <p>Honor Student</p>
                                </div>
                            </div>
                        </td>
                        <td><strong>2025-002</strong></td>
                        <td><span class="course-badge badge-bsed">BSED</span></td>
                        <td><strong>2nd Year</strong></td>
                        <td><span style="font-weight: 600; color: var(--hccp-blue);">B</span></td>
                        <td>
                            <div class="action-buttons">
                                <button class="action-btn btn-view" onclick="viewGrades('2025-002')">
                                    <i class="fas fa-chart-line"></i> Grades
                                </button>
                                <button class="action-btn btn-edit" onclick="editStudent('2025-002')">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="student-info">
                                <div class="student-avatar">PR</div>
                                <div class="student-details">
                                    <h4>Pedro Reyes</h4>
                                    <p>Scholar</p>
                                </div>
                            </div>
                        </td>
                        <td><strong>2025-003</strong></td>
                        <td><span class="course-badge badge-bsba">BSBA</span></td>
                        <td><strong>3rd Year</strong></td>
                        <td><span style="font-weight: 600; color: var(--hccp-blue);">C</span></td>
                        <td>
                            <div class="action-buttons">
                                <button class="action-btn btn-view" onclick="viewGrades('2025-003')">
                                    <i class="fas fa-chart-line"></i> Grades
                                </button>
                                <button class="action-btn btn-attendance" onclick="viewAttendance('2025-003')">
                                    <i class="fas fa-clipboard-check"></i> Attendance
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="student-info">
                                <div class="student-avatar">AC</div>
                                <div class="student-details">
                                    <h4>Ana Cruz</h4>
                                    <p>Regular Student</p>
                                </div>
                            </div>
                        </td>
                        <td><strong>2025-004</strong></td>
                        <td><span class="course-badge badge-bsit">BSIT</span></td>
                        <td><strong>1st Year</strong></td>
                        <td><span style="font-weight: 600; color: var(--hccp-blue);">A</span></td>
                        <td>
                            <div class="action-buttons">
                                <button class="action-btn btn-view" onclick="viewGrades('2025-004')">
                                    <i class="fas fa-chart-line"></i> Grades
                                </button>
                                <button class="action-btn btn-edit" onclick="editStudent('2025-004')">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
            
            <!-- PAGINATION (Optional) -->
            <div style="padding: 20px; border-top: 1px solid #e0e6ef; display: flex; justify-content: center; gap: 10px;">
                <button class="header-btn" style="padding: 8px 16px; font-size: 0.9rem;">
                    <i class="fas fa-chevron-left"></i> Previous
                </button>
                <span style="padding: 8px 16px; color: #666; font-weight: 600;">Page 1 of 5</span>
                <button class="header-btn primary" style="padding: 8px 16px; font-size: 0.9rem;">
                    Next <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </div>

    </div> <!-- End content-container -->
</div> <!-- End page-content -->

<script>
// Filter functions
function applyFilters() {
    const course = document.getElementById('courseFilter').value;
    const year = document.getElementById('yearFilter').value;
    const section = document.getElementById('sectionFilter').value;
    const semester = document.getElementById('semesterFilter').value;
    
    const filters = [];
    if (course) filters.push(`Course: ${course.toUpperCase()}`);
    if (year) filters.push(`Year: ${year}`);
    if (section) filters.push(`Section: ${section}`);
    if (semester) filters.push(`Semester: ${semester}`);
    
    const message = filters.length > 0 
        ? `Applying filters: ${filters.join(', ')}`
        : 'Showing all classes';
    
    showNotification(message, 'info');
}

function clearFilters() {
    document.querySelectorAll('.filter-select').forEach(select => {
        select.value = '';
    });
    showNotification('All filters cleared', 'info');
}

// Action functions
function viewGrades(studentId) {
    showNotification(`Viewing grades for student ${studentId}...`, 'info');
    // Implement grade viewing functionality
}

function viewAttendance(studentId) {
    showNotification(`Viewing attendance for student ${studentId}...`, 'info');
    // Implement attendance viewing functionality
}

function editStudent(studentId) {
    showNotification(`Editing student ${studentId}...`, 'info');
    // Implement student editing functionality
}

function exportClassData() {
    showNotification('Exporting class data to Excel...', 'success');
}

function addNewClass() {
    showNotification('Opening new class form...', 'info');
    // Implement new class functionality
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

// Search functionality
document.querySelector('.table-search input').addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const rows = document.querySelectorAll('table tbody tr');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(searchTerm) ? '' : 'none';
    });
});

// Initialize filter select styling
document.querySelectorAll('.filter-select').forEach(select => {
    select.addEventListener('focus', function() {
        this.style.borderColor = 'var(--hccp-blue)';
    });
    
    select.addEventListener('blur', function() {
        this.style.borderColor = '#e0e6ef';
    });
});
</script>

</body>
</html>