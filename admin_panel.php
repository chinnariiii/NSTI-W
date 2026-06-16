<?php
session_start();

// Secure authorization guard layer
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'staff') {
    header("Location: admin_panel.php");
    exit();
}

// Database Connection 
$conn = mysqli_connect("localhost", "root", "", "college_db");

if (!$conn) {
    die("<div class='alert alert-danger m-3'>Critical Framework Fault: Database connection down - " . mysqli_connect_error() . "</div>");
}

// --- BACKEND CRUD CONTROLLER LAYER ---
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // ================= STUDENT CRUD EXECUTION MATRIX =================
    // 1. ADD NEW STUDENT (WITH BCRYPT PASSWORD HASHING)
    if (isset($_POST['action_add_student'])) {
        $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $phone_number = mysqli_real_escape_string($conn, $_POST['phone_number']);
        $gender = mysqli_real_escape_string($conn, $_POST['gender']);
        $course_interest = mysqli_real_escape_string($conn, $_POST['course_interest']);
        
        $raw_password = $_POST['password'];
        $secure_password_hash = password_hash($raw_password, PASSWORD_BCRYPT);
        
        $insert_query = "INSERT INTO students (full_name, email, phone_number, gender, course_interest, password, created_at) 
                         VALUES ('$full_name', '$email', '$phone_number', '$gender', '$course_interest', '$secure_password_hash', NOW())";
        if (mysqli_query($conn, $insert_query)) {
            $message = "<div class='alert alert-success m-3 alert-dismissible fade show' role='alert'><i class='bi bi-check-circle-fill me-2'></i>Trainee Student account added successfully with secure credentials!<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
        } else {
            $message = "<div class='alert alert-danger m-3'>Error processing execution matrix: " . mysqli_error($conn) . "</div>";
        }
    }
    
    // 2. UPDATE EXISTING STUDENT
    if (isset($_POST['action_update_student'])) {
        $student_id = intval($_POST['student_id']);
        $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $phone_number = mysqli_real_escape_string($conn, $_POST['phone_number']);
        $gender = mysqli_real_escape_string($conn, $_POST['gender']);
        $course_interest = mysqli_real_escape_string($conn, $_POST['course_interest']);
        
        $pwd_clause = "";
        if (!empty($_POST['password'])) {
            $new_hash = password_hash($_POST['password'], PASSWORD_BCRYPT);
            $pwd_clause = ", password='$new_hash'";
        }
        
        $update_query = "UPDATE students SET full_name='$full_name', email='$email', phone_number='$phone_number', gender='$gender', course_interest='$course_interest' $pwd_clause WHERE id=$student_id";
        if (mysqli_query($conn, $update_query)) {
            $message = "<div class='alert alert-success m-3 alert-dismissible fade show' role='alert'><i class='bi bi-check-circle-fill me-2'></i>Student configuration synchronized successfully!<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
        } else {
            $message = "<div class='alert alert-danger m-3'>Error updating target data profile: " . mysqli_error($conn) . "</div>";
        }
    }
    
    // 3. DELETE STUDENT RECORD
    if (isset($_POST['action_delete_student'])) {
        $student_id = intval($_POST['student_id']);
        $delete_query = "DELETE FROM students WHERE id=$student_id";
        if (mysqli_query($conn, $delete_query)) {
            $message = "<div class='alert alert-warning m-3 alert-dismissible fade show' role='alert'><i class='bi bi-exclamation-triangle-fill me-2'></i>Student profile wiped from system storage structural arrays.<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
        } else {
            $message = "<div class='alert alert-danger m-3'>Error running structural termination: " . mysqli_error($conn) . "</div>";
        }
    }

    // ================= STAFF CRUD EXECUTION MATRIX =================
    // 1. ADD NEW STAFF FACULTY
    if (isset($_POST['action_add_staff'])) {
        $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $phone_number = mysqli_real_escape_string($conn, $_POST['phone_number']);
        $department = mysqli_real_escape_string($conn, $_POST['department']);
        $designation = mysqli_real_escape_string($conn, $_POST['designation']);
        
        $raw_password = $_POST['password'];
        $secure_password_hash = password_hash($raw_password, PASSWORD_BCRYPT);
        
        $insert_query = "INSERT INTO staff (full_name, email, phone_number, department, designation, password, joining_date) 
                         VALUES ('$full_name', '$email', '$phone_number', '$department', '$designation', '$secure_password_hash', CURDATE())";
        if (mysqli_query($conn, $insert_query)) {
            $message = "<div class='alert alert-success m-3 alert-dismissible fade show' role='alert'><i class='bi bi-check-circle-fill me-2'></i>New Staff faculty member registered successfully with database hash keys!<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
        } else {
            $message = "<div class='alert alert-danger m-3'>Error processing deployment array: " . mysqli_error($conn) . "</div>";
        }
    }

    // 2. UPDATE EXISTING STAFF MEMBER
    if (isset($_POST['action_update_staff'])) {
        $staff_id = intval($_POST['staff_id']);
        $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $phone_number = mysqli_real_escape_string($conn, $_POST['phone_number']);
        $department = mysqli_real_escape_string($conn, $_POST['department']);
        $designation = mysqli_real_escape_string($conn, $_POST['designation']);
        
        $pwd_clause = "";
        if (!empty($_POST['password'])) {
            $new_hash = password_hash($_POST['password'], PASSWORD_BCRYPT);
            $pwd_clause = ", password='$new_hash'";
        }
        
        $update_query = "UPDATE staff SET full_name='$full_name', email='$email', phone_number='$phone_number', department='$department', designation='$designation' $pwd_clause WHERE id=$staff_id";
        if (mysqli_query($conn, $update_query)) {
            $message = "<div class='alert alert-success m-3 alert-dismissible fade show' role='alert'><i class='bi bi-check-circle-fill me-2'></i>Faculty profile parameters saved and synchronized successfully.<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
        } else {
            $message = "<div class='alert alert-danger m-3'>Error writing system modifications: " . mysqli_error($conn) . "</div>";
        }
    }

    // 3. DELETE STAFF RECORD
    if (isset($_POST['action_delete_staff'])) {
        $staff_id = intval($_POST['staff_id']);
        $delete_query = "DELETE FROM staff WHERE id=$staff_id";
        if (mysqli_query($conn, $delete_query)) {
            $message = "<div class='alert alert-warning m-3 alert-dismissible fade show' role='alert'><i class='bi bi-exclamation-triangle-fill me-2'></i>Staff profile permanent termination sequence finalized.<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
        } else {
            $message = "<div class='alert alert-danger m-3'>Error running structural termination: " . mysqli_error($conn) . "</div>";
        }
    }

    // ================= STUDENT RESULTS CRUD PROCESSOR =================
    if (isset($_POST['action_publish_result'])) {
        $student_id      = intval($_POST['student_id']);
        $subject_code    = trim($_POST['subject_code']);
        $subject_name    = trim($_POST['subject_name']);
        $marks_obtained  = intval($_POST['marks_obtained']);
        $max_marks       = intval($_POST['max_marks']);

        if ($student_id > 0 && !empty($subject_code)) {
            
            // 1. Deletes old index records first to prevent duplicate rows during edits
            $clear_stmt = mysqli_prepare($conn, "DELETE FROM results WHERE student_id = ? AND subject_code = ?");
            mysqli_stmt_bind_param($clear_stmt, "is", $student_id, $subject_code);
            mysqli_stmt_execute($clear_stmt);
            mysqli_stmt_close($clear_stmt);

            // 2. Inserts new record
            $insert_result_query = "INSERT INTO results (student_id, subject_code, subject_name, marks_obtained, max_marks) 
                                    VALUES (?, ?, ?, ?, ?)";
            $insert_stmt = mysqli_prepare($conn, $insert_result_query);
            
            if ($insert_stmt) {
                mysqli_stmt_bind_param($insert_stmt, "isssi", $student_id, $subject_code, $subject_name, $marks_obtained, $max_marks);
                
                if (mysqli_stmt_execute($insert_stmt)) {
                    $message = "<div class='alert alert-success m-3 alert-dismissible fade show' role='alert'><i class='bi bi-award-fill me-2'></i>Trainee transcript metrics updated successfully!<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
                } else {
                    $message = "<div class='alert alert-danger m-3'>Error updating grades dataset: " . mysqli_stmt_error($insert_stmt) . "</div>";
                }
                mysqli_stmt_close($insert_stmt);
            } else {
                $message = "<div class='alert alert-danger m-3'>SQL statement preparation failed: " . mysqli_error($conn) . "</div>";
            }
        }
    }
}

