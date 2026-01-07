<?php
// Detect current page for active menu
$currentPage = basename($_SERVER['PHP_SELF']);
$siteName = "HCC SYSTEM";
?>

<!-- SIDEBAR -->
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

<style>
:root {
    --hccp-blue: #2c5aa0;
    --hccp-dark-blue: #1e4a8a;
    --hccp-gold: #ffcc00;
    --hccp-orange: #ff9900;
    --hccp-light-blue: #e8f0fe;
    --hccp-sidebar-bg: #1a2332;
    --hccp-sidebar-hover: #2c3a4d;
}

/* SIDEBAR */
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

/* RESPONSIVE DESIGN */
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
</style>

<script>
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