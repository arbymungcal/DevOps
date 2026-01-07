<?php
session_start();
$siteName = "HCC SYSTEM";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Enrollment | <?php echo $siteName; ?></title>
    
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --hccp-blue: #2c5aa0;
            --hccp-dark-blue: #1e4a8a;
            --hccp-gold: #ffcc00;
            --hccp-orange: #ff9900;
            --hccp-light-blue: #e8f0fe;
        }
        
        * {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            color: #333;
        }
        
        /* HCCP HEADER */
        .hccp-header {
            background: linear-gradient(to right, var(--hccp-blue), var(--hccp-dark-blue));
            color: white;
            padding: 25px 0;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            border-bottom: 5px solid var(--hccp-gold);
        }
        
        .hccp-header h1 {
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
        
        /* MAIN CONTENT */
        .page-content {
            padding-top: 180px;
            padding-bottom: 50px;
        }
        
        /* FORM SECTIONS */
        .form-section {
            background: white;
            border-radius: 12px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 6px 20px rgba(44, 90, 160, 0.08);
            border-top: 5px solid var(--hccp-blue);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .form-section:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(44, 90, 160, 0.15);
        }
        
        .form-section h2 {
            color: var(--hccp-blue);
            font-weight: 700;
            margin-bottom: 25px;
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .form-section h2 i {
            color: var(--hccp-gold);
            font-size: 1.3rem;
        }
        
        /* FORM CONTROLS */
        .form-control, .form-select {
            border: 2px solid #e0e6ef;
            border-radius: 8px;
            padding: 12px 16px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--hccp-blue);
            box-shadow: 0 0 0 3px rgba(44, 90, 160, 0.1);
        }
        
        label {
            font-weight: 600;
            color: #444;
            margin-bottom: 8px;
            display: block;
        }
        
        /* RADIO BUTTONS CUSTOM */
        .appointment-radio {
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .appointment-radio input[type="radio"] {
            width: 22px;
            height: 22px;
            cursor: pointer;
            accent-color: var(--hccp-blue);
        }
        
        /* TABLE STYLING */
        .table {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            margin-top: 20px;
        }
        
        .table thead {
            background: linear-gradient(to right, var(--hccp-blue), var(--hccp-dark-blue));
            color: white;
        }
        
        .table th {
            font-weight: 600;
            padding: 16px;
            border: none;
        }
        
        .table td {
            padding: 16px;
            vertical-align: middle;
            border-color: #e0e6ef;
        }
        
        .table tbody tr {
            transition: background-color 0.2s ease;
        }
        
        .table tbody tr:hover {
            background-color: var(--hccp-light-blue);
        }
        
        /* SLOTS INDICATOR */
        .slots-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9rem;
        }
        
        .slots-available {
            background: linear-gradient(to right, #d4edda, #c3e6cb);
            color: #155724;
        }
        
        .slots-low {
            background: linear-gradient(to right, #fff3cd, #ffeaa7);
            color: #856404;
        }
        
        /* SUBMIT BUTTON */
        .btn-primary {
            background: linear-gradient(to right, var(--hccp-blue), var(--hccp-dark-blue));
            border: none;
            border-radius: 8px;
            padding: 14px 0;
            font-size: 1.1rem;
            font-weight: 700;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(44, 90, 160, 0.3);
            margin-top: 10px;
        }
        
        .btn-primary:hover {
            background: linear-gradient(to right, var(--hccp-dark-blue), #153a70);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(44, 90, 160, 0.4);
        }
        
        /* ALERT MESSAGES */
        .alert-success {
            background: linear-gradient(to right, #d4edda, #c3e6cb);
            color: #155724;
            border: none;
            border-radius: 10px;
            border-left: 5px solid #28a745;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(40, 167, 69, 0.2);
        }
        
        /* PROGRESS INDICATOR */
        .progress-container {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            border-top: 5px solid var(--hccp-gold);
        }
        
        .progress-steps {
            display: flex;
            justify-content: space-between;
            position: relative;
            margin-bottom: 20px;
        }
        
        .progress-steps:before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 3px;
            background: #e0e6ef;
            transform: translateY(-50%);
            z-index: 1;
        }
        
        .step {
            width: 40px;
            height: 40px;
            background: white;
            border: 3px solid #e0e6ef;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: #666;
            position: relative;
            z-index: 2;
        }
        
        .step.active {
            border-color: var(--hccp-blue);
            background: var(--hccp-blue);
            color: white;
            box-shadow: 0 0 0 5px rgba(44, 90, 160, 0.2);
        }
        
        .step-label {
            position: absolute;
            top: 50px;
            left: 50%;
            transform: translateX(-50%);
            white-space: nowrap;
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--hccp-blue);
        }
        
        /* REQUIRED FIELD INDICATOR */
        .required:after {
            content: " *";
            color: #e53935;
        }
        
        /* FOOTER */
        .hccp-footer {
            background: #1f2933;
            color: #ccc;
            text-align: center;
            padding: 25px;
            border-top: 5px solid var(--hccp-blue);
        }
        
        .hccp-footer p {
            margin-bottom: 10px;
        }
        
        .footer-links a {
            color: var(--hccp-gold);
            text-decoration: none;
            margin: 0 15px;
            transition: color 0.3s ease;
        }
        
        .footer-links a:hover {
            color: white;
            text-decoration: underline;
        }
        
        /* RESPONSIVE DESIGN */
        @media (max-width: 768px) {
            .page-content {
                padding-top: 160px;
                padding-left: 15px;
                padding-right: 15px;
            }
            
            .hccp-header h1 {
                font-size: 2rem;
            }
            
            .hccp-header p {
                font-size: 1.1rem;
            }
            
            .form-section {
                padding: 20px;
            }
            
            .table {
                font-size: 0.9rem;
            }
            
            .table th, .table td {
                padding: 12px 8px;
            }
        }
    </style>
</head>
<body>

<!-- HCCP HEADER -->
<div class="hccp-header">
    <h1>HOLY CROSS COLLEGE</h1>
    <p>STUDENT ENROLLMENT PORTAL</p>
</div>

<?php require "components/nav.php"; ?>

<div class="page-content">
    <div class="container">
        <!-- PROGRESS INDICATOR -->
        <div class="progress-container">
            <h3 class="text-center mb-4" style="color: var(--hccp-blue);">
                <i class="fas fa-user-graduate me-2"></i>Enrollment Application
            </h3>
            <div class="progress-steps">
                <div class="step active">
                    <span>1</span>
                    <div class="step-label">Schedule</div>
                </div>
                <div class="step">
                    <span>2</span>
                    <div class="step-label">Account</div>
                </div>
                <div class="step">
                    <span>3</span>
                    <div class="step-label">Education</div>
                </div>
                <div class="step">
                    <span>4</span>
                    <div class="step-label">Personal</div>
                </div>
                <div class="step">
                    <span>5</span>
                    <div class="step-label">Submit</div>
                </div>
            </div>
        </div>
        
        <!-- MESSAGE -->
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-success text-center">
                <i class="fas fa-check-circle me-2"></i>
                <?= $_SESSION['message']; unset($_SESSION['message']); ?>
            </div>
        <?php endif; ?>
        
        <form method="post">
            <!-- APPOINTMENT SCHEDULE -->
            <div class="form-section">
                <h2><i class="fas fa-calendar-alt"></i> 1. Select Your Appointment Schedule</h2>
                <p class="text-muted mb-4">Choose your preferred enrollment schedule from the available slots below:</p>
                
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Available Slots</th>
                                <th class="text-center">Select</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>March 15, 2025 | Saturday</strong></td>
                                <td>9:00 AM - 10:00 AM</td>
                                <td><span class="slots-badge slots-available">10 slots available</span></td>
                                <td class="appointment-radio">
                                    <input type="radio" name="appointmentID" value="1" required>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>March 16, 2025 | Sunday</strong></td>
                                <td>1:00 PM - 2:00 PM</td>
                                <td><span class="slots-badge slots-low">8 slots available</span></td>
                                <td class="appointment-radio">
                                    <input type="radio" name="appointmentID" value="2">
                                </td>
                            </tr>
                            <tr>
                                <td><strong>March 17, 2025 | Monday</strong></td>
                                <td>3:00 PM - 4:00 PM</td>
                                <td><span class="slots-badge slots-available">12 slots available</span></td>
                                <td class="appointment-radio">
                                    <input type="radio" name="appointmentID" value="3">
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- STUDENT PORTAL ACCOUNT -->
            <div class="form-section">
                <h2><i class="fas fa-user-circle"></i> 2. Create Your Student Portal Account</h2>
                
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="required">Username</label>
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="Choose username" required>
                            <span class="input-group-text" style="background: var(--hccp-light-blue); color: var(--hccp-blue); font-weight: 600;">@student</span>
                        </div>
                        <small class="text-muted">This will be your login username</small>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <label class="required">Email Address</label>
                        <input type="email" class="form-control" placeholder="name@example.com" required>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="required">Password</label>
                        <input type="password" class="form-control" placeholder="Create strong password" required>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <label class="required">Confirm Password</label>
                        <input type="password" class="form-control" placeholder="Re-enter password" required>
                    </div>
                </div>
                
                <div class="alert alert-info" style="background: var(--hccp-light-blue); border-left: 4px solid var(--hccp-blue);">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Important:</strong> Your student portal account will be used for all academic transactions and communications.
                </div>
            </div>

            <!-- EDUCATIONAL ATTAINMENT -->
            <div class="form-section">
                <h2><i class="fas fa-graduation-cap"></i> 3. Educational Attainment</h2>
                
                <div class="mb-4">
                    <label class="required mb-3">Elementary</label>
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <input type="text" class="form-control" placeholder="School Name" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <input type="text" class="form-control" placeholder="Year Graduated" required>
                        </div>
                    </div>
                </div>
                
                <div class="mb-4">
                    <label class="required mb-3">Junior High School</label>
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <input type="text" class="form-control" placeholder="School Name" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <input type="text" class="form-control" placeholder="Year Graduated" required>
                        </div>
                    </div>
                </div>
                
                <div class="mb-4">
                    <label class="required mb-3">Senior High School</label>
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <input type="text" class="form-control" placeholder="School Name" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <input type="text" class="form-control" placeholder="Year Graduated" required>
                        </div>
                    </div>
                </div>
            </div>

            <!-- STUDENT INFORMATION -->
            <div class="form-section">
                <h2><i class="fas fa-id-card"></i> 4. Personal Information</h2>
                
                <div class="row mb-4">
                    <div class="col-md-4 mb-3">
                        <label class="required">Last Name</label>
                        <input class="form-control" placeholder="Family name" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="required">First Name</label>
                        <input class="form-control" placeholder="Given name" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label>Middle Name</label>
                        <input class="form-control" placeholder="Middle name">
                    </div>
                </div>
                
                <div class="row mb-4">
                    <div class="col-md-4 mb-3">
                        <label class="required">Sex</label>
                        <select class="form-select" required>
                            <option value="" selected disabled>Select gender</option>
                            <option>Male</option>
                            <option>Female</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="required">Date of Birth</label>
                        <input type="date" class="form-control" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="required">Civil Status</label>
                        <select class="form-select" required>
                            <option value="" selected disabled>Select status</option>
                            <option>Single</option>
                            <option>Married</option>
                            <option>Widowed</option>
                        </select>
                    </div>
                </div>
                
                <div class="row mb-4">
                    <div class="col-md-6 mb-3">
                        <label class="required">Contact Number</label>
                        <div class="input-group">
                            <span class="input-group-text" style="background: var(--hccp-light-blue);">+63</span>
                            <input type="text" class="form-control" maxlength="10" placeholder="9123456789" required>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="required">Nationality</label>
                        <input type="text" class="form-control" placeholder="Filipino" required>
                    </div>
                </div>
                
                <div class="mb-4">
                    <label class="required">Home Address</label>
                    <textarea class="form-control" rows="3" placeholder="Complete home address including barangay, city/municipality, province" required></textarea>
                </div>
            </div>

            <!-- COURSE SELECTION -->
            <div class="form-section">
                <h2><i class="fas fa-book-open"></i> 5. Academic Information</h2>
                
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="required">Course</label>
                        <select class="form-select" required>
                            <option value="" selected disabled>Choose your course...</option>
                            <option>BS in Information Technology</option>
                            <option>BS in Computer Science</option>
                            <option>BS in Business Administration</option>
                            <option>BS in Education</option>
                            <option>BS in Psychology</option>
                        </select>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <label class="required">Year Level</label>
                        <select class="form-select" required>
                            <option value="" selected disabled>Select year level...</option>
                            <option>First Year</option>
                            <option>Second Year</option>
                            <option>Third Year</option>
                            <option>Fourth Year</option>
                        </select>
                    </div>
                </div>
                
                <div class="mb-4">
                    <label>Preferred Major (if applicable)</label>
                    <input type="text" class="form-control" placeholder="e.g., Network Security, Software Development">
                </div>
            </div>

            <!-- DATA PRIVACY AND SUBMISSION -->
            <div class="form-section" style="border-top: 5px solid var(--hccp-gold);">
                <h2><i class="fas fa-shield-alt"></i> 6. Data Privacy & Submission</h2>
                
                <div class="alert alert-info mb-4" style="background: var(--hccp-light-blue); border-left: 4px solid var(--hccp-blue);">
                    <h5 class="alert-heading"><i class="fas fa-lock me-2"></i>Data Privacy Notice</h5>
                    <p class="mb-2">
                        Holy Cross College complies with the Data Privacy Act of 2012. All information collected 
                        will be used strictly for enrollment, academic, and administrative purposes. Your personal 
                        data will be protected and will not be shared with third parties without your consent.
                    </p>
                </div>
                
                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" id="privacyAgreement" required style="width: 20px; height: 20px; accent-color: var(--hccp-blue);">
                    <label class="form-check-label" for="privacyAgreement">
                        I have read and agree to the <a href="#" style="color: var(--hccp-blue); font-weight: 600;">Data Privacy Policy</a> of Holy Cross College.
                    </label>
                </div>
                
                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" id="infoAccuracy" required style="width: 20px; height: 20px; accent-color: var(--hccp-blue);">
                    <label class="form-check-label" for="infoAccuracy">
                        I certify that all information provided in this enrollment form is true and accurate to the best of my knowledge.
                    </label>
                </div>
                
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane me-2"></i>Submit Enrollment Application
                    </button>
                </div>
                
                <p class="text-center text-muted mt-3">
                    <i class="fas fa-info-circle me-1"></i>
                    You will receive a confirmation email with your enrollment reference number.
                </p>
            </div>
        </form>
    </div>
</div>

<!-- HCCP FOOTER -->
<footer class="hccp-footer">
    <p>© <?php echo date("Y"); ?> Holy Cross College. All rights reserved.</p>
    <div class="footer-links">
        <a href="#">Privacy Policy</a>
        <a href="#">Terms of Service</a>
        <a href="#">Contact Admissions</a>
        <a href="#">FAQs</a>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Form validation and interactivity
    document.addEventListener('DOMContentLoaded', function() {
        // Highlight selected appointment
        const appointmentRadios = document.querySelectorAll('input[name="appointmentID"]');
        appointmentRadios.forEach(radio => {
            radio.addEventListener('change', function() {
                // Remove highlight from all rows
                document.querySelectorAll('.table tbody tr').forEach(row => {
                    row.style.backgroundColor = '';
                });
                
                // Highlight selected row
                if (this.checked) {
                    const selectedRow = this.closest('tr');
                    selectedRow.style.backgroundColor = '#f0f7ff';
                    selectedRow.style.borderLeft = '4px solid #2c5aa0';
                }
            });
        });
        
        // Password strength indicator
        const passwordInput = document.querySelector('input[type="password"]');
        if (passwordInput) {
            passwordInput.addEventListener('input', function() {
                const password = this.value;
                let strength = 'Weak';
                let color = '#e53935';
                
                if (password.length >= 8) {
                    strength = 'Medium';
                    color = '#ff9900';
                }
                if (password.length >= 12 && /[A-Z]/.test(password) && /[0-9]/.test(password) && /[^A-Za-z0-9]/.test(password)) {
                    strength = 'Strong';
                    color = '#4CAF50';
                }
                
                // Create or update strength indicator
                let indicator = document.getElementById('password-strength');
                if (!indicator) {
                    indicator = document.createElement('div');
                    indicator.id = 'password-strength';
                    this.parentNode.appendChild(indicator);
                }
                
                indicator.innerHTML = `<small style="color: ${color}; font-weight: 600;">Password Strength: ${strength}</small>`;
            });
        }
        
        // Form submission confirmation
        const form = document.querySelector('form');
        form.addEventListener('submit', function(e) {
            if (!document.getElementById('privacyAgreement').checked || !document.getElementById('infoAccuracy').checked) {
                e.preventDefault();
                alert('Please agree to the Data Privacy Policy and certify the accuracy of your information.');
                return false;
            }
            
            const confirmed = confirm('Are you sure you want to submit your enrollment application?');
            if (!confirmed) {
                e.preventDefault();
            }
        });
    });
</script>
</body>
</html>