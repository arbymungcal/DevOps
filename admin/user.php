<?php
session_start();
require_once "../admin/db.php";

// SECURITY: admin only
if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit;
}
if (isset($_POST['add_user'])) {
    $fullname = $_POST['full_name'];
    $username = $_POST['username'];
    $email    = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role     = $_POST['role'];

    $stmt = $conn->prepare("
        INSERT INTO users (username, password, role)
        VALUES (?, ?, ?)
    ");
    $stmt->bind_param("sss", $username, $password, $role);
    $stmt->execute();
}
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];

    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}
if (isset($_GET['reset'])) {
    $id = (int) $_GET['reset'];
    $tempPass = password_hash("123456", PASSWORD_DEFAULT);

    $stmt = $conn->prepare("UPDATE users SET password=? WHERE id=?");
    $stmt->bind_param("si", $tempPass, $id);
    $stmt->execute();
}
$search = $_GET['search'] ?? '';
$role   = $_GET['role'] ?? '';

$sql = "SELECT * FROM users WHERE 1";
$params = [];
$types  = "";

if ($search) {
    $sql .= " AND username LIKE ?";
    $params[] = "%$search%";
    $types .= "s";
}

if ($role) {
    $sql .= " AND role = ?";
    $params[] = $role;
    $types .= "s";
}

$stmt = $conn->prepare($sql);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$users = $stmt->get_result();

$siteName = "HCC SYSTEM";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Management | <?php echo $siteName; ?></title>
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

/* PAGE CONTENT - CENTERED LAYOUT */
.page-content {
    flex: 1;
    padding: 20px;
    margin-left: 240px;
    width: calc(100% - 240px);
    display: flex;
    flex-direction: column;
    align-items: center; /* Center horizontally */
}

/* MAIN CONTENT CONTAINER */
.content-container {
    width: 100%;
    max-width: 1200px; /* Set maximum width */
}

/* PAGE HEADER - CENTERED */
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 2px solid #e0e6ef;
    width: 100%;
}

.page-header h1 {
    color: var(--hccp-blue);
    font-size: 1.8rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 10px;
}

.page-header h1 i {
    color: var(--hccp-gold);
    font-size: 1.6rem;
}

.header-actions {
    display: flex;
    gap: 10px;
}

.header-btn {
    padding: 8px 16px;
    background: white;
    color: var(--hccp-blue);
    border: 2px solid var(--hccp-blue);
    border-radius: 6px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 0.9rem;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

.header-btn:hover {
    background: var(--hccp-blue);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(44, 90, 160, 0.2);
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

/* STATS CARDS - CENTERED */
.stats-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 15px;
    margin-bottom: 20px;
    width: 100%;
}

.stat-card {
    background: white;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.05);
    text-align: center;
    transition: transform 0.3s ease;
    border-top: 3px solid var(--hccp-blue);
}

.stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.stat-icon {
    font-size: 2rem;
    color: var(--hccp-blue);
    margin-bottom: 12px;
}

.stat-number {
    font-size: 1.8rem;
    font-weight: 700;
    color: var(--hccp-blue);
    margin: 8px 0;
}

.stat-label {
    color: #666;
    font-size: 0.9rem;
    font-weight: 600;
}

/* SEARCH AND FILTER - CENTERED */
.search-filter {
    background: white;
    padding: 15px;
    border-radius: 8px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.05);
    margin-bottom: 20px;
    display: flex;
    gap: 15px;
    align-items: center;
    width: 100%;
}

.search-box {
    flex: 1;
    position: relative;
}

.search-box input {
    width: 100%;
    padding: 10px 16px 10px 40px;
    border: 2px solid #e0e6ef;
    border-radius: 6px;
    font-size: 0.95rem;
    transition: border 0.3s ease;
}

.search-box input:focus {
    outline: none;
    border-color: var(--hccp-blue);
    box-shadow: 0 0 0 3px rgba(44, 90, 160, 0.1);
}

.search-box i {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #666;
    font-size: 0.9rem;
}

