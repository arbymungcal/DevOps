<?php

$siteName = "HCC SYSTEM";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Inbox | <?php echo $siteName; ?></title>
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
    --hccp-purple: #6f42c1;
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

.header-btn.danger {
    background: var(--hccp-danger);
    color: white;
    border-color: var(--hccp-danger);
}

.header-btn.danger:hover {
    background: #d32f2f;
    border-color: #d32f2f;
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

/* FILTER BAR */
.filter-bar {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    margin-bottom: 25px;
    width: 100%;
    display: flex;
    gap: 15px;
    align-items: center;
    border-left: 4px solid var(--hccp-gold);
}

.filter-group {
    display: flex;
    align-items: center;
    gap: 10px;
}

.filter-label {
    font-weight: 600;
    color: #444;
    font-size: 0.95rem;
}

.filter-select {
    padding: 10px 16px;
    border: 2px solid #e0e6ef;
    border-radius: 8px;
    background: white;
    font-size: 0.95rem;
    color: #444;
    cursor: pointer;
    min-width: 150px;
    transition: all 0.3s ease;
}

.filter-select:focus {
    outline: none;
    border-color: var(--hccp-blue);
    box-shadow: 0 0 0 3px rgba(44, 90, 160, 0.1);
}

.filter-search {
    flex: 1;
    position: relative;
}

.filter-search input {
    width: 100%;
    padding: 10px 16px 10px 40px;
    border: 2px solid #e0e6ef;
    border-radius: 8px;
    font-size: 0.95rem;
    transition: all 0.3s ease;
}

.filter-search input:focus {
    outline: none;
    border-color: var(--hccp-blue);
    box-shadow: 0 0 0 3px rgba(44, 90, 160, 0.1);
}

.filter-search i {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #666;
}

/* MESSAGE TABLE SECTION */
.message-section {
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 6px 20px rgba(44, 90, 160, 0.08);
    width: 100%;
    margin-bottom: 30px;
}

.section-header {
    padding: 20px;
    background: linear-gradient(to right, var(--hccp-blue), var(--hccp-dark-blue));
    color: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.section-header h3 {
    font-size: 1.3rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
}

.section-header h3 i {
    color: var(--hccp-gold);
}

.section-actions {
    display: flex;
    gap: 10px;
}

.section-btn {
    padding: 8px 16px;
    background: rgba(255, 255, 255, 0.15);
    color: white;
    border: 2px solid rgba(255, 255, 255, 0.3);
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
    background: rgba(255, 255, 255, 0.25);
    border-color: white;
    transform: translateY(-2px);
}

/* TABLE STYLING */
table {
    width: 100%;
    border-collapse: collapse;
}

thead {
    background: var(--hccp-light-blue);
}

th {
    padding: 16px;
    color: var(--hccp-blue);
    font-weight: 600;
    text-align: left;
    font-size: 0.95rem;
    border-bottom: 2px solid #e0e6ef;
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
    cursor: pointer;
}

tr:hover {
    background-color: var(--hccp-light-blue);
}

tr.unread-row {
    background-color: rgba(229, 57, 53, 0.05);
    font-weight: 600;
}

tr.unread-row:hover {
    background-color: rgba(229, 57, 53, 0.1);
}

/* SENDER INFO */
.sender-info {
    display: flex;
    align-items: center;
    gap: 12px;
}

.sender-avatar {
    width: 40px;
    height: 40px;
    background: var(--hccp-light-blue);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--hccp-blue);
    font-weight: 600;
    font-size: 1rem;
}

.sender-details h4 {
    font-weight: 600;
    color: var(--hccp-blue);
    margin-bottom: 3px;
}

.sender-details p {
    color: #666;
    font-size: 0.85rem;
}

/* EMAIL COLUMN */
.email-cell {
    color: var(--hccp-blue);
    font-weight: 500;
}

/* SUBJECT COLUMN */
.subject-cell {
    max-width: 250px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

/* DATE COLUMN */
.date-cell {
    color: #666;
    font-size: 0.9rem;
    white-space: nowrap;
}

/* STATUS BADGES */
.status-badge {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 600;
    display: inline-block;
}

.status-unread {
    background: linear-gradient(to right, var(--hccp-danger), #d32f2f);
    color: white;
}

.status-read {
    background: linear-gradient(to right, var(--hccp-success), #218838);
    color: white;
}

.status-replied {
    background: linear-gradient(to right, var(--hccp-info), #138496);
    color: white;
}

.status-urgent {
    background: linear-gradient(to right, var(--hccp-orange), #e69500);
    color: white;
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
    background: linear-gradient(to right, var(--hccp-blue), var(--hccp-dark-blue));
    color: white;
}

.btn-view:hover {
    background: linear-gradient(to right, var(--hccp-dark-blue), #153a70);
    transform: translateY(-2px);
    box-shadow: 0 3px 10px rgba(44, 90, 160, 0.3);
}

.btn-reply {
    background: linear-gradient(to right, var(--hccp-success), #218838);
    color: white;
}

.btn-reply:hover {
    background: linear-gradient(to right, #218838, #1e7e34);
    transform: translateY(-2px);
    box-shadow: 0 3px 10px rgba(40, 167, 69, 0.3);
}

.btn-delete {
    background: linear-gradient(to right, var(--hccp-danger), #d32f2f);
    color: white;
}

.btn-delete:hover {
    background: linear-gradient(to right, #d32f2f, #c62828);
    transform: translateY(-2px);
    box-shadow: 0 3px 10px rgba(229, 57, 53, 0.3);
}

.btn-archive {
    background: linear-gradient(to right, #6c757d, #5a6268);
    color: white;
}

.btn-archive:hover {
    background: linear-gradient(to right, #5a6268, #484e54);
    transform: translateY(-2px);
    box-shadow: 0 3px 10px rgba(108, 117, 125, 0.3);
}

/* EMPTY STATE */
.empty-state {
    text-align: center;
    padding: 60px 20px;
    color: #666;
}

.empty-state i {
    font-size: 4rem;
    color: #adb5bd;
    margin-bottom: 20px;
}

.empty-state h4 {
    font-size: 1.5rem;
    color: #444;
    margin-bottom: 15px;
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
    
    .filter-bar {
        flex-direction: column;
        align-items: stretch;
        gap: 15px;
    }
    
    .filter-search {
        width: 100%;
    }
    
    .section-header {
        flex-direction: column;
        gap: 15px;
        align-items: stretch;
    }
    
    .section-actions {
        flex-wrap: wrap;
        justify-content: center;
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
    
    .sender-info {
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
    }
    
    .sender-avatar {
        width: 35px;
        height: 35px;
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
    
    .filter-group {
        flex-direction: column;
        align-items: stretch;
    }
    
    .filter-select {
        width: 100%;
    }
}

/* Center table content */
td:nth-child(3), /* Subject column */
td:nth-child(4), /* Date column */
td:nth-child(5) { /* Status column */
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

/* Message preview styling */
.message-preview {
    color: #666;
    font-size: 0.9rem;
    margin-top: 5px;
    max-width: 300px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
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
            <h1><i class="fas fa-inbox"></i> Admin Inbox</h1>
            <div class="header-actions">
                <button class="header-btn danger" onclick="deleteAllRead()">
                    <i class="fas fa-trash-alt"></i> Delete Read
                </button>
                <button class="header-btn primary" onclick="composeMessage()">
                    <i class="fas fa-pen"></i> Compose
                </button>
            </div>
        </div>

        <!-- STATISTICS -->
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-envelope"></i>
                </div>
                <div class="stat-number">48</div>
                <div class="stat-label">Total Messages</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-envelope-open-text"></i>
                </div>
                <div class="stat-number">12</div>
                <div class="stat-label">Unread</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-reply"></i>
                </div>
                <div class="stat-number">8</div>
                <div class="stat-label">Replied</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-exclamation-circle"></i>
                </div>
                <div class="stat-number">5</div>
                <div class="stat-label">Urgent</div>
            </div>
        </div>

        <!-- FILTER BAR -->
        <div class="filter-bar">
            <div class="filter-group">
                <span class="filter-label"><i class="fas fa-filter"></i> Filter by:</span>
                <select class="filter-select" id="statusFilter" onchange="filterMessages()">
                    <option value="">All Status</option>
                    <option value="unread">Unread Only</option>
                    <option value="read">Read Only</option>
                    <option value="replied">Replied</option>
                    <option value="urgent">Urgent</option>
                </select>
            </div>
            
            <div class="filter-group">
                <select class="filter-select" id="categoryFilter" onchange="filterMessages()">
                    <option value="">All Categories</option>
                    <option value="enrollment">Enrollment</option>
                    <option value="academic">Academic</option>
                    <option value="financial">Financial</option>
                    <option value="technical">Technical</option>
                    <option value="general">General</option>
                </select>
            </div>
            
            <div class="filter-search">
                <i class="fas fa-search"></i>
                <input type="text" id="searchMessages" placeholder="Search messages by sender, subject, or content..." oninput="searchMessages()">
            </div>
            
            <button class="header-btn" onclick="clearFilters()">
                <i class="fas fa-eraser"></i> Clear
            </button>
        </div>

        <!-- MESSAGES TABLE -->
        <div class="message-section">
            <div class="section-header">
                <h3><i class="fas fa-comments"></i> Messages</h3>
                <div class="section-actions">
                    <button class="section-btn" onclick="refreshInbox()">
                        <i class="fas fa-sync-alt"></i> Refresh
                    </button>
                    <button class="section-btn" onclick="markAllAsRead()">
                        <i class="fas fa-envelope-open"></i> Mark All Read
                    </button>
                </div>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th><i class="fas fa-user"></i> Sender</th>
                        <th><i class="fas fa-at"></i> Email</th>
                        <th><i class="fas fa-tag"></i> Subject</th>
                        <th><i class="fas fa-calendar"></i> Date</th>
                        <th><i class="fas fa-info-circle"></i> Status</th>
                        <th><i class="fas fa-cogs"></i> Actions</th>
                    </tr>
                </thead>
                <tbody id="messagesTable">
                    <!-- Unread Message 1 -->
                    <tr class="unread-row" onclick="viewMessage(1)">
                        <td>
                            <div class="sender-info">
                                <div class="sender-avatar">JD</div>
                                <div class="sender-details">
                                    <h4>Juan Dela Cruz</h4>
                                    <p>Student Applicant</p>
                                </div>
                            </div>
                        </td>
                        <td class="email-cell">juan.dc@student.hccp.edu.ph</td>
                        <td class="subject-cell">
                            <strong>Enrollment Inquiry for BSIT Program</strong>
                            <div class="message-preview">Hello, I would like to inquire about the enrollment process for the BSIT program...</div>
                        </td>
                        <td class="date-cell">
                            <strong>Today</strong><br>
                            <small>10:30 AM</small>
                        </td>
                        <td><span class="status-badge status-unread">Unread</span></td>
                        <td>
                            <div class="action-buttons">
                                <button class="action-btn btn-view" onclick="viewMessage(1)">
                                    <i class="fas fa-eye"></i> View
                                </button>
                                <button class="action-btn btn-reply" onclick="replyToMessage(1)">
                                    <i class="fas fa-reply"></i> Reply
                                </button>
                            </div>
                        </td>
                    </tr>
                    
                    <!-- Urgent Message -->
                    <tr onclick="viewMessage(2)">
                        <td>
                            <div class="sender-info">
                                <div class="sender-avatar">MS</div>
                                <div class="sender-details">
                                    <h4>Maria Santos</h4>
                                    <p>2nd Year Student</p>
                                </div>
                            </div>
                        </td>
                        <td class="email-cell">maria.s@student.hccp.edu.ph</td>
                        <td class="subject-cell">
                            <strong>URGENT: Request for Requirements Submission Extension</strong>
                            <div class="message-preview">Due to medical reasons, I need an extension for submitting my requirements...</div>
                        </td>
                        <td class="date-cell">
                            <strong>Yesterday</strong><br>
                            <small>2:15 PM</small>
                        </td>
                        <td><span class="status-badge status-urgent">Urgent</span></td>
                        <td>
                            <div class="action-buttons">
                                <button class="action-btn btn-view" onclick="viewMessage(2)">
                                    <i class="fas fa-eye"></i> View
                                </button>
                                <button class="action-btn btn-reply" onclick="replyToMessage(2)">
                                    <i class="fas fa-reply"></i> Reply
                                </button>
                            </div>
                        </td>
                    </tr>
                    
                    <!-- Read Message -->
                    <tr onclick="viewMessage(3)">
                        <td>
                            <div class="sender-info">
                                <div class="sender-avatar">PR</div>
                                <div class="sender-details">
                                    <h4>Pedro Reyes</h4>
                                    <p>Prospective Student</p>
                                </div>
                            </div>
                        </td>
                        <td class="email-cell">pedro.r@gmail.com</td>
                        <td class="subject-cell">
                            <strong>Scholarship Opportunities Inquiry</strong>
                            <div class="message-preview">I would like to know what scholarship programs are available for incoming...</div>
                        </td>
                        <td class="date-cell">
                            <strong>Jan 02, 2026</strong><br>
                            <small>9:45 AM</small>
                        </td>
                        <td><span class="status-badge status-read">Read</span></td>
                        <td>
                            <div class="action-buttons">
                                <button class="action-btn btn-view" onclick="viewMessage(3)">
                                    <i class="fas fa-eye"></i> View
                                </button>
                                <button class="action-btn btn-archive" onclick="archiveMessage(3)">
                                    <i class="fas fa-archive"></i> Archive
                                </button>
                            </div>
                        </td>
                    </tr>
                    
                    <!-- Replied Message -->
                    <tr onclick="viewMessage(4)">
                        <td>
                            <div class="sender-info">
                                <div class="sender-avatar">AC</div>
                                <div class="sender-details">
                                    <h4>Ana Cruz</h4>
                                    <p>Parent</p>
                                </div>
                            </div>
                        </td>
                        <td class="email-cell">ana.cruz@email.com</td>
                        <td class="subject-cell">
                            <strong>Tuition Fee Payment Schedule</strong>
                            <div class="message-preview">Could you please provide the payment schedule for the upcoming semester...</div>
                        </td>
                        <td class="date-cell">
                            <strong>Jan 01, 2026</strong><br>
                            <small>11:20 AM</small>
                        </td>
                        <td><span class="status-badge status-replied">Replied</span></td>
                        <td>
                            <div class="action-buttons">
                                <button class="action-btn btn-view" onclick="viewMessage(4)">
                                    <i class="fas fa-eye"></i> View
                                </button>
                                <button class="action-btn btn-delete" onclick="deleteMessage(4)">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                    
                    <!-- Unread Message 2 -->
                    <tr class="unread-row" onclick="viewMessage(5)">
                        <td>
                            <div class="sender-info">
                                <div class="sender-avatar">JR</div>
                                <div class="sender-details">
                                    <h4>John Rivera</h4>
                                    <p>Faculty Member</p>
                                </div>
                            </div>
                        </td>
                        <td class="email-cell">john.r@hccp.edu.ph</td>
                        <td class="subject-cell">
                            <strong>Classroom Equipment Request</strong>
                            <div class="message-preview">Our classroom projector needs replacement. Requesting approval for new...</div>
                        </td>
                        <td class="date-cell">
                            <strong>Today</strong><br>
                            <small>8:45 AM</small>
                        </td>
                        <td><span class="status-badge status-unread">Unread</span></td>
                        <td>
                            <div class="action-buttons">
                                <button class="action-btn btn-view" onclick="viewMessage(5)">
                                    <i class="fas fa-eye"></i> View
                                </button>
                                <button class="action-btn btn-reply" onclick="replyToMessage(5)">
                                    <i class="fas fa-reply"></i> Reply
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div> <!-- End content-container -->
</div> <!-- End page-content -->

<script>
// Message management functions
function viewMessage(messageId) {
    event.stopPropagation(); // Prevent row click event
    showNotification(`Opening message #${messageId}...`, 'info');
    // In a real application, this would open a modal or redirect to message view
    markAsRead(messageId);
}

function replyToMessage(messageId) {
    event.stopPropagation();
    showNotification(`Opening reply form for message #${messageId}...`, 'info');
    // Open reply form/modal
}

function deleteMessage(messageId) {
    event.stopPropagation();
    if (confirm(`Are you sure you want to delete message #${messageId}?`)) {
        showNotification(`Message #${messageId} has been deleted.`, 'success');
        // Remove the row from the table
        const row = document.querySelector(`tr[onclick="viewMessage(${messageId})"]`);
        if (row) row.remove();
    }
}

function archiveMessage(messageId) {
    event.stopPropagation();
    showNotification(`Message #${messageId} has been archived.`, 'info');
    // Update message status in backend
}

function markAsRead(messageId) {
    const statusBadge = document.querySelector(`tr[onclick="viewMessage(${messageId})"] .status-badge`);
    if (statusBadge && statusBadge.classList.contains('status-unread')) {
        statusBadge.className = 'status-badge status-read';
        statusBadge.textContent = 'Read';
        // Remove unread row styling
        const row = document.querySelector(`tr[onclick="viewMessage(${messageId})"]`);
        row.classList.remove('unread-row');
    }
}

function markAllAsRead() {
    const unreadBadges = document.querySelectorAll('.status-unread');
    unreadBadges.forEach(badge => {
        badge.className = 'status-badge status-read';
        badge.textContent = 'Read';
    });
    
    const unreadRows = document.querySelectorAll('.unread-row');
    unreadRows.forEach(row => row.classList.remove('unread-row'));
    
    showNotification('All messages marked as read.', 'success');
}

function deleteAllRead() {
    if (confirm('Delete all read messages? This action cannot be undone.')) {
        const readRows = document.querySelectorAll('tr:not(.unread-row)');
        readRows.forEach(row => {
            if (row.querySelector('.status-read')) {
                row.remove();
            }
        });
        showNotification('All read messages have been deleted.', 'success');
    }
}

// Filter and search functions
function filterMessages() {
    const status = document.getElementById('statusFilter').value;
    const category = document.getElementById('categoryFilter').value;
    
    let filterMessage = 'Filtering messages';
    if (status) filterMessage += ` by status: ${status}`;
    if (category) filterMessage += ` by category: ${category}`;
    
    showNotification(filterMessage, 'info');
    // In a real app, this would filter the table rows
}

function searchMessages() {
    const searchTerm = document.getElementById('searchMessages').value.toLowerCase();
    const rows = document.querySelectorAll('#messagesTable tr');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(searchTerm) ? '' : 'none';
    });
}

function clearFilters() {
    document.getElementById('statusFilter').value = '';
    document.getElementById('categoryFilter').value = '';
    document.getElementById('searchMessages').value = '';
    
    // Show all rows
    const rows = document.querySelectorAll('#messagesTable tr');
    rows.forEach(row => row.style.display = '');
    
    showNotification('All filters cleared.', 'info');
}

// Other functions
function composeMessage() {
    showNotification('Opening compose message form...', 'info');
    // Open compose message modal/form
}

function refreshInbox() {
    showNotification('Refreshing inbox...', 'info');
    // Refresh messages from server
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

// Add click handlers for table rows
document.addEventListener('DOMContentLoaded', function() {
    const tableRows = document.querySelectorAll('table tbody tr');
    tableRows.forEach(row => {
        // Mark as read when row is clicked (except when clicking action buttons)
        row.addEventListener('click', function(e) {
            // Don't mark as read if clicking on action buttons
            if (!e.target.closest('.action-buttons')) {
                const messageId = this.getAttribute('onclick').match(/\d+/)[0];
                markAsRead(messageId);
            }
        });
    });
});
</script>

</body>
</html>