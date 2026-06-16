<?php
// Database configuration
$host     = 'localhost';
$db_user  = 'root';       // Your MySQL username
$db_pass  = '';           // Your MySQL password
$db_name  = 'college_db';  // Ensure this database exists

$message = "";
$message_type = "";

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Connect to the database
    $conn = new mysqli($host, $db_user, $db_pass, $db_name);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Sanitize and collect input data
    $full_name       = trim($_POST['full_name']);
    $email           = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $contact_number  = trim($_POST['contact_number']);
    $trade           = trim($_POST['trade']); 
    $session         = trim($_POST['session']); 
    $dob             = trim($_POST['dob']);
    $password        = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validation
    if (empty($full_name) || empty($email) || empty($contact_number) || empty($trade) || empty($session) || empty($dob) || empty($password)) {
        $message = "All fields are required.";
        $message_type = "error";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format.";
        $message_type = "error";
    } elseif ($password !== $confirm_password) {
        $message = "Passwords do not match.";
        $message_type = "error";
    } else {
        // Check if email already exists
        $check_email = $conn->prepare("SELECT id FROM students WHERE email = ?");
        $check_email->bind_param("s", $email);
        $check_email->execute();
        $check_email->store_result();

        if ($check_email->num_rows > 0) {
            $message = "This email is already registered.";
            $message_type = "error";
            $check_email->close();
        } else {
            $check_email->close();

            // Hash the password for security
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);

            // Insert student record into database using prepared statements
            $stmt = $conn->prepare("INSERT INTO students (full_name, email, contact_number, trade, session, dob, password) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssssss", $full_name, $email, $contact_number, $trade, $session, $dob, $hashed_password);

            if ($stmt->execute()) {
                $message = "Trainee Registration successful!";
                $message_type = "success";
            } else {
                $message = "Registration failed: " . $conn->error;
                $message_type = "error";
            }
            $stmt->close();
        }
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NSTI Trainee Registration Portal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7fc;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        
        /* Top Dark Blue Utility Bar */
        .top-bar {
            background-color: #002357;
            color: #ffffff;
            padding: 12px 60px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13px;
        }
        .top-bar .contact-info {
            display: flex;
            gap: 25px;
        }
        .top-bar a { 
            color: #ffffff; 
            text-decoration: none; 
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .top-bar a:hover { text-decoration: underline; }
        
        /* White Branding Logo Bar */
        .header-logo-bar {
            background-color: #ffffff;
            padding: 20px 60px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            display: flex;
            align-items: center;
        }
        .logo-text { 
            font-size: 26px; 
            font-weight: 700; 
            color: #002357; 
            letter-spacing: -0.5px;
        }
        .logo-text span { color: #f35b25; }

        /* Main Viewport Workspace */
        .main-content {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 50px 20px;
        }
        .register-box {
            background-color: #ffffff;
            width: 100%;
            max-width: 750px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.06);
        }
        .portal-header {
            background-color: #002157;
            color: white;
            text-align: center;
            padding: 28px 20px;
        }
        .portal-header h2 { font-size: 24px; font-weight: 600; margin-bottom: 4px; }
        .portal-header h2 span { color: #f35b25; }
        .portal-header p { font-size: 13px; color: #cbd5e1; letter-spacing: 0.5px; }
        
        /* Form Layout Rules */
        .form-body { padding: 35px; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .full-width { grid-column: span 2; }
        .form-group { display: flex; flex-direction: column; }
        .form-group label {
            font-size: 13px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 8px;
        }
        .input-group { position: relative; display: flex; align-items: center; }
        .input-group i { position: absolute; left: 14px; color: #002157; font-size: 14px; }
        .input-group input, .input-group select {
            width: 100%;
            padding: 13px 14px 13px 42px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 14px;
            color: #334155;
            outline: none;
            background-color: #ffffff;
            transition: border-color 0.2s;
        }
        .input-group input:focus, .input-group select:focus {
            border-color: #002157;
        }
        .btn-submit {
            grid-column: span 2;
            background-color: #f35b25;
            color: white;
            border: none;
            padding: 15px;
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
            border-radius: 6px;
            cursor: pointer;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            margin-top: 10px;
            letter-spacing: 0.5px;
        }
        .btn-submit:hover { background-color: #e04f1e; }
        
        /* Message Banners */
        .alert { padding: 12px; border-radius: 6px; margin-bottom: 25px; text-align: center; font-size: 14px; }
        .success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        
        footer { background-color: #002157; color: #94a3b8; text-align: center; padding: 20px; font-size: 13px; }
        
        @media (max-width: 768px) { 
            .top-bar, .header-logo-bar { padding-left: 20px; padding-right: 20px; }
            .form-grid { grid-template-columns: 1fr; } 
            .full-width, .btn-submit { grid-column: span 1; } 
        }
    </style>
</head>
<body>

<div class="top-bar">
    <div class="contact-info">
        <span><i class="fa-solid fa-phone"></i> +91 9876543210</span>
        <span><i class="fa-solid fa-envelope"></i> info@nstiwomen.com</span>
    </div>
    <a href="index.html"><i class="fa-solid fa-house"></i> Return Home</a>
</div>

<div class="header-logo-bar">
    <div class="logo-text">NSTI-<span>Women</span></div>
</div>

<div class="main-content">
    <div class="register-box">
        <div class="portal-header">
            <h2><span>NSTI-Women</span> Trainee Portal</h2>
            <p>Fill out the official trainee registration details below</p>
        </div>

        <div class="form-body">
            <?php if (!empty($message)): ?>
                <div class="alert <?php echo $message_type; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="form-grid">
                    
                    <div class="form-group full-width">
                        <label>Full Name</label>
                        <div class="input-group">
                            <i class="fa-solid fa-user"></i>
                            <input type="text" name="full_name" placeholder="Enter Trainee Full Name" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Email Address</label>
                        <div class="input-group">
                            <i class="fa-solid fa-envelope"></i>
                            <input type="email" name="email" placeholder="name@nstiwomen.com" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Contact Number</label>
                        <div class="input-group">
                            <i class="fa-solid fa-phone"></i>
                            <input type="text" name="contact_number" placeholder="Mobile / Extension" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Trade</label>
                        <div class="input-group">
                            <i class="fa-solid fa-gears"></i>
                            <select name="trade" required>
                                <option value="">Select Trade</option>
                                <optgroup label="CITS Courses">
                                    <option value="Fashion Design & Technology">Fashion Design & Technology</option>
                                    <option value="Cosmetology">Cosmetology</option>
                                    <option value="Office Management">Office Management</option>
                                </optgroup>
                                <optgroup label="CTS Courses">
                                    <option value="Architecture Draughtsmanship">Architecture Draughtsmanship</option>
                                    <option value="IoT Technician - Smart Agriculture">IoT Technician - Smart Agriculture</option>
                                    <option value="Information Technology">Information Technology</option>
                                    <option value="Artificial Intelligence">Artificial Intelligence</option>
                                </optgroup>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Academic Session</label>
                        <div class="input-group">
                            <i class="fa-solid fa-calendar-days"></i>
                            <select name="session" required>
                                <option value="">Select Session</option>
                                <option value="2024-2025">2024-2025</option>
                                <option value="2025-2026">2025-2026</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group full-width">
                        <label>Date of Birth</label>
                        <div class="input-group">
                            <i class="fa-solid fa-calendar-day"></i>
                            <input type="date" name="dob" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <div class="input-group">
                            <i class="fa-solid fa-lock"></i>
                            <input type="password" name="password" placeholder="Create Password" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Confirm Password</label>
                        <div class="input-group">
                            <i class="fa-solid fa-key"></i>
                            <input type="password" name="confirm_password" placeholder="Retype Password" required>
                        </div>
                    </div>

                    <button type="submit" class="btn-submit">
                        SUBMIT TRAINEE REGISTRATION <i class="fa-solid fa-database"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<footer>
    &copy; 2026 National Skill Training Institute for Women. All Rights Reserved.
</footer>

</body>
</html>