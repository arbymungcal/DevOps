<?php
session_start();
$siteName = "HCC SYSTEM";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Us | <?php echo $siteName; ?></title>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --hccp-blue: #2c5aa0;
            --hccp-dark-blue: #1e4a8a;
            --hccp-gold: #ffcc00;
            --hccp-orange: #ff9900;
            --hccp-light-blue: #e8f0fe;
            --hccp-teal: #0b4f6c;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            min-height: 100vh;
            color: #333;
            padding-top: 80px; /* Added padding to prevent header overlap */
        }
        
        /* HCCP HEADER - FIXED POSITION */
        .hccp-header {
            background: linear-gradient(to right, var(--hccp-blue), var(--hccp-dark-blue));
            color: white;
            padding: 15px 0; /* Reduced padding */
            text-align: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            border-bottom: 3px solid var(--hccp-gold);
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
        }
        
        .hccp-header h1 {
            font-size: 1.8rem; /* Smaller font size */
            font-weight: 800;
            letter-spacing: 1px;
            margin-bottom: 3px;
        }
        
        .hccp-header p {
            font-size: 1rem; /* Smaller font size */
            opacity: 0.9;
            font-weight: 300;
        }

        /* MAIN CONTAINER */
        .container {
            max-width: 1200px;
            margin: 20px auto; /* Reduced top margin */
            display: flex;
            min-height: 600px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border-radius: 15px;
            overflow: hidden;
        }

        /* LEFT FORM SECTION */
        .contact-form {
            width: 60%;
            padding: 40px; /* Reduced padding */
            background: white;
            position: relative;
        }

        .contact-form:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px; /* Thinner line */
            background: linear-gradient(to right, var(--hccp-blue), var(--hccp-gold));
        }

        .contact-form h2 {
            margin-bottom: 25px;
            color: var(--hccp-blue);
            font-size: 1.8rem; /* Smaller font */
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .contact-form h2 i {
            color: var(--hccp-gold);
            font-size: 1.5rem;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .contact-form label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: #444;
            font-size: 0.95rem;
        }

        .contact-form input,
        .contact-form textarea,
        .contact-form select {
            width: 100%;
            padding: 12px 16px; /* Slightly reduced padding */
            border: 2px solid #e0e6ef;
            border-radius: 8px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background: white;
        }

        .contact-form input:focus,
        .contact-form textarea:focus,
        .contact-form select:focus {
            outline: none;
            border-color: var(--hccp-blue);
            box-shadow: 0 0 0 3px rgba(44, 90, 160, 0.1);
        }

        .contact-form textarea {
            resize: vertical;
            min-height: 100px; /* Reduced height */
        }

        /* CAPTCHA SECTION */
        .captcha-section {
            background: var(--hccp-light-blue);
            padding: 15px; /* Reduced padding */
            border-radius: 10px;
            margin: 25px 0; /* Reduced margin */
            border-left: 4px solid var(--hccp-blue);
        }

        .captcha-row {
            display: flex;
            align-items: center;
            gap: 15px; /* Reduced gap */
            margin-top: 12px;
        }

        .captcha-box {
            background: white;
            padding: 12px 20px; /* Reduced padding */
            font-weight: bold;
            letter-spacing: 3px;
            font-size: 1.3rem; /* Smaller font */
            color: var(--hccp-blue);
            border-radius: 6px;
            border: 2px dashed var(--hccp-blue);
            text-align: center;
            min-width: 130px; /* Reduced width */
        }

        .captcha-refresh {
            background: none;
            border: none;
            color: var(--hccp-blue);
            font-size: 1.1rem; /* Smaller icon */
            cursor: pointer;
            padding: 4px;
            transition: transform 0.3s ease;
        }

        .captcha-refresh:hover {
            transform: rotate(90deg);
        }

        .captcha-input {
            flex: 1;
        }

        /* SEND BUTTON */
        .send-btn {
            margin-top: 20px;
            width: 100%;
            padding: 14px; /* Reduced padding */
            border: none;
            background: linear-gradient(to right, var(--hccp-blue), var(--hccp-dark-blue));
            color: white;
            font-size: 1rem; /* Smaller font */
            font-weight: 700;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            letter-spacing: 1px;
            box-shadow: 0 4px 15px rgba(44, 90, 160, 0.3);
        }

        .send-btn:hover {
            background: linear-gradient(to right, var(--hccp-dark-blue), #153a70);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(44, 90, 160, 0.4);
        }

        /* RIGHT INFO PANEL */
        .contact-info {
            width: 40%;
            background: linear-gradient(135deg, var(--hccp-blue), var(--hccp-teal));
            color: white;
            padding: 40px 30px; /* Reduced padding */
            position: relative;
            overflow: hidden;
        }

        .contact-info:before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100%;
            height: 100%;
            background: url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80');
            opacity: 0.1;
            background-size: cover;
        }

        .contact-info h3 {
            margin-bottom: 30px; /* Reduced margin */
            font-size: 1.6rem; /* Smaller font */
            font-weight: 700;
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .contact-info h3 i {
            color: var(--hccp-gold);
        }

        /* INFO ITEMS */
        .info-item {
            margin-bottom: 25px; /* Reduced margin */
            position: relative;
            z-index: 1;
            padding-left: 32px; /* Reduced padding */
            transition: transform 0.3s ease;
        }

        .info-item:hover {
            transform: translateX(5px);
        }

        .info-item i {
            position: absolute;
            left: 0;
            top: 0;
            font-size: 1.1rem; /* Smaller icon */
            color: var(--hccp-gold);
            background: rgba(255, 255, 255, 0.1);
            width: 26px; /* Smaller circle */
            height: 26px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .info-item strong {
            display: block;
            font-size: 1rem; /* Smaller font */
            margin-bottom: 4px;
            color: white;
        }

        .info-item span {
            display: block;
            opacity: 0.9;
            line-height: 1.5;
            font-size: 0.9rem; /* Smaller font */
        }

        /* CONTACT METHODS */
        .contact-methods {
            margin-top: 30px; /* Reduced margin */
            position: relative;
            z-index: 1;
        }

        .method-title {
            font-size: 1rem; /* Smaller font */
            font-weight: 600;
            margin-bottom: 12px;
            color: var(--hccp-gold);
        }

        .method-list {
            list-style: none;
        }

        .method-list li {
            margin-bottom: 10px; /* Reduced margin */
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.9rem; /* Smaller font */
        }

        .method-list i {
            color: var(--hccp-gold);
            font-size: 0.9rem; /* Smaller icon */
        }

        /* FOOTER */
        .hccp-footer {
            background: #1f2933;
            color: #ccc;
            text-align: center;
            padding: 20px; /* Reduced padding */
            margin-top: 40px; /* Reduced margin */
            border-top: 3px solid var(--hccp-blue);
        }

        .hccp-footer p {
            margin-bottom: 8px;
            font-size: 0.9rem; /* Smaller font */
        }

        .footer-links a {
            color: var(--hccp-gold);
            text-decoration: none;
            margin: 0 12px; /* Reduced margin */
            font-size: 0.9rem; /* Smaller font */
            transition: color 0.3s ease;
        }

        .footer-links a:hover {
            color: white;
            text-decoration: underline;
        }

        /* RESPONSIVE DESIGN */
        @media(max-width: 992px) {
            .container {
                flex-direction: column;
                margin: 20px;
                margin-top: 20px; /* Reduced top margin */
            }
            
            .contact-form, .contact-info {
                width: 100%;
            }
            
            .hccp-header h1 {
                font-size: 1.6rem; /* Even smaller on mobile */
            }
            
            .hccp-header p {
                font-size: 0.9rem;
            }
            
            .contact-form, .contact-info {
                padding: 25px; /* Reduced padding */
            }
        }

        @media(max-width: 576px) {
            body {
                padding-top: 70px; /* Less padding on mobile */
            }
            
            .hccp-header {
                padding: 10px 0; /* Even less padding */
            }
            
            .captcha-row {
                flex-direction: column;
                align-items: stretch;
            }
            
            .captcha-box {
                min-width: auto;
                text-align: center;
            }
            
            .contact-form h2 {
                font-size: 1.5rem;
            }
            
            .contact-info h3 {
                font-size: 1.4rem;
            }
        }
    </style>
</head>
<body>



<?php require "components/nav.php"; ?>

<div class="container">
    <!-- LEFT FORM -->
    <div class="contact-form">
        <h2><i class="fas fa-headset"></i> Contact Us</h2>
        <p class="form-intro" style="color: #666; margin-bottom: 25px; line-height: 1.6; font-size: 0.95rem;">
            We're here to help! Please fill out the form below and our team will get back to you 
            within 24-48 hours. For urgent matters, please call our hotline numbers.
        </p>

        <div class="form-group">
            <label for="name">Full Name</label>
            <input type="text" id="name" placeholder="Enter your full name" required>
        </div>

        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" placeholder="youremail@example.com" required>
        </div>

        <div class="form-group">
            <label for="category">Inquiry Category</label>
            <select id="category" required>
                <option value="" selected disabled>Select a category</option>
                <option>Admissions & Enrollment</option>
                <option>Academic Concerns</option>
                <option>Student Services</option>
                <option>Technical Support</option>
                <option>Administrative</option>
                <option>Other Inquiries</option>
            </select>
        </div>

        <div class="form-group">
            <label for="message">Your Message</label>
            <textarea id="message" placeholder="Please provide detailed information about your inquiry..." required></textarea>
        </div>

        <!-- CAPTCHA SECTION -->
        <div class="captcha-section">
            <label style="color: var(--hccp-blue); font-weight: 700; font-size: 0.95rem;">Security Verification</label>
            <p style="color: #666; font-size: 0.85rem; margin-bottom: 8px;">
                Please enter the code below to verify you're not a robot
            </p>
            
            <div class="captcha-row">
                <div>
                    <div class="captcha-box" id="captchaDisplay">IJIMrHd</div>
                    <button type="button" class="captcha-refresh" id="refreshCaptcha" title="Refresh Captcha">
                        <i class="fas fa-sync-alt"></i>
                    </button>
                </div>

                <div class="captcha-input">
                    <input type="text" id="captchaInput" placeholder="Enter the code above" required>
                </div>
            </div>
        </div>

        <div class="form-group">
            <div class="form-check" style="display: flex; align-items: center; gap: 8px;">
                <input type="checkbox" id="privacyCheck" required style="width: 16px; height: 16px; accent-color: var(--hccp-blue);">
                <label for="privacyCheck" style="margin-bottom: 0; font-weight: normal; font-size: 0.9rem;">
                    I agree to the <a href="#" style="color: var(--hccp-blue); text-decoration: none; font-weight: 600;">privacy policy</a> 
                    and consent to Holy Cross College processing my personal information.
                </label>
            </div>
        </div>

        <button class="send-btn">
            <i class="fas fa-paper-plane me-2"></i>Send Message
        </button>
    </div>

    <!-- RIGHT INFO PANEL -->
    <div class="contact-info">
        <h3><i class="fas fa-info-circle"></i> Contact Information</h3>

        <div class="info-item">
            <i class="fas fa-university"></i>
            <strong>Holy Cross College</strong>
            <span>Sta. Lucia, Sta. Ana, Pampanga</span>
        </div>

        <div class="info-item">
            <i class="fas fa-map-marker-alt"></i>
            <strong>Campus Address</strong>
            <span>Sta. Lucia, Sta. Ana, Pampanga 2022<br>Philippines</span>
        </div>

        <div class="info-item">
            <i class="fas fa-envelope"></i>
            <strong>General Inquiries</strong>
            <span>info@hccp.edu.ph</span>
        </div>

        <div class="info-item">
            <i class="fas fa-phone-alt"></i>
            <strong>Telephone Numbers</strong>
            <span>(045) 123-4567<br>(045) 891-0111</span>
        </div>

        <div class="info-item">
            <i class="fas fa-mobile-alt"></i>
            <strong>Mobile Hotline</strong>
            <span>+63 917 123 4567 (Globe)<br>+63 999 987 6543 (Smart)</span>
        </div>

        <div class="info-item">
            <i class="fas fa-clock"></i>
            <strong>Office Hours</strong>
            <span>Monday to Friday: 8:00 AM - 5:00 PM<br>Saturday: 8:00 AM - 12:00 NN</span>
        </div>

        <!-- CONTACT METHODS -->
        <div class="contact-methods">
            <div class="method-title">Other Contact Methods</div>
            <ul class="method-list">
                <li><i class="fas fa-comment-alt"></i> <span>Live Chat Support (Website)</span></li>
                <li><i class="fab fa-facebook-messenger"></i> <span>Facebook Messenger</span></li>
                <li><i class="fas fa-fax"></i> <span>Fax: (045) 123-4568</span></li>
                <li><i class="fab fa-facebook"></i> <span>Facebook: /HolyCrossCollegePH</span></li>
            </ul>
        </div>
    </div>
</div>

<!-- FOOTER -->
<footer class="hccp-footer">
    <p>© <?php echo date("Y"); ?> Holy Cross College. All rights reserved.</p>
    <div class="footer-links">
        <a href="#">Privacy Policy</a>
        <a href="#">Terms of Service</a>
        <a href="#">Site Map</a>
        <a href="#">Accessibility</a>
        <a href="#">Careers</a>
    </div>
</footer>

<script>
    // CAPTCHA functionality
    function generateCaptcha() {
        const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789';
        let captcha = '';
        for (let i = 0; i < 7; i++) {
            captcha += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        return captcha;
    }

    // Initialize CAPTCHA
    let currentCaptcha = 'IJIMrHd';
    const captchaDisplay = document.getElementById('captchaDisplay');
    const refreshBtn = document.getElementById('refreshCaptcha');
    const captchaInput = document.getElementById('captchaInput');

    // Refresh CAPTCHA
    refreshBtn.addEventListener('click', function() {
        currentCaptcha = generateCaptcha();
        captchaDisplay.textContent = currentCaptcha;
        captchaInput.value = '';
    });

    // Form submission
    document.querySelector('.send-btn').addEventListener('click', function(e) {
        e.preventDefault();
        
        // Validate CAPTCHA
        if (captchaInput.value.toUpperCase() !== currentCaptcha.toUpperCase()) {
            alert('Invalid CAPTCHA code. Please try again.');
            captchaInput.focus();
            currentCaptcha = generateCaptcha();
            captchaDisplay.textContent = currentCaptcha;
            return;
        }
        
        // Validate privacy checkbox
        const privacyCheck = document.getElementById('privacyCheck');
        if (!privacyCheck.checked) {
            alert('Please agree to the privacy policy before submitting.');
            privacyCheck.focus();
            return;
        }
        
        // Validate required fields
        const requiredFields = document.querySelectorAll('[required]');
        let allValid = true;
        
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                allValid = false;
                field.style.borderColor = '#e53935';
            }
        });
        
        if (!allValid) {
            alert('Please fill in all required fields.');
            return;
        }
        
        // Success message
        alert('Thank you for contacting Holy Cross College! Your message has been sent. We will respond within 24-48 hours.');
        
        // Reset form
        document.querySelectorAll('input, textarea, select').forEach(field => {
            field.value = '';
        });
        currentCaptcha = generateCaptcha();
        captchaDisplay.textContent = currentCaptcha;
        privacyCheck.checked = false;
    });

    // Remove error styling when user starts typing
    document.querySelectorAll('input, textarea, select').forEach(field => {
        field.addEventListener('input', function() {
            this.style.borderColor = '#e0e6ef';
        });
    });
</script>
</body>
</html>