.filter-select {
    padding: 10px 16px;
    border: 2px solid #e0e6ef;
    border-radius: 6px;
    background: white;
    font-size: 0.95rem;
    color: #444;
    cursor: pointer;
    min-width: 150px;
}

.filter-select:focus {
    outline: none;
    border-color: var(--hccp-blue);
}

/* TABLE CONTAINER - CENTERED */
.table-container {
    background: white;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(44, 90, 160, 0.08);
    margin-bottom: 20px;
    width: 100%;
}

table {
    width: 100%;
    border-collapse: collapse;
}

thead {
    background: linear-gradient(to right, var(--hccp-blue), var(--hccp-dark-blue));
}

th {
    padding: 14px 12px;
    color: white;
    font-weight: 600;
    text-align: left;
    font-size: 0.9rem;
    border: none;
}

th i {
    margin-right: 6px;
    font-size: 0.9rem;
}

td {
    padding: 12px;
    border-bottom: 1px solid #e0e6ef;
    color: #444;
    font-size: 0.9rem;
}

tr {
    transition: background-color 0.2s ease;
}

tr:hover {
    background-color: var(--hccp-light-blue);
}

/* USER BADGES */
.user-badge {
    padding: 5px 10px;
    border-radius: 15px;
    font-size: 0.8rem;
    font-weight: 600;
    display: inline-block;
}

