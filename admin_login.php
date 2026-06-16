<?php
// 1. DATABASE CONNECTIVITY CONFIGURATION
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "college_db";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    header('Content-Type: application/json');
    die(json_encode(["status" => "error", "message" => "Database connection fault: " . mysqli_connect_error()]));
}

// 2. BACKEND AUTHENTICATION INTERCEPTOR
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    session_start();
    header('Content-Type: application/json');
    
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        echo json_encode(["status" => "error", "message" => "Please fill in all mandatory fields."]);
        exit;
    }

    // TARGETS THE FRESH EMAIL: admin@nstiw.com
    $admin_query = "SELECT id, full_name, password FROM admin_accounts WHERE email = ? AND email = 'admin@nstiw.com'";
    $stmt = mysqli_prepare($conn, $admin_query);
    
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($result)) {
            // DIRECT PLAIN TEXT VERIFICATION MATCHING FOR 'nstiadmin123'
            if ($password === $row['password']) {
                
                $_SESSION['user_id']   = $row['id'];
                $_SESSION['user_name'] = $row['full_name'];
                $_SESSION['user_role'] = 'staff'; 

                echo json_encode([
                    "status" => "success",
                    "message" => "Master Administration identity verified! Redirecting...",
                    "redirect" => "admin_panel.php"
                ]);
                mysqli_stmt_close($stmt);
                mysqli_close($conn);
                exit;
            }
        }
        mysqli_stmt_close($stmt);
    }

    echo json_encode(["status" => "error", "message" => "Access Denied: Unauthorized administration credentials mapping."]);
    mysqli_close($conn);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Administration Gateway | NSTI-Women</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        :root {
            --primary-blue: #001f5c;
            --accent-yellow: #ffb400;
            --transition-smooth: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        body { 
            font-family: 'Poppins', sans-serif; 
            background-color: #f4f6fb; 
            min-height: 100vh; 
            display: flex; 
            flex-direction: column;
        }

        /* TOP BAR STYLES */
        .top-bar {
            background-color: var(--primary-blue);
            color: #fff;
            font-size: 14px;
            padding: 12px 0;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            width: 100%;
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
            align-items: center;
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
            color: var(--accent-yellow);
        }

        /* MAIN CONTENT LAYOUT */
        .main-content {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 0;
            width: 100%;
        }
        .split-container { background: #ffffff; border-radius: 24px; overflow: hidden; box-shadow: 0 20px 50px rgba(10, 31, 68, 0.08); width: 100%; max-width: 900px; }
        .brand-side { background: linear-gradient(rgba(10, 31, 68, 0.9), rgba(30, 58, 138, 0.95)), url('colg.png') center/cover no-repeat; padding: 45px; color: #ffffff; }
        .form-side { padding: 45px; }
        .form-control { padding: 12px 16px; border-radius: 8px; background-color: #f8fafc; border: 1px solid #e2e8f0; font-size: 14px; }
        .form-control:focus { background-color: #fff; border-color: var(--accent-yellow); box-shadow: 0 0 0 3px rgba(255, 180, 0, 0.15); }
        .btn-submit { background-color: #1e3a8a; color: #ffffff; font-weight: 600; padding: 12px; border-radius: 10px; border: none; transition: 0.3s; }
        .btn-submit:hover { background-color: #0a1f44; color: #ffffff; }

        /* FOOTER */
        footer {
            background: #00153d;
            color: rgba(255, 255, 255, 0.6);
            padding: 24px 0;
            font-size: 14px;
            text-align: center;
            border-top: 1px solid rgba(255,255,255,0.05);
            width: 100%;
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
                <i class="fas fa-home text-warning"></i>
                <span>Return Home</span>
            </a>
        </div>
    </div>
</div>

<main class="main-content">
    <div class="container">
        <div class="split-container mx-auto">
            <div class="row g-0">
                <div class="col-md-5 brand-side d-flex flex-column justify-content-between">
                    <div class="fs-4 fw-bold text-white">NSTI-<span class="text-warning">Women</span></div>
                    <div>
                        <h3 class="fw-bold mb-3">System Control Terminal</h3>
                        <p class="small opacity-75 mb-0">Authorized administration access point. Log in here to review trainee files, adjust faculty records, and manage database tables.</p>
                    </div>
                    <div class="small opacity-50"><i class="bi bi-shield-fill-check text-warning me-1"></i>Secured Admin Shell</div>
                </div>
                <div class="col-md-7 form-side d-flex flex-column justify-content-center">
                    <div class="mb-4">
                        <h4 class="fw-bold mb-1">Admin Dashboard Login</h4>
                        <p class="text-muted small">Provide master control validation keys.</p>
                    </div>

                    <div id="loginAlert" class="alert d-none py-2 px-3 small text-center"></div>

                    <form id="adminLoginForm" class="needs-validation" novalidate>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-secondary">Admin Email Identity</label>
                            <input type="email" name="email" class="form-control" placeholder="admin@nstiw.com" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-semibold text-secondary">Secure Access Password</label>
                            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                        </div>
                        <button type="submit" class="btn btn-submit w-100 text-uppercase tracking-wide">Authenticate Admin Shell</button>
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
document.getElementById('adminLoginForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const form = this;
    const alertBox = document.getElementById('loginAlert');
    
    alertBox.classList.add('d-none');
    alertBox.classList.remove('alert-success', 'alert-danger', 'animate__shakeX', 'animate__fadeIn');

    if (!form.checkValidity()) {
        form.classList.add('was-validated');
        return;
    }

    fetch('admin_login.php', {
        method: 'POST',
        body: new FormData(form)
    })
    .then(res => res.json())
    .then(data => {
        if(data.status === 'success') {
            alertBox.textContent = data.message;
            alertBox.className = "alert alert-success mb-3 py-2 text-center animate__animated animate__fadeIn";
            alertBox.classList.remove('d-none');
            setTimeout(() => { window.location.href = data.redirect; }, 1000);
        } else {
            alertBox.textContent = data.message;
            alertBox.className = "alert alert-danger mb-3 py-2 text-center animate__animated animate__shakeX";
            alertBox.classList.remove('d-none');
        }
    })
    .catch(() => {
        alertBox.textContent = "Critical communication pipeline sync timeout error.";
        alertBox.className = "alert alert-danger mb-3 py-2 text-center alert-danger";
        alertBox.classList.remove('d-none');
    });
});
</script>
</body>
</html>
<?php mysqli_close($conn); ?>