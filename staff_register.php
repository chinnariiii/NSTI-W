<?php
// 1. DATABASE CONFIGURATION & CONNECTIVITY Handshake
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "college_db";

$conn = mysqli_connect($servername, $username, $password, $dbname);
if (!$conn) {
    header('Content-Type: application/json');
    die(json_encode(["status" => "error", "message" => "Database link offline: " . mysqli_connect_error()]));
}

// 2. BACKEND PROCESSING CONTROLLER (Intercepts AJAX form submissions)
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    header('Content-Type: application/json');

    $full_name    = mysqli_real_escape_string($conn, trim($_POST['full_name']));
    $email        = mysqli_real_escape_string($conn, trim($_POST['email']));
    $phone        = mysqli_real_escape_string($conn, trim($_POST['phone_number']));
    $department   = mysqli_real_escape_string($conn, $_POST['department'] ?? '');
    $designation  = mysqli_real_escape_string($conn, $_POST['designation'] ?? '');
    $joining_date = mysqli_real_escape_string($conn, trim($_POST['joining_date']));
    $raw_password = trim($_POST['password']);

    // Core empty field validation checks
    if (empty($full_name) || empty($email) || empty($phone) || empty($department) || empty($designation) || empty($joining_date) || empty($raw_password)) {
        echo json_encode(["status" => "error", "message" => "All inputs are required to complete onboarding."]);
        exit;
    }

    // Check for duplicate account email logs
    $checkEmail = mysqli_prepare($conn, "SELECT id FROM staff WHERE email = ?");  
    mysqli_stmt_bind_param($checkEmail, "s", $email);
    mysqli_stmt_execute($checkEmail);
    mysqli_stmt_store_result($checkEmail);
    
    if (mysqli_stmt_num_rows($checkEmail) > 0) {
        echo json_encode(["status" => "error", "message" => "This staff email is already registered."]);
        mysqli_stmt_close($checkEmail);
        mysqli_close($conn);
        exit;
    }
    mysqli_stmt_close($checkEmail);

    // Secure cryptographic password hash generation
    $hashed_password = password_hash($raw_password, PASSWORD_BCRYPT);

    // Secure database storage write via prepared statements
    $query = "INSERT INTO staff (full_name, email, phone_number, department, designation, joining_date, password) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt  = mysqli_prepare($conn, $query);
    
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "sssssss", $full_name, $email, $phone, $department, $designation, $joining_date, $hashed_password);
        if (mysqli_stmt_execute($stmt)) {
            echo json_encode(["status" => "success", "message" => "Staff account successfully saved to records system! Redirecting..."]);
        } else {
            echo json_encode(["status" => "error", "message" => "Database writing exception recorded. Please retry."]);
        }
        mysqli_stmt_close($stmt);
    } else {
        echo json_encode(["status" => "error", "message" => "Database statement preparation failure code verified."]);
    }
    mysqli_close($conn);
    exit; // Stop execution here so no HTML template mixes into the JSON response stream
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Registration | NSTI-Women College</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-blue: #001f5c;
            --accent-orange: #f05a28;
            --accent-orange-hover: #d44d1f;
            --accent-yellow: #ffb400;
            --bg-light: #f5f7fb;
            --transition-smooth: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }
        
        /* Reset default browser spacing rules */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body { 
            font-family: 'Poppins', sans-serif; 
            background-color: var(--bg-light); 
            color: #333; 
            min-height: 100vh; 
            display: flex; 
            flex-direction: column; 
        }

        /* --- Integrated Top Header Bar Styles --- */
        .top-header {
            background-color: #001f54; /* Deep Navy Blue */
            width: 100%;
            padding: 12px 0;
            font-size: 14px;
        }

        .header-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
        }

        .contact-info {
            display: flex;
            gap: 25px;
        }

        .info-item {
            display: flex;
            align-items: center;
            text-decoration: none;
            color: #ffffff;
            gap: 8px;
            transition: opacity 0.2s ease;
        }

        .info-item:hover {
            opacity: 0.85;
        }

        .icon-phone, .icon-email {
            color: #ffcc00; /* Gold/Yellow icons */
        }

        .icon-home {
            color: #ffffff;
        }
        /* --- End Top Header Bar Styles --- */

        .navbar { background: #ffffff !important; padding: 15px 0; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05); }
        .navbar-brand { font-weight: 700; font-size: 24px; color: var(--primary-blue) !important; text-decoration: none; }
        .navbar-brand span { color: var(--accent-yellow); }
        .registration-card { border: none; border-radius: 16px; box-shadow: 0 15px 35px rgba(0, 31, 92, 0.05); background: #ffffff; overflow: hidden; border: 1px solid rgba(0,0,0,0.02); }
        .form-header { background-color: var(--primary-blue); color: #ffffff; padding: 30px 25px; text-align: center; }
        .form-header h3 span { color: var(--accent-orange); }
        .btn-submit { background-color: var(--accent-orange); color: white; font-weight: 600; padding: 12px; border: none; border-radius: 8px; transition: var(--transition-smooth); width: 100%; }
        .btn-submit:hover { background-color: var(--accent-orange-hover); transform: translateY(-2px); box-shadow: 0 4px 12px rgba(240, 90, 40, 0.2); }
        .form-control, .form-select { padding: 12px 16px; border-radius: 8px; background-color: #f8fafc; border: 1px solid #e2e8f0; font-size: 14px; }
        .form-control:focus, .form-select:focus { background-color: #fff; border-color: var(--accent-orange); box-shadow: 0 0 0 3px rgba(240, 90, 40, 0.2); }
        .input-group-text { background-color: #f1f5f9; color: var(--primary-blue); border: 1px solid #e2e8f0; padding: 0 16px; }
        .form-label { color: #475569; font-weight: 500; font-size: 14px; }
        footer { background: var(--primary-blue); color: rgba(255, 255, 255, 0.75); padding: 24px 0; font-size: 14px; text-align: center; margin-top: auto; }
    </style>
</head>
<body>

    <div class="top-header">
        <div class="header-container">
            <div class="contact-info">
                <a href="tel:+919876543210" class="info-item">
                    <i class="fas fa-phone-alt icon-phone"></i>
                    <span>+91 9876543210</span>
                </a>
                <a href="mailto:info@nstiwomen.com" class="info-item">
                    <i class="fas fa-envelope icon-email"></i>
                    <span>info@nstiwomen.com</span>
                </a>
            </div>
            
            <div class="nav-links">
                <a href="index.html" class="info-item">
                    <i class="fas fa-home icon-home"></i>
                    <span>Return Home</span>
                </a>
            </div>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="index.html">NSTI-<span>Women</span></a>
        </div>
    </nav>

    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">
                <div class="card registration-card">
                    <div class="form-header">
                        <h3 class="fw-bold mb-1"><span>NSTI-Women</span> Staff Portal</h3>
                        <p class="mb-0 text-white-50 small">Fill out the official staff/faculty registration details below</p>
                    </div>
                    <div class="card-body p-4 p-md-5">
                        <div id="responseAlert" class="alert d-none py-2 px-3 small text-center" role="alert"></div>

                        <form id="collegeStaffForm" class="needs-validation" novalidate>
                            
                            <div class="mb-3">
                                <label class="form-label">Full Name</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user-tie"></i></span>
                                    <input type="text" name="full_name" class="form-control" placeholder="Enter Staff Full Name" required>
                                    <div class="invalid-feedback">Please provide your full identity name.</div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email Address</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                        <input type="email" name="email" class="form-control" placeholder="name@nstiwomen.com" required>
                                        <div class="invalid-feedback">A valid institutional email is required.</div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Contact Number</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                        <input type="tel" name="phone_number" class="form-control" placeholder="Mobile / Extension" required pattern="[0-9]{10,14}">
                                        <div class="invalid-feedback">Provide a valid contact number.</div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Assigned Department</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-building"></i></span>
                                        <select name="department" class="form-select" required>
                                            <option value="" selected disabled>Select Department</option>
                                            <option value="Computer Science / IT">Computer Science / IT</option>
                                            <option value="Fashion Design Technology">Fashion Design Technology</option>
                                            <option value="Cosmetology Department">Cosmetology Department</option>
                                            <option value="Administration Hub">Administration Hub</option>
                                        </select>
                                        <div class="invalid-feedback">Please select a department assignment.</div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Staff Designation</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-briefcase"></i></span>
                                        <select name="designation" class="form-select" required>
                                            <option value="" selected disabled>Select Role Type</option>
                                            <option value="Training Officer (TO)">Training Officer (TO)</option>
                                            <option value="Assistant Training Officer">Assistant Training Officer</option>
                                            <option value="Lab Instructor">Lab Instructor</option>
                                            <option value="Administrative Staff">Administrative Staff</option>
                                        </select>
                                        <div class="invalid-feedback">Please assign an institutional role title.</div>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Official Date of Joining</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-calendar-check"></i></span>
                                    <input type="date" name="joining_date" class="form-control" required>
                                    <div class="invalid-feedback">Please input initialization appointment date.</div>
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                        <input type="password" id="staffPassword" name="password" class="form-control" placeholder="Create Password" required minlength="6">
                                        <div class="invalid-feedback">Password must be at least 6 characters long.</div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Confirm Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-key"></i></span>
                                        <input type="password" id="confirmPassword" class="form-control" placeholder="Retype Password" required>
                                        <div class="invalid-feedback" id="confirmFeedback">Please confirm your password.</div>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-submit text-uppercase tracking-wide">
                                Submit Staff Registration <i class="fas fa-database ms-2"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <div class="container">
            <p class="mb-0">© 2026 National Skill Training Institute for Women. All Rights Reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.getElementById('collegeStaffForm').addEventListener('submit', function (e) {
        e.preventDefault();
        const form = this;
        const alertBox = document.getElementById('responseAlert');
        const password = document.getElementById('staffPassword').value;
        const confirmPassword = document.getElementById('confirmPassword').value;
        const confirmInput = document.getElementById('confirmPassword');
        const confirmFeedback = document.getElementById('confirmFeedback');

        alertBox.classList.add('d-none');
        alertBox.classList.remove('alert-success', 'alert-danger');
        confirmInput.setCustomValidity(""); 

        // Live validation check for matching passwords
        if (password !== confirmPassword) {
            confirmInput.setCustomValidity("Invalid");
            confirmFeedback.textContent = "Passwords do not match.";
            form.classList.add('was-validated');
            return;
        }

        if (!form.checkValidity()) {
            e.stopPropagation();
            form.classList.add('was-validated');
            return;
        }

        // Send parameters asynchronously back onto this file routine
        fetch('staff_register.php', {
            method: 'POST',
            body: new FormData(form)
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                alertBox.textContent = data.message;
                alertBox.className = "alert alert-success mt-2 py-2 text-center";
                alertBox.classList.remove('d-none');
                form.reset();
                form.classList.remove('was-validated');
                setTimeout(() => {
                    window.location.href = "login.php"; 
                }, 2000);
            } else {
                alertBox.textContent = data.message;
                alertBox.className = "alert alert-danger mt-2 py-2 text-center";
                alertBox.classList.remove('d-none');
            }
        })
        .catch(() => {
            alertBox.textContent = "A server communication or response parsing error occurred.";
            alertBox.className = "alert alert-danger mt-2 py-2 text-center";
            alertBox.classList.remove('d-none');
        });
    });
    </script>
</body>
</html>