.badge-admin {
    background: linear-gradient(to right, #e8f0fe, #d4e3fc);
    color: var(--hccp-blue);
    border: 1px solid #d4e3fc;
}

.badge-editor {
    background: linear-gradient(to right, #d4edda, #c3e6cb);
    color: var(--hccp-success);
    border: 1px solid #c3e6cb;
}

.badge-viewer {
    background: linear-gradient(to right, #fff3cd, #ffeaa7);
    color: #856404;
    border: 1px solid #ffeaa7;
}

.badge-student {
    background: linear-gradient(to right, #f8d7da, #f5c6cb);
    color: var(--hccp-danger);
    border: 1px solid #f5c6cb;
}

/* ACTION BUTTONS */
.action-buttons {
    display: flex;
    gap: 6px;
}

.action-btn {
    padding: 6px 10px;
    border: none;
    border-radius: 5px;
    font-size: 0.85rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    min-width: 70px;
    justify-content: center;
}

.btn-edit {
    background: linear-gradient(to right, #ffc107, #e0a800);
    color: #212529;
}

.btn-edit:hover {
    background: linear-gradient(to right, #e0a800, #d39e00);
    transform: translateY(-2px);
    box-shadow: 0 2px 8px rgba(255, 193, 7, 0.3);
}

.btn-delete {
    background: linear-gradient(to right, var(--hccp-danger), #d32f2f);
    color: white;
}

.btn-delete:hover {
    background: linear-gradient(to right, #d32f2f, #c62828);
    transform: translateY(-2px);
    box-shadow: 0 2px 8px rgba(229, 57, 53, 0.3);
}

.btn-reset {
    background: linear-gradient(to right, #17a2b8, #138496);
    color: white;
}

.btn-reset:hover {
    background: linear-gradient(to right, #138496, #117a8b);
    transform: translateY(-2px);
    box-shadow: 0 2px 8px rgba(23, 162, 184, 0.3);
}

/* ADD USER FORM - CENTERED */
.form-container {
    background: white;
    padding: 25px;
    border-radius: 8px;
    box-shadow: 0 5px 15px rgba(44, 90, 160, 0.08);
    border-top: 4px solid var(--hccp-blue);
    width: 100%;
    max-width: 800px; /* Limit form width */
    margin: 0 auto; /* Center the form */
}

.form-container h3 {
    color: var(--hccp-blue);
    font-size: 1.4rem;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
    text-align: center; /* Center the title */
    justify-content: center; /* Center the icon and text */
}

.form-container h3 i {
    color: var(--hccp-gold);
    font-size: 1.2rem;
}

.form-row {
    display: flex;
    gap: 15px;
    margin-bottom: 15px;
}

.form-row > div {
    flex: 1;
}

.form-group {
    margin-bottom: 15px;
}

label {
    display: block;
    margin-bottom: 6px;
    font-weight: 600;
    color: #444;
    font-size: 0.9rem;
}

input, select {
    width: 100%;
    padding: 10px 14px;
    border: 2px solid #e0e6ef;
    border-radius: 6px;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    background: white;
}

input:focus, select:focus {
    outline: none;
    border-color: var(--hccp-blue);
    box-shadow: 0 0 0 3px rgba(44, 90, 160, 0.1);
}

.form-actions {
    display: flex;
    gap: 12px;
    margin-top: 20px;
}

.form-actions button {
    flex: 1;
    padding: 12px;
    border: none;
    border-radius: 6px;
    font-size: 0.95rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
}

.btn-submit {
    background: linear-gradient(to right, var(--hccp-blue), var(--hccp-dark-blue));
    color: white;
    box-shadow: 0 3px 10px rgba(44, 90, 160, 0.2);
}

.btn-submit:hover {
    background: linear-gradient(to right, var(--hccp-dark-blue), #153a70);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(44, 90, 160, 0.3);
}

.btn-clear {
    background: linear-gradient(to right, #6c757d, #5a6268);
    color: white;
    box-shadow: 0 3px 10px rgba(108, 117, 125, 0.2);
}

.btn-clear:hover {
    background: linear-gradient(to right, #5a6268, #484e54);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(108, 117, 125, 0.3);
}

/* MODAL STYLES - CENTERED */
.modal {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.7);
    justify-content: center;
    align-items: center;
    z-index: 1000;
    backdrop-filter: blur(3px);
}

.modal-content {
    background: white;
    padding: 25px;
    border-radius: 10px;
    width: 400px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    border-top: 4px solid var(--hccp-blue);
}

.modal-header {
    margin-bottom: 15px;
    text-align: center; /* Center modal header */
}

.modal-header h3 {
    color: var(--hccp-blue);
    font-size: 1.3rem;
    display: flex;
    align-items: center;
    justify-content: center; /* Center modal title */
    gap: 8px;
}

.modal-body {
    margin-bottom: 20px;
    color: #666;
    line-height: 1.5;
    font-size: 0.95rem;
    text-align: center; /* Center modal text */
}

.modal-actions {
    display: flex;
    justify-content: center; /* Center modal buttons */
    gap: 12px;
}

.modal-btn {
    padding: 8px 20px;
    border: none;
    border-radius: 6px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 0.9rem;
}

.modal-btn.confirm {
    background: var(--hccp-danger);
    color: white;
}

.modal-btn.confirm:hover {
    background: #d32f2f;
    transform: translateY(-2px);
}

.modal-btn.cancel {
    background: #6c757d;
    color: white;
}

.modal-btn.cancel:hover {
    background: #5a6268;
    transform: translateY(-2px);
}

/* RESPONSIVE DESIGN */
@media (max-width: 992px) {
    .page-content {
        margin-left: 70px;
        width: calc(100% - 70px);
        padding: 15px;
        align-items: stretch; /* Stretch on mobile */
    }
    
    .content-container {
        max-width: 100%; /* Full width on smaller screens */
    }
    
    .form-row {
        flex-direction: column;
        gap: 0;
    }
    
    .search-filter {
        flex-direction: column;
        padding: 12px;
    }
    
    .filter-select {
        width: 100%;
        min-width: auto;
    }
    
    .form-container {
        max-width: 100%; /* Full width form on mobile */
    }
}

@media (max-width: 768px) {
    .page-header {
        flex-direction: column;
        gap: 12px;
        align-items: center; /* Center header on mobile */
        text-align: center;
    }
    
    .page-header h1 {
        justify-content: center;
    }
    
    .header-actions {
        flex-wrap: wrap;
        width: 100%;
        justify-content: center; /* Center buttons on mobile */
    }
    
    .header-btn {
        flex: 1;
        min-width: 120px;
        justify-content: center;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .action-btn {
        width: 100%;
        min-width: auto;
    }
    
    .stats-container {
        grid-template-columns: 1fr;
        gap: 12px;
    }
    
    table {
        display: block;
        overflow-x: auto;
        font-size: 0.85rem;
    }
    
    th, td {
        padding: 10px 8px;
    }
    
    .modal-content {
        width: 90%;
        padding: 20px;
        margin: 0 15px;
    }
    
    .form-container h3 {
        text-align: center;
        justify-content: center;
    }
}

/* Small screen adjustments */
@media (max-width: 480px) {
    .page-content {
        padding: 12px;
    }
    
    .page-header h1 {
        font-size: 1.5rem;
    }
    
    .stat-card {
        padding: 15px;
    }
    
    .form-container {
        padding: 20px;
    }
    
    .form-actions {
        flex-direction: column;
    }
    
    .form-actions button {
        width: 100%;
    }
}

/* Center table content for certain columns */
td:nth-child(4), /* Role column */
td:nth-child(5) { /* Created column */
    text-align: center;
}

th:nth-child(4),
th:nth-child(5) {
    text-align: center;
}

/* Center the table headers for actions */
th:last-child {
    text-align: center;
}

/* Center the action buttons in their cell */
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
    <div class="content-container"> <!-- Added container for centering -->
    
        <!-- PAGE HEADER -->
        <div class="page-header">
            <h1><i class="fas fa-users-cog"></i> User Management</h1>
            <div class="header-actions">
                <button class="header-btn" onclick="exportUsers()">
                    <i class="fas fa-download"></i> Export
                </button>
                <button class="header-btn primary" onclick="showAddUserForm()">
                    <i class="fas fa-user-plus"></i> Add User
                </button>
            </div>
        </div>

        <!-- STATISTICS -->
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-number">48</div>
                <div class="stat-label">Total Users</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-user-shield"></i>
                </div>
                <div class="stat-number">3</div>
                <div class="stat-label">Administrators</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-edit"></i>
                </div>
                <div class="stat-number">12</div>
                <div class="stat-label">Editors</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-user-graduate"></i>
                </div>
                <div class="stat-number">33</div>
                <div class="stat-label">Students</div>
            </div>
        </div>

        <!-- SEARCH AND FILTER -->
        <div class="search-filter">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Search users...">
            </div>
            <select class="filter-select" id="roleFilter">
                <option value="">All Roles</option>
                <option value="admin">Administrator</option>
                <option value="editor">Editor</option>
                <option value="viewer">Viewer</option>
                <option value="student">Student</option>
            </select>
            <select class="filter-select" id="statusFilter">
                <option value="">All Status</option>
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
                <option value="pending">Pending</option>
            </select>
            <button class="header-btn primary" onclick="filterUsers()">
                <i class="fas fa-filter"></i> Filter
            </button>
        </div>

        <!-- USERS TABLE -->
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th><i class="fas fa-id-badge"></i> ID</th>
                        <th><i class="fas fa-user"></i> Username</th>
                        <th><i class="fas fa-envelope"></i> Email</th>
                        <th><i class="fas fa-user-tag"></i> Role</th>
                        <th><i class="fas fa-calendar"></i> Created</th>
                        <th><i class="fas fa-cogs"></i> Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tbody>
<?php while ($row = $users->fetch_assoc()): ?>
<tr>
    <td><strong>#<?= $row['id'] ?></strong></td>
    <td><?= htmlspecialchars($row['username']) ?></td>
    <td><?= $row['username'] ?></td>
    <td>
        <span class="user-badge badge-<?= $row['role'] ?>">
            <?= ucfirst($row['role']) ?>
        </span>
    </td>
    <td><?= date("M d, Y", strtotime($row['created_at'])) ?></td>
    <td>
        <div class="action-buttons">
            <a href="?reset=<?= $row['id'] ?>" class="action-btn btn-reset">
                <i class="fas fa-key"></i> Reset
            </a>
            <a href="?delete=<?= $row['id'] ?>"
               class="action-btn btn-delete"
               onclick="return confirm('Delete this user?')">
                <i class="fas fa-trash"></i> Delete
            </a>
        </div>
    </td>
</tr>
<?php endwhile; ?>
</tbody>

                </tbody>
            </table>
        </div>

        <!-- ADD USER FORM -->
        <div class="form-container" id="addUserForm">
            <h3><i class="fas fa-user-plus"></i> Add New User</h3>
            
            <form method="POST" class="form-container">

<input type="hidden" name="add_user">

<div class="form-row">
    <div>
        <label>Full Name</label>
        <input type="text" name="full_name" required>
    </div>
    <div>
        <label>Username</label>
        <input type="text" name="username" required>
    </div>
</div>

<div class="form-row">
    <div>
        <label>Email</label>
        <input type="email" name="email" required>
    </div>
    <div>
        <label>Password</label>
        <input type="password" name="password" required>
    </div>
</div>

<div class="form-row">
    <div>
        <label>Role</label>
        <select name="role" required>
            <option value="admin">Admin</option>
            <option value="student">Student</option>
        </select>
    </div>
</div>

<div class="form-actions">
    <button type="submit" class="btn-submit">
        <i class="fas fa-user-plus"></i> Add User
    </button>
</div>

</form>

        </div>

    </div> <!-- End content-container -->
</div> <!-- End page-content -->

<!-- DELETE CONFIRMATION MODAL -->
<div class="modal" id="deleteModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fas fa-exclamation-triangle"></i> Confirm Deletion</h3>
        </div>
        <div class="modal-body" id="deleteMessage">
            Are you sure you want to delete this user?
        </div>
        <div class="modal-actions">
            <button class="modal-btn cancel" onclick="closeModal('deleteModal')">
                Cancel
            </button>
            <button class="modal-btn confirm" id="confirmDelete">
                Delete
            </button>
        </div>
    </div>
</div>

<script>
// Delete user functionality
let userToDelete = null;

function deleteUser(userId, username) {
    userToDelete = userId;
    document.getElementById('deleteMessage').innerHTML = `
        Are you sure you want to delete user <strong>"${username}"</strong>?<br><br>
        <small style="color: #e53935;">This action cannot be undone.</small>
    `;
    openModal('deleteModal');
}

function confirmDelete() {
    if (userToDelete) {
        // Simulate API call
        showNotification(`User #${userToDelete} has been deleted successfully.`, 'success');
        closeModal('deleteModal');
        userToDelete = null;
    }
}

// Modal functions
function openModal(modalId) {
    document.getElementById(modalId).style.display = 'flex';
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
}

// Form functions
function showAddUserForm() {
    document.getElementById('addUserForm').scrollIntoView({
        behavior: 'smooth'
    });
}

function clearForm() {
    document.querySelectorAll('#addUserForm input, #addUserForm select').forEach(input => {
        input.value = '';
    });
}

function addUser() {
    const fullName = document.getElementById('fullName').value;
    const username = document.getElementById('username').value;
    const email = document.getElementById('email').value;
    const role = document.getElementById('role').value;
    
    if (!fullName || !username || !email || !role) {
        showNotification('Please fill in all required fields.', 'error');
        return;
    }
    
    // Simulate API call
    showNotification(`User "${username}" has been added successfully!`, 'success');
    clearForm();
}

function editUser(userId) {
    showNotification(`Editing user #${userId}...`, 'info');
    // Implement edit functionality here
}

function resetPassword(userId) {
    if (confirm(`Reset password for user #${userId}? A temporary password will be sent to their email.`)) {
        showNotification(`Password reset email sent for user #${userId}.`, 'success');
    }
}

function filterUsers() {
    const role = document.getElementById('roleFilter').value;
    const status = document.getElementById('statusFilter').value;
    showNotification(`Filtering users by Role: ${role || 'All'}, Status: ${status || 'All'}`, 'info');
}

function exportUsers() {
    showNotification('Exporting user data to CSV...', 'success');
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

// Close modals when clicking outside
window.onclick = function(e) {
    if (e.target.classList.contains('modal')) {
        e.target.style.display = 'none';
    }
}

// Initialize delete confirmation
document.getElementById('confirmDelete').addEventListener('click', confirmDelete);
</script>

</body>
</html>