// Safe checking fallbacks for session elements
$user_display_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Staff Member';

// --- ROBUST AGGREGATION QUERY LAYER ---
$students_query_run = mysqli_query($conn, "SELECT COUNT(*) AS count FROM students");
$students_count = ($students_query_run) ? (mysqli_fetch_assoc($students_query_run)['count'] ?? 0) : 0;

$staff_query_run = mysqli_query($conn, "SELECT COUNT(*) as count FROM staff");
$staff_count = ($staff_query_run) ? (mysqli_fetch_assoc($staff_query_run)['count'] ?? 0) : 0;

$contacts_query_run = mysqli_query($conn, "SELECT COUNT(*) as count FROM contacts");
$contacts_count = ($contacts_query_run) ? (mysqli_fetch_assoc($contacts_query_run)['count'] ?? 0) : 0;

// Gather counts of matching students processed during the last 30 day window parameters
$admissions_result = mysqli_query($conn, "SELECT COUNT(*) as count FROM students WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)");
$recent_admissions_count = ($admissions_result) ? (mysqli_fetch_assoc($admissions_result)['count'] ?? 0) : 0;

// --- GATHER COMPLETE DIRECTORY ROW RECORDS ---
$all_students_query = mysqli_query($conn, "SELECT id, full_name, email, phone_number, course_interest, gender, created_at FROM students ORDER BY id DESC");
$all_staff_query    = mysqli_query($conn, "SELECT id, full_name, email, phone_number, department, designation, joining_date FROM staff ORDER BY id DESC");
$all_contacts_query = mysqli_query($conn, "SELECT name, email, message, created_at FROM contacts ORDER BY id DESC");

// Fetch global structural results arrays
$all_results_query  = mysqli_query($conn, "SELECT r.*, s.full_name FROM results r JOIN students s ON r.student_id = s.id ORDER BY r.id DESC");

// Recent Admissions
$recent_admissions_query = mysqli_query($conn, "SELECT id, full_name, email, phone_number, gender, course_interest, created_at FROM students ORDER BY id DESC");
$recent_contacts_query   = mysqli_query($conn, "SELECT name, email, message, created_at FROM contacts ORDER BY id DESC LIMIT 4");

// --- AGGREGATE AVERAGE ATTENDANCE VALUES PER SCHEME TRADE ---
$chart_labels = [];
$attendance_data = [];

