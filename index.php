<?php
session_start();

if (isset($_SESSION['admin'])) {
    header("Location: admin/cms.php");
    exit();
}
require_once "admin/db.php";
?>



<?php
$siteName = "HCC SYSTEM";
$year = date("Y");
?>  


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $siteName; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            color: #333;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .login-btn {
            background: #2c5aa0;
            color: white;
            border: none;
            padding: 10px 22px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .login-btn:hover {
            background: #1e4a8a;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(44, 90, 160, 0.2);
        }

        /* HERO SECTION - HCCP Style */
        .hero {
            padding: 100px 20px;
            text-align: center;
            background: linear-gradient(rgba(44, 90, 160, 0.9), rgba(28, 60, 110, 0.9)), url('https://via.placeholder.com/1920x600/2c5aa0/ffffff?text=HCC+Campus');
            background-size: cover;
            background-position: center;
            color: white;
            position: relative;
            margin-top: 0;
        }

        .hero:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(to right, #ffcc00, #ff9900);
        }

        .hero h1 {
            font-size: 3.2rem;
            margin-bottom: 20px;
            font-weight: 700;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
            letter-spacing: 1px;
        }

        .hero p {
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 40px;
            font-size: 1.2rem;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
            line-height: 1.8;
        }

        .hero button {
            padding: 16px 40px;
            border: none;
            background: linear-gradient(to right, #ffcc00, #ff9900);
            color: #1e4a8a;
            font-size: 1.1rem;
            font-weight: 700;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(255, 153, 0, 0.3);
            letter-spacing: 1px;
        }

        .hero button:hover {
            background: linear-gradient(to right, #ff9900, #ff7700);
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(255, 153, 0, 0.4);
        }

        /* MODAL - HCCP Style */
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
            padding: 40px;
            width: 420px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            border-top: 5px solid #2c5aa0;
            position: relative;
        }

        .modal-content h2 {
            margin-bottom: 25px;
            color: #2c5aa0;
            font-size: 1.8rem;
            font-weight: 700;
        }

        .modal-content input {
            width: 100%;
            padding: 14px;
            margin-bottom: 20px;
            border: 2px solid #e0e0e0;
            border-radius: 6px;
            font-size: 1rem;
            transition: border 0.3s ease;
        }

        .modal-content input:focus {
            outline: none;
            border-color: #2c5aa0;
            box-shadow: 0 0 0 3px rgba(44, 90, 160, 0.1);
        }

        .modal-content button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(to right, #2c5aa0, #1e4a8a);
            border: none;
            color: white;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        .modal-content button:hover {
            background: linear-gradient(to right, #1e4a8a, #153a70);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(44, 90, 160, 0.3);
        }

        .close {
            margin-top: 20px;
            font-size: 15px;
            cursor: pointer;
            color: #666;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .close:hover {
            color: #2c5aa0;
        }

        /* FOOTER - HCCP Style */
        footer {
            background: #1f2933;
            color: #ccc;
            text-align: center;
            padding: 25px;
            margin-top: auto;
            font-size: 15px;
            border-top: 5px solid #2c5aa0;
        }

        footer p {
            margin-bottom: 10px;
        }

        .footer-links {
            margin-top: 15px;
        }

        .footer-links a {
            color: #ffcc00;
            text-decoration: none;
            margin: 0 15px;
            transition: color 0.3s ease;
        }

        .footer-links a:hover {
            color: white;
            text-decoration: underline;
        }

        /* FEATURES SECTION - HCCP Style */
        .features {
            padding: 80px 20px;
            background: #ffffff;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 35px;
            max-width: 1300px;
            margin: 0 auto;
        }

        /* FEATURE CARD - HCCP Style */
        .feature-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            border: 1px solid #e0e6ef;
            box-shadow: 0 6px 20px rgba(44, 90, 160, 0.08);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 12px 25px rgba(44, 90, 160, 0.15);
            border-color: #2c5aa0;
        }

        .feature-card:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(to right, #2c5aa0, #ffcc00);
        }

        /* TEXT CONTENT */
        .feature-card h3 {
            margin-bottom: 18px;
            color: #2c5aa0;
            font-size: 1.5rem;
            font-weight: 700;
        }

        .feature-card p {
            font-size: 1rem;
            color: #555;
            line-height: 1.8;
            margin-bottom: 25px;
        }

        /* STATUS BAR (BOTTOM) - HCCP Style */
        .status {
            background: linear-gradient(to right, #e8f0fe, #d4e3fc);
            color: #2c5aa0;
            padding: 16px;
            border-radius: 6px;
            font-weight: 700;
            font-size: 1rem;
            border-left: 4px solid #2c5aa0;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .status:before {
            content: '✓';
            background: #2c5aa0;
            color: white;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
        }

        /* HCCP HEADER STYLE */
        .hccp-header {
            background: #2c5aa0;
            color: white;
            padding: 20px 0;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .hccp-header h2 {
            font-size: 2.5rem;
            font-weight: 800;
            letter-spacing: 1.5px;
            margin-bottom: 5px;
        }

        .hccp-header p {
            font-size: 1.3rem;
            opacity: 0.9;
            font-weight: 300;
        }

        /* RESPONSIVE DESIGN */
        @media (max-width: 768px) {
            .features {
                grid-template-columns: 1fr;
                padding: 50px 20px;
            }
            
            .hero h1 {
                font-size: 2.5rem;
            }
            
            .hero p {
                font-size: 1.1rem;
            }
            
            .modal-content {
                width: 90%;
                padding: 30px 25px;
            }
        }
    </style>
</head>
<body>

<!-- HCCP STYLE HEADER -->
<div class="hccp-header">
    <h2>HOLY CROSS COLLEGE</h2>
    <p>STUDENT MANAGEMENT SYSTEM</p>
</div>

<?php require "components/nav.php"; ?>

<section class="hero">
    <h1>Welcome to <?php echo $siteName; ?></h1>
    <p>Your webpage is ready to be configured. Administrators may click Start to set up the website via the content management section.</p>
    <button onclick="openLogin()"><i class="fas fa-cogs"></i> Get Started</button>
</section>

<section class="features">
    <div class="feature-card">
        <h3><i class="fas fa-tachometer-alt"></i> Content Management System</h3>
        <p>
            Using a CMS allows you to easily set up and manage website elements such as carousels,
            blogs, footers, and more. You can create and manage carousels to showcase services,
            and maintain a blog to regularly publish new content.
        </p>
        <div class="status">Status: Complete</div>
    </div>

    <div class="feature-card">
        <h3><i class="fas fa-comments"></i> Basic Messaging System</h3>
        <p>
            A basic messaging system enables students or users to communicate with administrators
            or authorized personnel. Messages are sent to an inbox where they can be reviewed
            and responded to efficiently.
        </p>
        <div class="status">Status: Complete</div>
    </div>

    <div class="feature-card">
        <h3><i class="fas fa-user-graduate"></i> Digital Enrollment System</h3>
        <p>
            The enrollment system supports student registration, course management,
            academic record handling, and reporting. Students can select and register
            for courses directly through the system.
        </p>
        <div class="status">Status: Complete</div>
    </div>
</section>

<!-- LOGIN MODAL -->
<div class="modal" id="loginModal">
    <div class="modal-content">
        <h2><i class="fas fa-lock"></i> Login</h2>
        <form action="login.php" method="post">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login"><i class="fas fa-sign-in-alt"></i> Login</button>
        </form>
        <div class="close" onclick="closeLogin()"><i class="fas fa-times"></i> Cancel</div>
    </div>
</div>

<footer>
    <p>© <?php echo $year; ?> <?php echo $siteName; ?>. All rights reserved.</p>
    <div class="footer-links">
        <a href="#">Privacy Policy</a>
        <a href="#">Terms of Service</a>
        <a href="#">Contact Us</a>
        <a href="#">Help Center</a>
    </div>
</footer>

<script>
    function openLogin() {
        document.getElementById("loginModal").style.display = "flex";
    }

    function closeLogin() {
        document.getElementById("loginModal").style.display = "none";
    }

    // Close modal when clicking outside
    window.onclick = function(e) {
        const modal = document.getElementById("loginModal");
        if (e.target === modal) {
            modal.style.display = "none";
        }
    }
    
    // Add some interactive effects
    document.addEventListener('DOMContentLoaded', function() {
        const featureCards = document.querySelectorAll('.feature-card');
        featureCards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-10px)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
    });
</script>

</body>
</html>