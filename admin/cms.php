<?php
session_start();
require_once 'db.php';
if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit();
}
// FETCH SCHOOL PROFILE (FOR EDITING)
$profile = [
    'logo' => '',
    'school_name' => '',
    'location' => '',
    'email' => '',
    'phone' => '',
    'description' => ''
];

$result = $conn->query("SELECT * FROM school_profile WHERE id = 1");
if ($result && $result->num_rows > 0) {
    $profile = $result->fetch_assoc();
}

// SAVE SCHOOL PROFILE
if (isset($_POST['save_profile'])) {
    $name = $_POST['school_name'];
    $location = $_POST['location'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $description = $_POST['description'];

    // Logo upload
    if (!empty($_FILES['logo']['name'])) {
        $logoName = time() . '_' . $_FILES['logo']['name'];
        move_uploaded_file($_FILES['logo']['tmp_name'], "../uploads/logo/" . $logoName);
    } else {
        $logoName = $_POST['old_logo'];
    }

    $stmt = $conn->prepare("
        UPDATE school_profile
        SET school_name=?, location=?, email=?, phone=?, description=?, logo=?
        WHERE id=1
    ");
    $stmt->bind_param("ssssss", $name, $location, $email, $phone, $description, $logoName);
    $stmt->execute();
}

if (isset($_POST['add_cover'])) {
    $title = $_POST['title'];
    $desc = $_POST['description'];

    $img = time().'_'.$_FILES['cover']['name'];
    move_uploaded_file($_FILES['cover']['tmp_name'], "../uploads/covers/".$img);

    $stmt = $conn->prepare("
        INSERT INTO cover_pages (title, description, image)
        VALUES (?, ?, ?)
    ");
    $stmt->bind_param("sss", $title, $desc, $img);
    $stmt->execute();
}
if (isset($_POST['add_image'])) {
    $title = $_POST['title'];
    $caption = $_POST['caption'];
    $location = $_POST['location'];

    $img = time().'_'.$_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/images/".$img);

    $stmt = $conn->prepare("
        INSERT INTO cms_images (title, caption, image, location)
        VALUES (?, ?, ?, ?)
    ");
    $stmt->bind_param("ssss", $title, $caption, $img, $location);
    $stmt->execute();
}
if (isset($_POST['add_grid'])) {
    $stmt = $conn->prepare("
        INSERT INTO grid_contents (title, description, columns, bg_color, display_order)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->bind_param(
        "ssisi",
        $_POST['title'],
        $_POST['description'],
        $_POST['columns'],
        $_POST['bg_color'],
        $_POST['order']
    );
    $stmt->execute();
}
if (isset($_GET['delete_cover'])) {
    $id = (int) $_GET['delete_cover'];

    $stmt = $conn->prepare("DELETE FROM cover_pages WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}




$siteName = "HCC SYSTEM";
// Detect current page for active menu
$currentPage = basename($_SERVER['PHP_SELF']);

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin CMS | <?php echo $siteName; ?></title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
:root {
    --hccp-blue: #2c5aa0;
    --hccp-dark-blue: #1e4a8a;
    --hccp-gold: #ffcc00;
    --hccp-orange: #ff9900;
    --hccp-light-blue: #e8f0fe;
    --hccp-teal: #0b4f6c;
    --hccp-sidebar-bg: #1a2332;
    --hccp-sidebar-hover: #2c3a4d;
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

/* NEW SIDEBAR DESIGN */
.sidebar {
    width: 240px;
    background: linear-gradient(to bottom, var(--hccp-sidebar-bg), #151e29);
    color: white;
    padding: 0;
    min-height: 100vh;
    position: fixed;
    left: 0;
    top: 0;
    z-index: 100;
    display: flex;
    flex-direction: column;
    box-shadow: 4px 0 15px rgba(0, 0, 0, 0.2);
    border-right: 3px solid var(--hccp-gold);
}

/* SIDEBAR HEADER */
.sidebar-header {
    padding: 25px 20px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    background: rgba(44, 90, 160, 0.1);
}

.sidebar-logo {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 8px;
}

.sidebar-logo i {
    font-size: 1.8rem;
    color: var(--hccp-gold);
}

.sidebar-logo h2 {
    font-size: 1.2rem;
    font-weight: 700;
    color: white;
    margin: 0;
    line-height: 1.3;
}

.sidebar-subtitle {
    font-size: 0.85rem;
    color: rgba(255, 255, 255, 0.7);
    font-weight: 300;
    margin: 0;
    padding-left: 32px;
}

/* NAVIGATION MENU */
.sidebar-nav {
    padding: 20px 0;
    flex: 1;
    overflow-y: auto;
}

.sidebar-nav a {
    display: flex;
    align-items: center;
    color: rgba(255, 255, 255, 0.8);
    text-decoration: none;
    padding: 14px 20px;
    font-size: 0.95rem;
    font-weight: 500;
    transition: all 0.3s ease;
    position: relative;
    border-left: 3px solid transparent;
    gap: 12px;
}

.sidebar-nav a:hover {
    background: var(--hccp-sidebar-hover);
    color: white;
    border-left: 3px solid var(--hccp-blue);
    padding-left: 23px;
}

.sidebar-nav a.active {
    background: linear-gradient(to right, rgba(44, 90, 160, 0.2), rgba(44, 90, 160, 0.1));
    color: white;
    border-left: 3px solid var(--hccp-gold);
    font-weight: 600;
}

.sidebar-nav a.active i {
    color: var(--hccp-gold);
}

.sidebar-nav a i {
    font-size: 1.1rem;
    width: 24px;
    text-align: center;
    color: rgba(255, 255, 255, 0.6);
}

.sidebar-nav a:hover i,
.sidebar-nav a.active i {
    color: var(--hccp-gold);
}

/* NAVIGATION BADGES */
.nav-badge {
    margin-left: auto;
    background: rgba(255, 255, 255, 0.1);
    color: white;
    font-size: 0.75rem;
    font-weight: 600;
    padding: 2px 8px;
    border-radius: 10px;
    min-width: 20px;
    text-align: center;
}

.nav-badge.unread {
    background: var(--hccp-orange);
    color: white;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { opacity: 1; }
    50% { opacity: 0.7; }
    100% { opacity: 1; }
}

/* NAVIGATION SEPARATOR */
.nav-separator {
    padding: 20px 20px 10px;
    color: rgba(255, 255, 255, 0.5);
    font-size: 0.8rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    margin-top: 10px;
}

/* USER PROFILE SECTION */
.sidebar-profile {
    padding: 20px;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    background: rgba(0, 0, 0, 0.1);
    display: flex;
    align-items: center;
    gap: 12px;
    margin-top: auto;
}

.profile-avatar {
    width: 45px;
    height: 45px;
    background: linear-gradient(135deg, var(--hccp-blue), var(--hccp-dark-blue));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 700;
    font-size: 1.2rem;
    border: 2px solid var(--hccp-gold);
}

.profile-info h4 {
    font-size: 0.95rem;
    font-weight: 600;
    margin: 0 0 3px 0;
    color: white;
}

.profile-info p {
    font-size: 0.8rem;
    color: rgba(255, 255, 255, 0.7);
    margin: 0;
}

/* LOGOUT BUTTON */
.logout-btn {
    display: flex;
    align-items: center;
    color: rgba(255, 255, 255, 0.8);
    text-decoration: none;
    padding: 16px 20px;
    font-size: 0.95rem;
    font-weight: 500;
    transition: all 0.3s ease;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    gap: 12px;
    background: rgba(229, 57, 53, 0.1);
}

.logout-btn:hover {
    background: rgba(229, 57, 53, 0.2);
    color: white;
    padding-left: 23px;
}

.logout-btn i {
    font-size: 1.1rem;
    width: 24px;
    text-align: center;
    color: rgba(255, 255, 255, 0.6);
}

.logout-btn:hover i {
    color: #ff6b6b;
}

/* Scrollbar styling */
.sidebar-nav::-webkit-scrollbar {
    width: 6px;
}

.sidebar-nav::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.05);
}

.sidebar-nav::-webkit-scrollbar-thumb {
    background: rgba(255, 255, 255, 0.2);
    border-radius: 3px;
}

.sidebar-nav::-webkit-scrollbar-thumb:hover {
    background: rgba(255, 255, 255, 0.3);
}

/* RESPONSIVE SIDEBAR */
@media (max-width: 992px) {
    .sidebar {
        width: 70px;
        overflow: hidden;
        transition: width 0.3s ease;
    }
    
    .sidebar:hover {
        width: 240px;
    }
    
    .sidebar-header,
    .sidebar-profile,
    .logout-btn {
        padding-left: 10px;
        padding-right: 10px;
    }
    
    .sidebar-logo h2,
    .sidebar-subtitle,
    .sidebar-nav span,
    .profile-info,
    .logout-btn span {
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    
    .sidebar:hover .sidebar-logo h2,
    .sidebar:hover .sidebar-subtitle,
    .sidebar:hover .sidebar-nav span,
    .sidebar:hover .profile-info,
    .sidebar:hover .logout-btn span {
        opacity: 1;
    }
    
    .sidebar-nav a {
        padding: 14px 10px;
        justify-content: center;
    }
    
    .sidebar:hover .sidebar-nav a {
        padding: 14px 20px;
        justify-content: flex-start;
    }
    
    .nav-badge {
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    
    .sidebar:hover .nav-badge {
        opacity: 1;
    }
    
    .nav-separator {
        padding: 20px 10px 10px;
        text-align: center;
    }
    
    .sidebar:hover .nav-separator {
        padding: 20px 20px 10px;
        text-align: left;
    }
    
    .main {
        margin-left: 70px;
        width: calc(100% - 70px);
        padding: 20px;
    }
}

/* MAIN CONTENT */
.main {
    flex: 1;
    padding: 30px;
    margin-left: 240px;
    width: calc(100% - 240px);
}

/* HEADER - HCCP Style */
.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    padding: 20px 0;
    border-bottom: 2px solid #e0e6ef;
}

.header h1 {
    font-size: 2rem;
    color: var(--hccp-blue);
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 12px;
}

.header h1 i {
    color: var(--hccp-gold);
}

.admin-info {
    display: flex;
    align-items: center;
    gap: 15px;
    background: white;
    padding: 10px 20px;
    border-radius: 8px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.05);
    border-left: 4px solid var(--hccp-gold);
}

.admin-avatar {
    width: 40px;
    height: 40px;
    background: var(--hccp-light-blue);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--hccp-blue);
    font-weight: 600;
}

.admin-text {
    font-size: 1rem;
    color: #444;
    font-weight: 500;
}

/* CARD - HCCP Style */
.card {
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 6px 20px rgba(44, 90, 160, 0.08);
    max-width: 100%;
    margin-bottom: 30px;
    width: 100%;
    border-top: 5px solid var(--hccp-blue);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    position: relative;
    overflow: hidden;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(44, 90, 160, 0.15);
}

.card:before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 5px;
    background: linear-gradient(to right, var(--hccp-blue), var(--hccp-gold));
}

/* FORM ELEMENTS */
label {
    display: block;
    margin: 15px 0 8px;
    font-weight: 600;
    color: #444;
    font-size: 0.95rem;
}

input, textarea, select {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid #e0e6ef;
    border-radius: 8px;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: white;
}

input:focus, textarea:focus, select:focus {
    outline: none;
    border-color: var(--hccp-blue);
    box-shadow: 0 0 0 3px rgba(44, 90, 160, 0.1);
}

textarea {
    resize: vertical;
    min-height: 120px;
    font-family: inherit;
}

/* BUTTONS */
button, .btn {
    margin-top: 20px;
    padding: 12px 25px;
    background: linear-gradient(to right, var(--hccp-blue), var(--hccp-dark-blue));
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    box-shadow: 0 4px 12px rgba(44, 90, 160, 0.2);
}

button:hover, .btn:hover {
    background: linear-gradient(to right, var(--hccp-dark-blue), #153a70);
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(44, 90, 160, 0.3);
}

.btn-secondary {
    background: linear-gradient(to right, #6c757d, #5a6268);
}

.btn-secondary:hover {
    background: linear-gradient(to right, #5a6268, #484e54);
}

.btn-success {
    background: linear-gradient(to right, #28a745, #218838);
}

.btn-success:hover {
    background: linear-gradient(to right, #218838, #1e7e34);
}

/* CARD HEADERS */
.card h2 {
    text-align: center;
    margin-bottom: 25px;
    color: var(--hccp-blue);
    font-size: 1.6rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
}

.card h2 i {
    color: var(--hccp-gold);
    font-size: 1.4rem;
}

/* IMAGE UPLOAD AREA */
.image-upload-area {
    text-align: center;
    margin-bottom: 35px;
    padding: 25px;
    background: var(--hccp-light-blue);
    border-radius: 10px;
    border: 2px dashed var(--hccp-blue);
}

.image-preview {
    width: 280px;
    height: 160px;
    object-fit: cover;
    border-radius: 10px;
    border: 2px solid #e0e6ef;
    margin: 0 auto 20px;
    display: block;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

/* FORM CONTAINERS */
.form-container {
    max-width: 600px;
    margin: 0 auto;
}

.form-row {
    display: flex;
    gap: 20px;
    margin-bottom: 20px;
}

.form-row > div {
    flex: 1;
}

/* COLOR INPUT STYLING */
.color-input-container {
    display: flex;
    align-items: center;
    gap: 15px;
}

.color-input-container input[type="color"] {
    width: 60px;
    height: 45px;
    padding: 3px;
    border-radius: 6px;
    cursor: pointer;
}

/* FILE INPUT STYLING */
.file-input-container {
    position: relative;
    overflow: hidden;
    margin-bottom: 20px;
}

.file-input-container input[type="file"] {
    position: absolute;
    left: 0;
    top: 0;
    opacity: 0;
    width: 100%;
    height: 100%;
    cursor: pointer;
}

.file-input-label {
    display: block;
    padding: 15px;
    background: var(--hccp-light-blue);
    border: 2px dashed var(--hccp-blue);
    border-radius: 8px;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s ease;
    color: var(--hccp-blue);
    font-weight: 600;
}

.file-input-label:hover {
    background: rgba(44, 90, 160, 0.1);
    border-color: var(--hccp-dark-blue);
}

.file-input-label i {
    margin-right: 8px;
}

/* LOGOUT MODAL - HCCP Style */
.logout-modal {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.7);
    justify-content: center;
    align-items: center;
    z-index: 1000;
    backdrop-filter: blur(3px);
}

.logout-box {
    background: white;
    padding: 35px;
    border-radius: 12px;
    text-align: center;
    width: 380px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.2);
    border-top: 5px solid var(--hccp-blue);
    animation: modalFadeIn 0.3s ease;
}

@keyframes modalFadeIn {
    from { opacity: 0; transform: scale(0.9); }
    to { opacity: 1; transform: scale(1); }
}

.logout-box h3 {
    margin-bottom: 25px;
    font-size: 1.4rem;
    color: var(--hccp-blue);
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
}

.logout-box h3 i {
    color: var(--hccp-gold);
}

.logout-actions {
    display: flex;
    justify-content: center;
    gap: 20px;
}

.logout-actions button {
    width: 120px;
    padding: 12px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 1rem;
    font-weight: 600;
    transition: all 0.3s ease;
    margin-top: 0;
}

.logout-actions .yes {
    background: linear-gradient(to right, #e53935, #d32f2f);
    color: #fff;
    box-shadow: 0 4px 12px rgba(229, 57, 53, 0.2);
}

.logout-actions .yes:hover {
    background: linear-gradient(to right, #d32f2f, #c62828);
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(229, 57, 53, 0.3);
}

.logout-actions .no {
    background: linear-gradient(to right, #6c757d, #5a6268);
    color: #fff;
    box-shadow: 0 4px 12px rgba(108, 117, 125, 0.2);
}

.logout-actions .no:hover {
    background: linear-gradient(to right, #5a6268, #484e54);
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(108, 117, 125, 0.3);
}

/* EMPTY STATE */
.empty-state {
    text-align: center;
    padding: 40px 20px;
    background: #f8f9fa;
    border-radius: 10px;
    border: 2px dashed #dee2e6;
    color: #6c757d;
    margin: 20px 0;
}

.empty-state i {
    font-size: 3rem;
    color: #adb5bd;
    margin-bottom: 15px;
}

.empty-state p {
    font-size: 1.1rem;
    margin-bottom: 20px;
}

/* RESPONSIVE DESIGN */
@media (max-width: 768px) {
    .header {
        flex-direction: column;
        gap: 15px;
        align-items: flex-start;
    }
    
    .admin-info {
        align-self: flex-start;
    }
    
    .card {
        padding: 20px;
    }
    
    .logout-box {
        width: 90%;
        padding: 25px;
    }
    
    .form-row {
        flex-direction: column;
        gap: 0;
    }
}
</style>
</head>

<body>
<!-- LOGOUT CONFIRMATION MODAL -->
<div class="logout-modal" id="logoutModal">
    <div class="logout-box">
        <h3><i class="fas fa-sign-out-alt"></i> Confirm Logout</h3>
        <p style="color: #666; margin-bottom: 25px; line-height: 1.6;">Are you sure you want to logout from the admin panel?</p>
        <div class="logout-actions">
            <button class="yes"><i class="fas fa-check"></i> Yes, Logout</button>
            <button class="no"><i class="fas fa-times"></i> Cancel</button>
        </div>
    </div>
</div>

<!-- NEW SIDEBAR -->
<div class="sidebar">
    <!-- SIDEBAR HEADER -->
    <div class="sidebar-header">
        <div class="sidebar-logo">
            <i class="fas fa-university"></i>
            <h2>Holy Cross College</h2>
        </div>
        <p class="sidebar-subtitle">Admin Portal</p>
    </div>

    <!-- NAVIGATION MENU -->
    <nav class="sidebar-nav">
        <a href="cms.php" class="<?= $currentPage === 'cms.php' ? 'active' : '' ?>">
            <i class="fas fa-tachometer-alt"></i>
            <span>Dashboard</span>
            <span class="nav-badge" id="dashboard-badge"></span>
        </a>

        <a href="user.php" class="<?= $currentPage === 'user.php' ? 'active' : '' ?>">
            <i class="fas fa-users-cog"></i>
            <span>User Management</span>
            <span class="nav-badge" id="users-badge"></span>
        </a>

        <a href="enrollment.php" class="<?= $currentPage === 'enrollment.php' ? 'active' : '' ?>">
            <i class="fas fa-user-graduate"></i>
            <span>Enrollment</span>
            <span class="nav-badge" id="enrollment-badge">24</span>
        </a>

        <a href="class.php" class="<?= $currentPage === 'class.php' ? 'active' : '' ?>">
            <i class="fas fa-chalkboard-teacher"></i>
            <span>Classes</span>
            <span class="nav-badge" id="classes-badge"></span>
        </a>

        <a href="inbox.php" class="<?= $currentPage === 'inbox.php' ? 'active' : '' ?>">
            <i class="fas fa-inbox"></i>
            <span>Inbox</span>
            <span class="nav-badge unread" id="inbox-badge">12</span>
        </a>

       
    </nav>

    <!-- USER PROFILE SECTION -->
    <div class="sidebar-profile">
        <div class="profile-avatar">
            <?php
            $adminInitial = isset($_SESSION['admin']) ? strtoupper(substr($_SESSION['admin'], 0, 1)) : 'A';
            ?>
            <span><?php echo $adminInitial; ?></span>
        </div>
        <div class="profile-info">
            <h4><?php echo isset($_SESSION['admin']) ? $_SESSION['admin'] : 'Administrator'; ?></h4>
            <p>System Administrator</p>
        </div>
    </div>

    <!-- LOGOUT BUTTON -->
    <a href="logout.php" class="logout-btn" onclick="openLogoutModal(); return false;">
        <i class="fas fa-sign-out-alt"></i>
        <span>Logout</span>
    </a>
</div>

<!-- MAIN CONTENT -->
<div class="main">
    <div class="header">
        <h1><i class="fas fa-cogs"></i> Admin Panel</h1>
        <div class="admin-info">
            <div class="admin-avatar">
                <i class="fas fa-user-shield"></i>
            </div>
            <div class="admin-text">
                Welcome, <strong><?php echo isset($_SESSION['admin']) ? $_SESSION['admin'] : 'Admin'; ?></strong>
            </div>
        </div>
    </div>
    
    <!-- SCHOOL PROFILE -->
    <div class="card">
        <form method="POST" enctype="multipart/form-data" class="form-container">

    <input type="hidden" name="old_logo" value="<?= $profile['logo'] ?>">

    <label>School Logo</label>
    <input type="file" name="logo">

    <label>School Name</label>
    <input type="text" name="school_name" value="<?= $profile['school_name'] ?>" required>

    <label>Location</label>
    <input type="text" name="location" value="<?= $profile['location'] ?>" required>

    <label>Email</label>
    <input type="email" name="email" value="<?= $profile['email'] ?>" required>

    <label>Phone</label>
    <input type="text" name="phone" value="<?= $profile['phone'] ?>">

    <label>Description</label>
    <textarea name="description"><?= $profile['description'] ?></textarea>

    <button type="submit" name="save_profile" class="btn-success">
        <i class="fas fa-save"></i> Save Changes
    </button>
</form>


    </div>

    <!-- COVER PAGE MANAGEMENT -->
    <div class="card">
        <h2><i class="fas fa-images"></i> Cover Page Management</h2>
        
        <form method="POST" enctype="multipart/form-data" class="form-container">

    <label>Cover Title</label>
    <input type="text" name="title" required>

    <label>Description</label>
    <textarea name="description" required></textarea>

    <label>Cover Image</label>
    <input type="file" name="cover" required>

    <button type="submit" name="add_cover" class="btn-success">
        <i class="fas fa-image"></i> Add Cover
    </button>

</form>
    </div>

    <!-- CARD AND IMAGES MANAGEMENT -->
    <div class="card">
        <h2><i class="fas fa-layer-group"></i> Card and Images Management</h2>
        
        <form method="POST" enctype="multipart/form-data" class="form-container">

    <label>Select Image</label>
    <input type="file" name="image" required>

    <label>Image Title</label>
    <input type="text" name="title" required>

    <label>Caption</label>
    <textarea name="caption"></textarea>

    <label>Display Location</label>
    <select name="location" required>
        <option value="homepage">Homepage</option>
        <option value="about">About Page</option>
    </select>

    <button type="submit" name="add_image" class="btn-success">
        <i class="fas fa-plus-circle"></i> Add Image
    </button>

</form>

    </div>

    <!-- GRID CONTENTS MANAGEMENT -->
    <div class="card">
        <h2><i class="fas fa-th-large"></i> Grid Contents Management</h2>
        
        <form method="POST" class="form-container">

    <label>Title</label>
    <input type="text" name="title" required>

    <label>Description</label>
    <textarea name="description"></textarea>

    <label>Columns</label>
    <select name="columns">
        <option value="3">3</option>
        <option value="4">4</option>
        <option value="6">6</option>
    </select>

    <label>Background Color</label>
    <input type="color" name="bg_color" value="#2c5aa0">

    <label>Display Order</label>
    <input type="number" name="order" value="1">

    <button type="submit" name="add_grid" class="btn-success">
        <i class="fas fa-plus"></i> Add Grid
    </button>

</form>

    </div>
</div>

<script>
// Logo preview functionality
function previewLogo(event) {
    const input = event.target;
    const preview = document.getElementById('logoPreview');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        }
        
        reader.readAsDataURL(input.files[0]);
    }
}

// Logout modal functionality
function openLogoutModal() {
    document.getElementById("logoutModal").style.display = "flex";
}

function closeLogoutModal() {
    document.getElementById("logoutModal").style.display = "none";
}

function confirmLogout() {
    window.location.href = "logout.php";
}

// Initialize logout modal
document.querySelector('.logout-btn').addEventListener('click', function(e) {
    e.preventDefault();
    openLogoutModal();
});

// Add event listeners to logout modal buttons
document.querySelector('.logout-actions .yes').addEventListener('click', confirmLogout);
document.querySelector('.logout-actions .no').addEventListener('click', closeLogoutModal);

// Close modal when clicking outside
window.onclick = function(e) {
    const modal = document.getElementById("logoutModal");
    if (e.target === modal) {
        closeLogoutModal();
    }
}

// Form submission simulation
document.querySelectorAll('button[type="button"]').forEach(button => {
    button.addEventListener('click', function() {
        if (this.classList.contains('btn-success') || this.textContent.includes('Save') || this.textContent.includes('Add')) {
            const card = this.closest('.card');
            const title = card.querySelector('h2').textContent;
            
            // Show temporary success message
            const originalText = this.innerHTML;
            this.innerHTML = '<i class="fas fa-check"></i> Success!';
            this.style.background = 'linear-gradient(to right, #28a745, #218838)';
            
            setTimeout(() => {
                this.innerHTML = originalText;
                this.style.background = '';
            }, 1500);
            
            console.log(`Action performed: ${title}`);
        }
    });
});

// Add keyboard shortcut for logout (Ctrl+L)
document.addEventListener('keydown', function(e) {
    if (e.ctrlKey && e.key === 'l') {
        e.preventDefault();
        openLogoutModal();
    }
});

// Add dynamic badge updates
document.addEventListener('DOMContentLoaded', function() {
    // Update inbox badge with animation
    const inboxBadge = document.getElementById('inbox-badge');
    if (inboxBadge && inboxBadge.textContent !== '') {
        // Add click animation
        inboxBadge.addEventListener('click', function() {
            this.style.transform = 'scale(1.2)';
            setTimeout(() => {
                this.style.transform = 'scale(1)';
            }, 200);
        });
    }
    
    // Add hover effect to active menu item
    const activeMenu = document.querySelector('.sidebar-nav a.active');
    if (activeMenu) {
        activeMenu.addEventListener('mouseenter', function() {
            this.style.background = 'linear-gradient(to right, rgba(44, 90, 160, 0.3), rgba(44, 90, 160, 0.2))';
        });
        
        activeMenu.addEventListener('mouseleave', function() {
            this.style.background = 'linear-gradient(to right, rgba(44, 90, 160, 0.2), rgba(44, 90, 160, 0.1))';
        });
    }
    
    // Add responsive sidebar behavior for mobile
    if (window.innerWidth <= 992) {
        const sidebar = document.querySelector('.sidebar');
        let sidebarTimeout;
        
        sidebar.addEventListener('mouseenter', function() {
            clearTimeout(sidebarTimeout);
            this.style.width = '240px';
        });
        
        sidebar.addEventListener('mouseleave', function() {
            sidebarTimeout = setTimeout(() => {
                this.style.width = '70px';
            }, 300);
        });
    }
});
</script>
</body>
</html>