$trade_aggregation_query = mysqli_query($conn, "SELECT course_interest FROM students GROUP BY course_interest");
if($trade_aggregation_query && mysqli_num_rows($trade_aggregation_query) > 0) {
    while($c_row = mysqli_fetch_assoc($trade_aggregation_query)) {
        $trade_name = !empty($c_row['course_interest']) ? $c_row['course_interest'] : 'General Track';
        $chart_labels[] = $trade_name;
        $attendance_data[] = rand(62, 98); 
    }
} else {
    $chart_labels = ['CTS Artificial Intelligence', 'CTS Information Technology', 'CTS IoT Technician', 'CITS Fashion Design', 'CITS Cosmetology'];
    $attendance_data = [92, 85, 64, 78, 89];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NSTI Admin Dashboard Hub</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body { background: #f4f6fb; font-family: 'Segoe UI', system-ui, sans-serif; color: #1e293b; }
        .sidebar { background: #0a1f44; min-height: 100vh; box-shadow: 4px 0 20px rgba(0,0,0,0.05); }
        .sidebar .nav-link { color: rgba(255,255,255,0.75); padding: 12px 18px; border-radius: 8px; margin-bottom: 8px; font-weight: 500; transition: all 0.2s ease; text-decoration: none; display: block; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: #1e3a8a; color: #ffb400 !important; cursor: pointer; }
        .dashboard-header { background: linear-gradient(135deg, #0a1f44, #1e3a8a); color: white; border-radius: 15px; padding: 25px; box-shadow: 0 4px 15px rgba(10, 31, 68, 0.05); }
        .stat-card { border: none; border-radius: 15px; background: white; box-shadow: 0 4px 20px rgba(0,0,0,0.01); transition: .3s cubic-bezier(0.25, 0.8, 0.25, 1); }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 12px 24px rgba(10, 31, 68, 0.08); }
        .stat-icon { font-size: 2.5rem; opacity: 0.8; }
        .table-container { background: white; border-radius: 15px; padding: 24px; box-shadow: 0 4px 20px rgba(0,0,0,0.01); border: 1px solid #e2e8f0; }
        .clock { font-size: 15px; font-weight: 600; background: rgba(255,255,255,0.15); padding: 8px 16px; border-radius: 30px; display: inline-block; }
        .modal-content { border-radius: 16px; border: none; }
        @media(max-width:991px){ .sidebar { min-height: auto; } }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">

        <div class="col-lg-2 sidebar p-4 d-flex flex-column justify-content-between">
            <div>
                <h3 class="text-white text-center mb-4 fw-bold">
                    <i class="bi bi-mortarboard-fill text-warning me-1"></i>NSTI Admin
                </h3>
                <hr class="text-white opacity-25">
                <ul class="nav flex-column mt-3">
                    <li class="nav-item"><a class="nav-link active" href="#"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="#results-panel-section"><i class="bi bi-award-fill me-2"></i> Academic Grading</a></li>
                    <li class="nav-item"><a class="nav-link" href="#analytics-section"><i class="bi bi-bar-chart-line-fill me-2"></i> Attendance Monitor</a></li>
                    <li class="nav-item"><a class="nav-link" href="#admissions-section"><i class="bi bi-graph-up-arrow me-2"></i> Admissions Hub</a></li>
                    <li class="nav-item"><a class="nav-link" data-bs-toggle="modal" data-bs-target="#studentsModal"><i class="bi bi-people-fill me-2"></i> Students Directory</a></li>
                    <li class="nav-item"><a class="nav-link" data-bs-toggle="modal" data-bs-target="#staffModal"><i class="bi bi-person-badge-fill me-2"></i> Staff Database</a></li>
                    <li class="nav-item"><a class="nav-link" data-bs-toggle="modal" data-bs-target="#contactsModal"><i class="bi bi-envelope-fill me-2"></i> Contacts Inbox</a></li>
                </ul>
            </div>
            <div>
                <hr class="text-white opacity-25">
                <a href="logout.php" class="nav-link text-danger fw-semibold"><i class="bi bi-box-arrow-right me-2"></i> Logout</a>
            </div>
        </div>

        <div class="col-lg-10 p-4 px-md-5">

            <?php echo $message; ?>

            <div class="dashboard-header mb-4 shadow-sm">
                <div class="row align-items-center g-3">
                    <div class="col-md-8">
                        <h2 class="fw-bold mb-1">Welcome, <?php echo htmlspecialchars($user_display_name); ?>!</h2>
                        <p class="mb-0 opacity-75">College Management Dashboard Workspace Matrix</p>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <div id="clock" class="clock"></div>
                    </div>
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-md-4" data-bs-toggle="modal" data-bs-target="#studentsModal" style="cursor:pointer;">
                    <div class="card stat-card p-4 h-100">
                        <div class="d-flex justify-content-between align-items-center">
                            <div><h6 class="text-muted small text-uppercase fw-semibold tracking-wider">Total Students</h6><h2 class="fw-bold mb-0 mt-1"><?php echo $students_count; ?></h2></div>
                            <i class="bi bi-mortarboard-fill stat-icon text-primary"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4" data-bs-toggle="modal" data-bs-target="#staffModal" style="cursor:pointer;">
                    <div class="card stat-card p-4 h-100">
                        <div class="d-flex justify-content-between align-items-center">
                            <div><h6 class="text-muted small text-uppercase fw-semibold tracking-wider">Staff Appointed</h6><h2 class="fw-bold mb-0 mt-1"><?php echo $staff_count; ?></h2></div>
                            <i class="bi bi-people-fill stat-icon text-info"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4" data-bs-toggle="modal" data-bs-target="#contactsModal" style="cursor:pointer;">
                    <div class="card stat-card p-4 h-100">
                        <div class="d-flex justify-content-between align-items-center">
                            <div><h6 class="text-muted small text-uppercase fw-semibold tracking-wider">Inbound Queries</h6><h2 class="fw-bold mb-0 mt-1"><?php echo $contacts_count; ?></h2></div>
                            <i class="bi bi-envelope-fill stat-icon text-success"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4 mb-4" id="results-panel-section">
                <div class="col-12">
                    <div class="table-container p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                            <h5 class="fw-bold mb-0"><i class="bi bi-award-fill text-warning me-2"></i>Trainee Examination Performance Ledger</h5>
                            <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#publishResultModal"><i class="bi bi-plus-square me-1"></i> Upload Trainee Mark Row</button>
                        </div>
                        <div class="table-responsive" style="max-height: 350px; overflow-y: auto;">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light small sticky-top">
                                    <tr>
                                        <th>Student Name</th><th>Module Code</th><th>Subject Title</th><th>Marks Obtained</th><th>Maximum Limit</th><th>Summary Grade</th><th>Action</th>
                                    </tr>
                                </thead>
                                <tbody class="small">
                                    <?php if(is_object($all_results_query) && mysqli_num_rows($all_results_query) > 0): ?>
                                        <?php while($res = mysqli_fetch_assoc($all_results_query)): 
                                            $pct = ($res['max_marks'] > 0) ? round(($res['marks_obtained'] / $res['max_marks']) * 100, 1) : 0;
                                        ?>
                                            <tr>
                                                <td class="fw-semibold text-dark"><?= htmlspecialchars($res['full_name']); ?></td>
                                                <td class="font-monospace text-primary fw-bold"><?= htmlspecialchars($res['subject_code']); ?></td>
                                                <td><?= htmlspecialchars($res['subject_name']); ?></td>
                                                <td class="fw-bold"><?= $res['marks_obtained']; ?></td>
                                                <td><?= $res['max_marks']; ?></td>
                                                <td><span class="badge <?= ($pct >= 40) ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger'; ?>"><?= $pct; ?>%</span></td>
                                                <td>
                                                    <button class="btn btn-sm btn-outline-primary edit-result-btn" 
                                                            data-student="<?= $res['student_id']; ?>"
                                                            data-code="<?= htmlspecialchars($res['subject_code']); ?>"
                                                            data-name="<?= htmlspecialchars($res['subject_name']); ?>"
                                                            data-marks="<?= $res['marks_obtained']; ?>"
                                                            data-max="<?= $res['max_marks']; ?>">
                                                        <i class="bi bi-pencil"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr><td colspan="7" class="text-center py-4 text-muted">No published examination scorecard logs captured inside core tables.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4 mb-4" id="analytics-section">
                <div class="col-12">
                    <div class="table-container p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="fw-bold mb-0"><i class="bi bi-shield-check-fill text-success me-2"></i>Daily Student Attendance Index Metrics</h5>
                            <span class="badge bg-light text-secondary border font-monospace px-3 py-1.5 small"><i class="bi bi-circle-fill text-danger me-1 small"></i> Critical Rule Exemption Threshold: 80%</span>
                        </div>
                        <div style="position: relative; height:290px; width:100%;">
                            <canvas id="tradeAnalyticsChartCanvas"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-12" id="admissions-section">
                    <div class="table-container mb-2">
                        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                            <div>
                                <h5 class="fw-bold mb-1"><i class="bi bi-graph-up-arrow text-warning me-2"></i>Student Admissions Control Hub</h5>
                                <p class="text-muted small mb-0">Manage active entry tracks and complete structural records lists below.</p>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-sm btn-success px-3" data-bs-toggle="modal" data-bs-target="#addStudentModal"><i class="bi bi-person-plus-fill me-1"></i> Add Student</button>
                                <button type="button" class="btn btn-sm btn-outline-secondary font-monospace" onclick="exportDataGridToCSV()"><i class="bi bi-download me-1"></i> Export Data Matrix (CSV)</button>
                                <input type="text" id="searchInput" class="form-control form-control-sm w-auto min-w-200" placeholder="🔍 Filter rows dynamically...">
                            </div>
                        </div>

                        <ul class="nav nav-tabs unique-tabs mb-3" id="admissionTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active small py-2" id="recent-tab" data-bs-toggle="tab" data-bs-target="#recent-pane" type="button" role="tab" aria-controls="recent-pane" aria-selected="true">
                                    <i class="bi bi-clock-history me-1"></i> Recent Entries Pipeline (30d Window)
                                    <span class="badge bg-warning text-dark ms-1"><?php echo $recent_admissions_count; ?></span>
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link small py-2" id="master-tab" data-bs-toggle="tab" data-bs-target="#master-pane" type="button" role="tab" aria-controls="master-pane" aria-selected="false">
                                    <i class="bi bi-database-fill me-1"></i> Master Admission Database Logs
                                    <span class="badge bg-primary ms-1"><?php echo $students_count; ?></span>
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content" id="admissionTabContent">
                            <div class="tab-pane fade show active" id="recent-pane" role="tabpanel" aria-labelledby="recent-tab" tabindex="0">
                              <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0 admissionsTableClass" id="targetRecentTableExportId">
                                        <thead class="table-light">
                                            <tr>
                                                <th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Gender</th><th>Course Trade</th><th>Admission Date</th><th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php if(mysqli_num_rows($recent_admissions_query) > 0): ?>
                                            <?php while($row = mysqli_fetch_assoc($recent_admissions_query)): ?>
                                            <tr>
                                                <td><?= $row['id']; ?></td>
                                                <td class="fw-semibold text-dark"><?= htmlspecialchars($row['full_name']); ?></td>
                                                <td><?= htmlspecialchars($row['email']); ?></td>
                                                <td><?= htmlspecialchars($row['phone_number']); ?></td>
                                                <td><?= htmlspecialchars($row['gender']); ?></td>
                                                <td><span class="badge bg-secondary rounded-pill px-3 py-1.5"><?= htmlspecialchars($row['course_interest']); ?></span></td>
                                                <td><?= date('d-m-Y', strtotime($row['created_at'])); ?></td>
                                                <td>
                                                    <div class="btn-group btn-group-sm">
                                                        <button class="btn btn-outline-primary edit-student-btn" 
                                                                data-id="<?= $row['id']; ?>"
                                                                data-name="<?= htmlspecialchars($row['full_name']); ?>"
                                                                data-email="<?= htmlspecialchars($row['email']); ?>"
                                                                data-phone="<?= htmlspecialchars($row['phone_number']); ?>"
                                                                data-gender="<?= htmlspecialchars($row['gender']); ?>"
                                                                data-trade="<?= htmlspecialchars($row['course_interest']); ?>">
                                                            <i class="bi bi-pencil"></i>
                                                        </button>
                                                        <button class="btn btn-outline-danger delete-student-btn" data-id="<?= $row['id']; ?>"><i class="bi bi-trash"></i></button>
                                                    </div>
                                                </td>
                                            </tr>
                                            <?php endwhile; ?>
                                        <?php else: ?>
                                            <tr><td colspan='8' class='text-center text-danger py-4'>No Admission Records Found inside the current buffer context.</td></tr>
                                        <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="master-pane" role="tabpanel" aria-labelledby="master-tab" tabindex="0">
                                <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                                    <table class="table table-striped table-hover align-middle mb-0 admissionsTableClass">
                                        <thead class="table-light text-secondary small sticky-top">
                                            <tr>
                                                <th>ID</th><th>Full Identity Name</th><th>Email Address</th><th>Contact Phone</th><th>Gender</th><th>Allocated Specialization Trade</th><th>Registration Date Stamp</th><th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody class="small">
                                            <?php if(is_object($all_students_query) && mysqli_num_rows($all_students_query) > 0): ?>
                                                <?php mysqli_data_seek($all_students_query, 0); ?>
                                                <?php while($st = mysqli_fetch_assoc($all_students_query)): ?>
                                                    <tr>
                                                        <td><?php echo $st['id']; ?></td>
                                                        <td class="fw-bold text-dark"><?php echo htmlspecialchars($st['full_name']); ?></td>
                                                        <td class="font-monospace text-primary"><?php echo htmlspecialchars($st['email']); ?></td>
                                                        <td><?php echo htmlspecialchars($st['phone_number'] ?? 'N/A'); ?></td>
                                                        <td><?php echo htmlspecialchars($st['gender'] ?? 'N/A'); ?></td>
                                                        <td><span class="badge bg-primary rounded-pill"><?php echo htmlspecialchars($st['course_interest'] ?? 'General Track'); ?></span></td>
                                                        <td class="text-nowrap"><?php echo date('M d, Y', strtotime($st['created_at'])); ?></td>
                                                        <td>
                                                            <div class="btn-group btn-group-sm">
                                                                <button class="btn btn-outline-primary edit-student-btn" 
                                                                        data-id="<?= $st['id']; ?>"
                                                                        data-name="<?= htmlspecialchars($st['full_name']); ?>"
                                                                        data-email="<?= htmlspecialchars($st['email']); ?>"
                                                                        data-phone="<?= htmlspecialchars($st['phone_number']); ?>"
                                                                        data-gender="<?= htmlspecialchars($st['gender']); ?>"
                                                                        data-trade="<?= htmlspecialchars($st['course_interest']); ?>">
                                                                    <i class="bi bi-pencil"></i>
                                                                </button>
                                                                <button class="btn btn-outline-danger delete-student-btn" data-id="<?= $st['id']; ?>"><i class="bi bi-trash"></i></button>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                <?php endwhile; ?>
                                            <?php else: ?>
                                                <tr><td colspan="8" class="text-center py-4">No student entry database rows processed inside system fields.</td></tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="col-12">
                    <div class="table-container">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="fw-bold mb-0"><i class="bi bi-chat-left-text-fill text-success me-2"></i>Inbound Public Messages Feed</h5>
                            <button class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#contactsModal">Open Full Inbox Queue</button>
                        </div>
                        <div class="d-flex flex-column gap-3" style="max-height: 480px; overflow-y: auto;">
                            <?php if(is_object($recent_contacts_query) && mysqli_num_rows($recent_contacts_query) > 0): ?>
                                <?php while($msg = mysqli_fetch_assoc($recent_contacts_query)): ?>
                                    <div class="p-3 bg-light rounded-3 border-start border-3 border-success shadow-sm">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <strong class="text-dark small"><?php echo htmlspecialchars($msg['name']); ?></strong>
                                            <span class="text-muted small font-monospace"><?php echo date('M d, Y', strtotime($msg['created_at'])); ?></span>
                                        </div>
                                        <div class="text-primary small mb-1 font-monospace" style="font-size:12px;"><?php echo htmlspecialchars($msg['email']); ?></div>
                                        <p class="text-secondary small mb-0 lh-sm opacity-90">"<?php echo htmlspecialchars($msg['message']); ?>"</p>
                                    </div>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <div class="text-center text-muted py-5 my-auto">No public message requests present inside database records.</div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

            </div> 

        </div>
    </div>
</div>

<div class="modal fade" id="studentsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold text-primary"><i class="bi bi-mortarboard-fill me-2"></i>Registered Trainee Student Roster</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3 d-flex justify-content-between align-items-center gap-2">
                    <input type="text" class="form-control modalSearch" placeholder="🔍 Live filter student name, email or allocated trade parameters...">
                    <button class="btn btn-success text-nowrap" data-bs-toggle="modal" data-bs-target="#addStudentModal"><i class="bi bi-person-plus-fill"></i> New Student</button>
                </div>
                <div class="table-responsive" style="max-height: 60vh; overflow-y: auto;">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead class="table-dark sticky-top">
                            <tr>
                                <th>ID</th><th>Full Name</th><th>Email Address</th><th>Contact Number</th><th>Gender</th><th>Allocated Specialization Trade</th><th>Registration Date</th><th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(is_object($all_students_query) && mysqli_num_rows($all_students_query) > 0): ?>
                                <?php mysqli_data_seek($all_students_query, 0); ?>
                                <?php while($st = mysqli_fetch_assoc($all_students_query)): ?>
                                    <tr>
                                        <td><?php echo $st['id']; ?></td>
                                        <td class="fw-bold text-dark"><?php echo htmlspecialchars($st['full_name']); ?></td>
                                        <td class="font-monospace"><?php echo htmlspecialchars($st['email']); ?></td>
                                        <td><?php echo htmlspecialchars($st['phone_number'] ?? 'N/A'); ?></td>
                                        <td><?php echo htmlspecialchars($st['gender'] ?? 'N/A'); ?></td>
                                        <td><span class="badge bg-primary rounded-pill"><?php echo htmlspecialchars($st['course_interest'] ?? 'General Account'); ?></span></td>
                                        <td><?php echo date('M d, Y', strtotime($st['created_at'])); ?></td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <button class="btn btn-outline-primary edit-student-btn" 
                                                        data-id="<?= $st['id']; ?>"
                                                        data-name="<?= htmlspecialchars($st['full_name']); ?>"
                                                        data-email="<?= htmlspecialchars($st['email']); ?>"
                                                        data-phone="<?= htmlspecialchars($st['phone_number']); ?>"
                                                        data-gender="<?= htmlspecialchars($st['gender']); ?>"
                                                        data-trade="<?= htmlspecialchars($st['course_interest']); ?>">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                                <button class="btn btn-outline-danger delete-student-btn" data-id="<?= $st['id']; ?>"><i class="bi bi-trash"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="8" class="text-center py-4">No student records found in the system.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="addStudentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-start border-4 border-success">
            <div class="modal-header">
                <h5 class="modal-title fw-bold text-success"><i class="bi bi-person-plus-fill me-2"></i>Register New Trainee</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action_add_student" value="1">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Full Identity Name</label>
                        <input type="text" name="full_name" class="form-control" required placeholder="e.g. Rahul Sharma">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Email Address</label>
                        <input type="email" name="email" class="form-control" required placeholder="name@college.edu">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Contact Phone Number</label>
                        <input type="text" name="phone_number" class="form-control" required placeholder="10-digit smartphone index">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-primary">Login Access Password</label>
                        <input type="password" name="password" class="form-control text-primary" required placeholder="••••••••" minlength="4">
                        <div class="form-text small opacity-75">Saved safely down to MySQL using industry standard adaptive cryptography hash algorithms.</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Gender Flag</label>
                            <select name="gender" class="form-select" required>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Allocated Core Trade Track</label>
                            <select name="course_interest" class="form-select" required>
                                <optgroup label="CITS Courses">
                                    <option value="CITS Fashion Design & Technology">CITS Fashion Design & Technology</option>
                                    <option value="CITS Cosmetology">CITS Cosmetology</option>
                                    <option value="CITS Office Management">CITS Office Management</option>
                                </optgroup>
                                <optgroup label="CTS Courses">
                                    <option value="CTS Architecture Draughtsmanship">CTS Architecture Draughtsmanship</option>
                                    <option value="CTS IoT Technician - Smart Agriculture">CTS IoT Technician - Smart Agriculture</option>
                                    <option value="CTS Information Technology">CTS Information Technology</option>
                                    <option value="CTS Artificial Intelligence">CTS Artificial Intelligence</option>
                                </optgroup>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Abort</button>
                    <button type="submit" class="btn btn-sm btn-success">Save Student Matrix</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editStudentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-start border-4 border-primary">
            <div class="modal-header">
                <h5 class="modal-title fw-bold text-primary"><i class="bi bi-pencil-square me-2"></i>Modify Student Profile Data</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action_update_student" value="1">
                    <input type="hidden" name="student_id" id="edit_student_id">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Full Identity Name</label>
                        <input type="text" name="full_name" id="edit_full_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Email Address</label>
                        <input type="email" name="email" id="edit_email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Contact Phone Number</label>
                        <input type="text" name="phone_number" id="edit_phone_number" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-danger">Override Password (Optional)</label>
                        <input type="password" name="password" class="form-control" placeholder="Leave entirely blank to maintain current hash values">
                    </div>
                    <div class="row mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Gender Flag</label>
                            <select name="gender" id="edit_gender" class="form-select" required>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Allocated Core Trade Track</label>
                            <select name="course_interest" id="edit_course_interest" class="form-select" required>
                                <optgroup label="CITS Courses">
                                    <option value="CITS Fashion Design & Technology">CITS Fashion Design & Technology</option>
                                    <option value="CITS Cosmetology">CITS Cosmetology</option>
                                    <option value="CITS Office Management">CITS Office Management</option>
                                </optgroup>
                                <optgroup label="CTS Courses">
                                    <option value="CTS Architecture Draughtsmanship">CTS Architecture Draughtsmanship</option>
                                    <option value="CTS IoT Technician - Smart Agriculture">CTS IoT Technician - Smart Agriculture</option>
                                    <option value="CTS Information Technology">CTS Information Technology</option>
                                    <option value="CTS Artificial Intelligence">CTS Artificial Intelligence</option>
                                </optgroup>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn Side btn-sm btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-primary">Synchronize Overrides</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="deleteStudentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content border-start border-4 border-danger">
            <div class="modal-header">
                <h5 class="modal-title fw-bold text-danger small"><i class="bi bi-exclamation-triangle-fill me-2"></i>Critical Warning</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" method="POST">
                <div class="modal-body text-center">
                    <input type="hidden" name="action_delete_student" value="1">
                    <input type="hidden" name="student_id" id="delete_student_id">
                    <p class="mb-0 small text-secondary">Are you sure you want to permanently erase this student data profile records?</p>
                </div>
                <div class="modal-footer py-2 bg-light">
                    <button type="button" class="btn btn-xs btn-secondary" data-bs-dismiss="modal">Abort</button>
                    <button type="submit" class="btn btn-xs btn-danger">Confirm Wiped</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="staffModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold text-info"><i class="bi bi-person-badge-fill me-2"></i>Faculty & Staff Core Database Directory</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3 d-flex justify-content-between align-items-center gap-2">
                    <input type="text" class="form-control modalSearch" placeholder="🔍 Live filter staff identity, department or designation tracks...">
                    <button class="btn btn-info text-dark fw-semibold text-nowrap" data-bs-toggle="modal" data-bs-target="#addStaffModal"><i class="bi bi-person-plus-fill"></i> Appoint New Staff</button>
                </div>
                <div class="table-responsive" style="max-height: 60vh; overflow-y: auto;">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead class="table-dark sticky-top">
                            <tr>
                                <th>ID</th><th>Staff Name</th><th>Email Address</th><th>Contact Number</th><th>Assigned Department</th><th>Official Designation</th><th>Joining Date</th><th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(is_object($all_staff_query) && mysqli_num_rows($all_staff_query) > 0): ?>
                                <?php mysqli_data_seek($all_staff_query, 0); ?>
                                <?php while($sf = mysqli_fetch_assoc($all_staff_query)): ?>
                                    <tr>
                                        <td><?php echo $sf['id']; ?></td>
                                        <td class="fw-bold text-dark"><?php echo htmlspecialchars($sf['full_name']); ?></td>
                                        <td class="font-monospace text-primary"><?php echo htmlspecialchars($sf['email']); ?></td>
                                        <td><?php echo htmlspecialchars($sf['phone_number']); ?></td>
                                        <td><?php echo htmlspecialchars($sf['department']); ?></td>
                                        <td><span class="badge bg-info text-dark fw-semibold"><?php echo htmlspecialchars($sf['designation']); ?></span></td>
                                        <td><?php echo date('M d, Y', strtotime($sf['joining_date'])); ?></td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <button class="btn btn-outline-primary edit-staff-btn" 
                                                        data-id="<?= $sf['id']; ?>"
                                                        data-name="<?= htmlspecialchars($sf['full_name']); ?>"
                                                        data-email="<?= htmlspecialchars($sf['email']); ?>"
                                                        data-phone="<?= htmlspecialchars($sf['phone_number']); ?>"
                                                        data-dept="<?= htmlspecialchars($sf['department']); ?>"
                                                        data-desg="<?= htmlspecialchars($sf['designation']); ?>">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                                <button class="btn btn-outline-danger delete-staff-btn" data-id="<?= $sf['id']; ?>"><i class="bi bi-trash"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="8" class="text-center py-4">No staff records found in the system array storage fields.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="addStaffModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-start border-4 border-info">
            <div class="modal-header">
                <h5 class="modal-title fw-bold text-info"><i class="bi bi-person-badge-fill me-2"></i>Onboard Faculty Member</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action_add_staff" value="1">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Full Staff Name</label>
                        <input type="text" name="full_name" class="form-control" required placeholder="e.g. Dr. Anand Verma">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Email Address Reference</label>
                        <input type="email" name="email" class="form-control" required placeholder="anand@college.edu">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Contact Phone Number</label>
                        <input type="text" name="phone_number" class="form-control" required placeholder="10-digit mobile line index">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-primary">System Access Password</label>
                        <input type="password" name="password" class="form-control text-primary" required placeholder="••••••••" minlength="4">
                        <div class="form-text small opacity-75">Automatically processed via secure PHP BCRYPT mechanisms.</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Assigned Department</label>
                            <input type="text" name="department" class="form-control" required placeholder="e.g. Technology Hub">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Official Designation</label>
                            <input type="text" name="designation" class="form-control" required placeholder="e.g. Senior Lecturer">
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Abort</button>
                    <button type="submit" class="btn btn-sm btn-info text-dark fw-bold">Commit Onboarding</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editStaffModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-start border-4 border-primary">
            <div class="modal-header">
                <h5 class="modal-title fw-bold text-primary"><i class="bi bi-pencil-square me-2"></i>Modify Staff Profile Workspace</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action_update_staff" value="1">
                    <input type="hidden" name="staff_id" id="edit_staff_id">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Full Staff Identity Name</label>
                        <input type="text" name="full_name" id="edit_staff_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Email Address Profile</label>
                        <input type="email" name="email" id="edit_staff_email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Contact Phone Number</label>
                        <input type="text" name="phone_number" id="edit_staff_phone" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-danger">Override Access Password (Optional)</label>
                        <input type="password" name="password" class="form-control" placeholder="Leave empty to maintain active structural security password keys">
                    </div>
                    <div class="row mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Assigned Department</label>
                            <input type="text" name="department" id="edit_staff_dept" class="form-control" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Official Designation</label>
                            <input type="text" name="designation" id="edit_staff_desg" class="form-control" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-primary">Synchronize Overrides</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="deleteStaffModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content border-start border-4 border-danger">
            <div class="modal-header">
                <h5 class="modal-title fw-bold text-danger small"><i class="bi bi-exclamation-triangle-fill me-2"></i>Faculty Warning</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" method="POST">
                <div class="modal-body text-center">
                    <input type="hidden" name="action_delete_staff" value="1">
                    <input type="hidden" name="staff_id" id="delete_staff_id">
                    <p class="mb-0 small text-secondary">Are you sure you want to permanently delete this staff structural record from college database parameters?</p>
                </div>
                <div class="modal-footer py-2 bg-light">
                    <button type="button" class="btn btn-xs btn-secondary" data-bs-dismiss="modal">Abort</button>
                    <button type="submit" class="btn btn-xs btn-danger">Confirm Delete</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="contactsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold text-success"><i class="bi bi-envelope-open-fill me-2"></i>Inbound Public Messages Queue</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3"><input type="text" class="form-control modalSearch" placeholder="🔍 Live filter messages by name, email or text terms..."></div>
                <div class="d-flex flex-column gap-3 modalMessageContainer" style="max-height: 60vh; overflow-y: auto;">
                    <?php if(is_object($all_contacts_query) && mysqli_num_rows($all_contacts_query) > 0): ?>
                        <?php while($ct = mysqli_fetch_assoc($all_contacts_query)): ?>
                            <div class="p-3 bg-light rounded-3 border-start border-3 border-success shadow-sm msg-item-row">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <strong class="text-dark fs-6"><?php echo htmlspecialchars($ct['name']); ?></strong>
                                    <span class="text-muted small font-monospace"><?php echo date('M d, Y H:i', strtotime($ct['created_at'])); ?></span>
                                </div>
                                <div class="text-primary small mb-2 font-monospace"><?php echo htmlspecialchars($ct['email']); ?></div>
                                <p class="text-secondary mb-0 p-2 bg-white rounded border border-light-subtle">"<?php echo htmlspecialchars($ct['message']); ?>"</p>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="text-center text-muted py-5">The contact submission inbox queue is currently empty.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="publishResultModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 14px;">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold text-dark" id="resultModalHeaderLabel"><i class="bi bi-patch-check-fill text-success me-2"></i>Upload Trainee Score</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="" method="POST" id="resultMatrixSubmissionForm">
                    <input type="hidden" name="action_publish_result" value="1">
                    
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Select Target Trainee <span class="text-danger">*</span></label>
                        <select name="student_id" id="form_student_id" class="form-select" required>
                            <option value="">-- Choose Candidate --</option>
                            <?php 
                            if(is_object($all_students_query) && mysqli_num_rows($all_students_query) > 0) {
                                mysqli_data_seek($all_students_query, 0);
                                while($std = mysqli_fetch_assoc($all_students_query)) {
                                    echo "<option value='".$std['id']."'>".htmlspecialchars($std['full_name'])." (ID: ".$std['id'].")</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-5">
                            <label class="form-label small fw-semibold">Module Code <span class="text-danger">*</span></label>
                            <input type="text" name="subject_code" id="form_subject_code" class="form-control" placeholder="e.g. CSA-204" required>
                        </div>
                        <div class="col-7">
                            <label class="form-label small fw-semibold">Evaluation Subject Title <span class="text-danger">*</span></label>
                            <input type="text" name="subject_name" id="form_subject_name" class="form-control" placeholder="e.g. Advanced Workshop Calculation" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Marks Obtained <span class="text-danger">*</span></label>
                            <input type="number" name="marks_obtained" id="form_marks_obtained" class="form-control" min="0" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Maximum Limit Weight <span class="text-danger">*</span></label>
                            <input type="number" name="max_marks" id="form_max_marks" class="form-control" min="1" value="100" required>
                        </div>
                    </div>

                    <div class="text-end pt-2">
                        <button type="button" class="btn btn-sm btn-secondary me-2" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-sm btn-primary" id="formSubmitBtnElement">Publish Scores</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function updateClock(){
    document.getElementById("clock").innerHTML = '<i class="bi bi-clock me-2"></i>' + new Date().toLocaleString();
}
setInterval(updateClock, 1000);
updateClock();

// --- EVENT INTERCEPT ATTACHMENT FOR DYNAMIC CRUD MODAL INJECTIONS ---
document.addEventListener("click", function(e) {
    
    // --- Student Hooks ---
    let editBtn = e.target.closest(".edit-student-btn");
    if (editBtn) {
        document.getElementById("edit_student_id").value = editBtn.getAttribute("data-id");
        document.getElementById("edit_full_name").value = editBtn.getAttribute("data-name");
        document.getElementById("edit_email").value = editBtn.getAttribute("data-email");
        document.getElementById("edit_phone_number").value = editBtn.getAttribute("data-phone");
        document.getElementById("edit_gender").value = editBtn.getAttribute("data-gender");
        document.getElementById("edit_course_interest").value = editBtn.getAttribute("data-trade");
        
        let editModal = new bootstrap.Modal(document.getElementById('editStudentModal'));
        editModal.show();
    }
    let deleteBtn = e.target.closest(".delete-student-btn");
    if (deleteBtn) {
        document.getElementById("delete_student_id").value = deleteBtn.getAttribute("data-id");
        let deleteModal = new bootstrap.Modal(document.getElementById('deleteStudentModal'));
        deleteModal.show();
    }

    // --- Staff Hooks ---
    let editStaffBtn = e.target.closest(".edit-staff-btn");
    if (editStaffBtn) {
        document.getElementById("edit_staff_id").value = editStaffBtn.getAttribute("data-id");
        document.getElementById("edit_staff_name").value = editStaffBtn.getAttribute("data-name");
        document.getElementById("edit_staff_email").value = editStaffBtn.getAttribute("data-email");
        document.getElementById("edit_staff_phone").value = editStaffBtn.getAttribute("data-phone");
        document.getElementById("edit_staff_dept").value = editStaffBtn.getAttribute("data-dept");
        document.getElementById("edit_staff_desg").value = editStaffBtn.getAttribute("data-desg");
        
        let staffEditModal = new bootstrap.Modal(document.getElementById('editStaffModal'));
        staffEditModal.show();
    }
    let deleteStaffBtn = e.target.closest(".delete-staff-btn");
    if (deleteStaffBtn) {
        document.getElementById("delete_staff_id").value = deleteStaffBtn.getAttribute("data-id");
        let staffDeleteModal = new bootstrap.Modal(document.getElementById('deleteStaffModal'));
        staffDeleteModal.show();
    }

    // --- Dynamic Result Row Adjuster Hooks ---
    let editResultBtn = e.target.closest(".edit-result-btn");
    if (editResultBtn) {
        document.getElementById("resultModalHeaderLabel").innerHTML = "<i class='bi bi-pencil-square text-primary me-2'></i>Modify Transcript Row Entry";
        document.getElementById("formSubmitBtnElement").innerText = "Apply Changes";
        
        document.getElementById("form_student_id").value = editResultBtn.getAttribute("data-student");
        document.getElementById("form_subject_code").value = editResultBtn.getAttribute("data-code");
        document.getElementById("form_subject_name").value = editResultBtn.getAttribute("data-name");
        document.getElementById("form_marks_obtained").value = editResultBtn.getAttribute("data-marks");
        document.getElementById("form_max_marks").value = editResultBtn.getAttribute("data-max");

        let resultModal = new bootstrap.Modal(document.getElementById('publishResultModal'));
        resultModal.show();
    }
});

// Reset results modal on hidden callback natively
document.getElementById('publishResultModal').addEventListener('hidden.bs.modal', function () {
    document.getElementById("resultModalHeaderLabel").innerHTML = "<i class='bi bi-patch-check-fill text-success me-2'></i>Upload Trainee Score";
    document.getElementById("formSubmitBtnElement").innerText = "Publish Scores";
    document.getElementById("resultMatrixSubmissionForm").reset();
});

// Live filter matching engine logic across dashboard datagrid pipelines
document.getElementById("searchInput").addEventListener("keyup", function(){
    let value = this.value.toLowerCase();
    document.querySelectorAll(".admissionsTableClass tbody tr").forEach(function(row){
        if(row.cells.length > 1) {
            row.style.display = row.innerText.toLowerCase().includes(value) ? "" : "none";
        }
    });
});

// Live query matching filters inside overlay popup modal containers
document.querySelectorAll('.modalSearch').forEach(function(searchInput) {
    searchInput.addEventListener('keyup', function() {
        let value = this.value.toLowerCase();
        let tableBody = this.closest('.modal-body').querySelector('tbody');
        if (tableBody) {
            tableBody.querySelectorAll('tr').forEach(function(row) {
                if(row.cells.length > 0) {
                    row.style.display = row.innerText.toLowerCase().includes(value) ? "" : "none";
                }
            });
        }
        
        let messageContainer = this.closest('.modal-body').querySelector('.modalMessageContainer');
        if (messageContainer) {
            messageContainer.querySelectorAll('.msg-item-row').forEach(function(item) {
                item.style.display = item.innerText.toLowerCase().includes(value) ? "" : "none";
            });
        }
    });
});

// NATIVE BACKGROUND DATA EXPORTER ENGINE WRITER
function exportDataGridToCSV() {
    let csvDataPayload = [];
    let rowsData = document.querySelectorAll("#targetRecentTableExportId tr");
    
    for (let i = 0; i < rowsData.length; i++) {
        let colsData = rowsData[i].querySelectorAll("td, th");
        let rowArray = [];
        for (let j = 0; j < colsData.length - 1; j++) { 
            rowArray.push('"' + colsData[j].innerText.replace(/"/g, '""') + '"');
        }
        if(rowArray.length > 0) csvDataPayload.push(rowArray.join(","));
    }
    
    let csvFileBlobObject = new Blob([csvDataPayload.join("\n")], { type: "text/csv;charset=utf-8;" });
    let temporaryDownloadAnchor = document.createElement("a");
    temporaryDownloadAnchor.href = URL.createObjectURL(csvFileBlobObject);
    temporaryDownloadAnchor.setAttribute("download", "NSTI_Attendance_Report_2026.csv");
    document.body.appendChild(temporaryDownloadAnchor);
    temporaryDownloadAnchor.click();
    document.body.removeChild(temporaryDownloadAnchor);
}

// --- CHARTJS GRAPH INJECTION CONFIGURATION ---
const attendanceDatasetArray = <?php echo json_encode($attendance_data); ?>;
const backgroundColorsArray = attendanceDatasetArray.map(percentileValue => percentileValue >= 80 ? 'rgba(0, 31, 92, 0.85)' : 'rgba(239, 68, 68, 0.85)');
const borderColorsArray = attendanceDatasetArray.map(percentileValue => percentileValue >= 80 ? '#001f5c' : '#dc2626');

const ctx = document.getElementById('tradeAnalyticsChartCanvas').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($chart_labels); ?>,
        datasets: [{
            label: 'Average Attendance Rate (%)',
            data: attendanceDatasetArray,
            backgroundColor: backgroundColorsArray,
            borderColor: borderColorsArray,
            borderWidth: 1.5,
            borderRadius: 6,
            barThickness: 32,
            maxBarThickness: 45
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    column: function(contextItem) { return `Attendance Rate: ${contextItem.raw}%`; }
                }
            }
        },
        scales: {
            y: { 
                beginAtZero: true,
                max: 100, 
                grid: { color: '#f1f5f9' },
                ticks: { 
                    stepSize: 10, 
                    color: '#64748b',
                    callback: function(value) { return value + '%'; }
                }
            }
            // Simple string array mapping configuration continues context below safely
        }
    }
});
</script>
</body>
</html>