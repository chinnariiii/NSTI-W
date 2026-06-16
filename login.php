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

// 2. BACKEND AUTHENTICATION PROCESSOR (Intercepts AJAX POST requests)
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    session_start();
    header('Content-Type: application/json');
    
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        echo json_encode(["status" => "error", "message" => "Please fill in all mandatory fields."]);
        exit;
    }

    // --- STRATEGY A: CHECK THE STUDENTS DIRECTORY TABLE ---
    $student_query = "SELECT id, full_name, password FROM students WHERE email = ?";
    $stmt = mysqli_prepare($conn, $student_query);
    
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($result)) {
            // Evaluates secure BCrypt token hashes OR plain text strings fallback directly
            if (password_verify($password, $row['password']) || $password === $row['password']) {
                $_SESSION['user_id']   = $row['id'];
                $_SESSION['user_name'] = $row['full_name'];
                $_SESSION['user_role'] = 'student';

                echo json_encode([
                    "status" => "success",
                    "message" => "Student login successful! Redirecting...",
                    "redirect" => "student_dashboard.php"
                ]);
                mysqli_stmt_close($stmt);
                mysqli_close($conn);
                exit;
            }
        }
        mysqli_stmt_close($stmt);
    }

    // --- STRATEGY B: CHECK THE STAFF DIRECTORY TABLE ---
    $staff_query = "SELECT id, full_name, password FROM staff WHERE email = ?";
    $stmt = mysqli_prepare($conn, $staff_query);
    
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($result)) {
            // Evaluates secure BCrypt token hashes OR plain text strings fallback directly
            if (password_verify($password, $row['password']) || $password === $row['password']) {
                $_SESSION['user_id']   = $row['id'];
                $_SESSION['user_name'] = $row['full_name'];
                $_SESSION['user_role'] = 'staff';

                echo json_encode([
                    "status" => "success",
                    "message" => "Staff login successful! Redirecting...",
                    "redirect" => "staff_dashboard.php"
                ]);
                mysqli_stmt_close($stmt);
                mysqli_close($conn);
                exit;
            }
        }
        mysqli_stmt_close($stmt);
    }

    // Fallback response rejection error layer output if no records matched across tables
    echo json_encode(["status" => "error", "message" => "Invalid account authentication credentials mapping."]);
    mysqli_close($conn);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campus Portal Login | NSTI-Women</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style>
        :root {
            --primary-blue: #001f5c;
            --accent-yellow: #ffb400;
            --text-dark: #1e293b;
            --text-muted: #64748b;
            --bg-light: #f8fafc;
            --transition-smooth: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .top-bar {
            background-color: var(--primary-blue);
            color: #fff;
            font-size: 13.5px;
            padding: 10px 0;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .header-container {
            max-width: 1240px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
        }
        .contact-info { display: flex; gap: 24px; }
        .info-item {
            display: flex;
            align-items: center;
            text-decoration: none;
            color: rgba(255, 255, 255, 0.9);
            gap: 8px;
            transition: var(--transition-smooth);
        }
        .info-item:hover { color: var(--accent-yellow); }

        .main-content {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 0;
        }

        .split-container {
            background: #ffffff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(0, 31, 92, 0.05);
            border: 1px solid rgba(0, 31, 92, 0.02);
            width: 100%;
            max-width: 960px;
        }

        .brand-side {
            background: linear-gradient(rgba(0, 31, 92, 0.88), rgba(0, 15, 50, 0.95)), url('colg.png') center/cover no-repeat;
            padding: 45px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            color: #ffffff;
        }
        .brand-logo { font-size: 24px; font-weight: 700; }
        .brand-logo span { color: var(--accent-yellow); }
        .brand-message h2 { font-weight: 700; line-height: 1.3; margin-bottom: 15px; }
        .brand-message p { color: rgba(255, 255, 255, 0.8); font-size: 14.5px; line-height: 1.6; font-weight: 300; }

        .form-side { padding: 45px; }
        .form-header h4 { color: var(--primary-blue); font-weight: 700; }
        .form-control {
            padding: 12px 16px;
            border-radius: 10px;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            font-size: 14.5px;
            transition: var(--transition-smooth);
        }
        .form-control:focus {
            background-color: #ffffff;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(0, 31, 92, 0.1);
        }
        .input-group-text {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            color: var(--text-muted);
            padding: 0 16px;
            border-radius: 10px;
        }
        
        .btn-submit {
            background-color: var(--primary-blue);
            color: #ffffff;
            font-weight: 600;
            padding: 12.5px;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            letter-spacing: 0.5px;
            transition: var(--transition-smooth);
        }
        .btn-submit:hover {
            background-color: #001236;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 31, 92, 0.15);
            color: #ffffff;
        }

        footer {
            background: #00153d;
            color: rgba(255, 255, 255, 0.6);
            padding: 24px 0;
            font-size: 14px;
            text-align: center;
            border-top: 1px solid rgba(255,255,255,0.05);
        }

        @media(max-width: 767.98px) {
            .brand-side { display: none !important; }
            .form-side { padding: 35px 24px; }
        }
    </style>
</head>
<body>

    <div class="top-bar d-none d-sm-block">
        <div class="header-container">
            <div class="contact-info">
                <a href="tel:+919876543210" class="info-item">
                    <i class="fas fa-phone-alt text-warning"></i>
                    <span>+91 9876543210</span>
                </a>
                <a href="mailto:info@nstiwomen.com" class="info-item">
                    <i class="fas fa-envelope text-warning"></i>
                    <span>info@nstiwomen.com</span>
                </a>
            </div>
            <div>
                <a href="index.html" class="info-item fw-medium">
                    <i class="fas fa-home"></i>
                    <span>Return Home</span>
                </a>
            </div>
        </div>
    </div>

    <main class="main-content">
        <div class="container d-flex justify-content-center px-3">
            <div class="split-container">
                <div class="row g-0">
                    
                    <div class="col-md-5 brand-side d-flex flex-column">
                        <div class="brand-logo">NSTI-<span>Women</span></div>
                        <div class="brand-message">
                            <h2>Advance Your Vocational Power</h2>
                            <p>Sign in to connect straight to your live trade learning modules, monitor curriculum records, and track active industrial placement status lines.</p>
                        </div>
                        <div class="small opacity-50">DGT Portal Access Module © 2026</div>
                    </div>

                    <div class="col-md-7 form-side d-flex flex-column justify-content-center">
                        <div class="form-header mb-4 text-center text-md-start">
                            <h4>Unified Portal Sign In</h4>
                            <p class="text-muted small mb-0">Provide student or faculty credentials to access your dashboard segment</p>
                        </div>

                        <div id="loginAlert" class="alert d-none py-2 px-3 small text-center" role="alert"></div>

                        <form id="modalLoginForm" class="needs-validation" novalidate>
                            
                            <div class="mb-3">
                                <label class="form-label small fw-semibold text-secondary">Account Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text border-end-0"><i class="bi bi-envelope"></i></span>
                                    <input type="email" name="email" id="loginEmail" class="form-control border-start-0 shadow-none" placeholder="name@college.edu" required>
                                    <div class="invalid-feedback">Please provide your registered account email identity string.</div>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label class="form-label small fw-semibold text-secondary mb-0">Account Password</label>
                                </div>
                                <div class="input-group">
                                    <span class="input-group-text border-end-0"><i class="bi bi-lock"></i></span>
                                    <input type="password" name="password" id="loginPassword" class="form-control border-start-0 shadow-none" placeholder="••••••••" required>
                                    <div class="invalid-feedback">Security password entry parameter is required.</div>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-submit w-100 text-uppercase tracking-wide">
                                Verify & Secure Sign In <i class="bi bi-box-arrow-in-right ms-1"></i>
                            </button>

                            <div class="text-center mt-4">
                                <p class="small text-muted mb-0">Not registered yet? <a href="index.html" class="text-decoration-none fw-semibold" style="color: var(--primary-blue);">Join Hub Portal</a></p>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </main>

    <footer>
        <div class="container">
            <p class="mb-0">© 2026 National Skill Training Institute for Women. All Rights Reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    document.getElementById('modalLoginForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const form = this;
        const alertBox = document.getElementById('loginAlert');
        
        alertBox.classList.add('d-none');
        alertBox.classList.remove('alert-success', 'alert-danger', 'animate__shakeX', 'animate__fadeIn');

        if (!form.checkValidity()) {
            e.stopPropagation();
            form.classList.add('was-validated');
            return;
        }

        fetch('login.php', {
            method: 'POST',
            body: new FormData(form)
        })
        .then(res => res.json())
        .then(data => {
            if(data.status === 'success') {
                alertBox.textContent = data.message;
                alertBox.className = "alert alert-success mb-3 py-2 text-center animate__animated animate__fadeIn";
                alertBox.classList.remove('d-none');
                
                setTimeout(() => {
                    window.location.href = data.redirect;
                }, 1200);
            } else {
                alertBox.textContent = data.message;
                alertBox.className = "alert alert-danger mb-3 py-2 text-center animate__animated animate__shakeX";
                alertBox.classList.remove('d-none');
            }
        })
        .catch(() => {
            alertBox.textContent = "Authentication engine pipeline error connection timeout.";
            alertBox.className = "alert alert-danger mb-3 py-2 text-center animate__animated animate__shakeX";
            alertBox.classList.remove('d-none');
        });
    });
    </script>
</body>
</html>
<?php 
mysqli_close($conn); 
?>