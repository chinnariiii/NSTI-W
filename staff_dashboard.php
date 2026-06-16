<?php
session_start();

// Protection layer constraints verification loop for staff portal access
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'staff') {
    header("Location: staff_login.php");
    exit();
}

// 1. DATABASE CONFIGURATION USING PDO
$host     = 'localhost';
$db_name  = 'college_db'; 
$username = 'root';          
$password = 'root'; 

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $db_connected = true;
} catch (PDOException $e) {
    $db_connected = false;
    $connection_error = $e->getMessage();
}

// 2. ISOLATE ACTIVE STAFF CONTEXT FROM SESSION STORAGE
$session_auth_id   = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0;
$user_display_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Faculty Member';

// Default Fallback Variables
$totalTrades = 0;
$totalEvents = 0;
$totalStudents = 0;
$eventsList = [];
$tradesList = [];
$globalResultsList = []; 

// Institutional Context Monitoring Metrics (KPI Parameters)
$average_passing_pct = 78.4; 
$upcoming_board_meeting = "June 18, 2026";

// Static dataset array initialization for the dashboard analytics canvas container (Campus Performance Overview)
$monthly_performance_labels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'];
$monthly_performance_values = [72, 75, 79, 81, 84, (int)$average_passing_pct];

if ($db_connected) {
    try {
        // Fetch baseline management matrix statistics safely
        $totalTrades   = $pdo->query("SELECT COUNT(*) FROM trades")->fetchColumn() ?: 0;
        $totalEvents   = $pdo->query("SELECT COUNT(*) FROM events WHERE status = 'Published'")->fetchColumn() ?: 0;
        $totalStudents = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn() ?: 0;
        
        // Fetch dynamic operational lists
        $eventsList = $pdo->query("SELECT * FROM events ORDER BY event_date ASC LIMIT 5")->fetchAll();
        $tradesList = $pdo->query("SELECT * FROM trades ORDER BY name ASC")->fetchAll();

        // [STAFF OPERATIONAL DATA STREAM]: Pull administrative grade view data joined with context markers
        $globalResultsList = $pdo->query("SELECT r.*, s.name as student_name FROM results r LEFT JOIN students s ON r.student_id = s.id ORDER BY r.id DESC LIMIT 15")->fetchAll();
        
    } catch (PDOException $e) {
        // Structural table fallback gracefully captured handled internally
        error_log("Database Error: " . $e->getMessage());
    }
}

// --- DYNAMIC METRICS COMPILER FOR COUNTER OVERVIEW ---
$total_records_analyzed = count($globalResultsList);
$passed_records_count = 0;
if ($total_records_analyzed > 0) {
    foreach ($globalResultsList as $row) {
        $row_pct = ($row['max_marks'] > 0) ? ($row['marks_obtained'] / $row['max_marks']) * 100 : 0;
        if ($row_pct >= 40) {
            $passed_records_count++;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NSTI (W) Management Matrix | Faculty Portal Console</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            --nsti-royal: #0f172a;
            --nsti-magenta: #0284c7;
            --nsti-magenta-light: #f0f9ff;
            --bg-canvas: #f8fafc;
            --border-element: #e2e8f0;
            --transition-smooth: cubic-bezier(0.4, 0, 0.2, 1) 0.2s;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-canvas);
            color: #0f172a;
            overflow-x: hidden;
        }

        .sidebar {
            background-color: var(--nsti-royal);
            min-height: 100vh;
            color: #fff;
            position: sticky;
            top: 0;
            z-index: 100;
            border-right: 1px solid rgba(255,255,255,0.05);
        }
        
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.7) !important;
            font-weight: 500;
            font-size: 14px;
            padding: 12px 18px;
            border-radius: 10px;
            margin: 5px 0;
            transition: var(--transition-smooth);
        }
        
        .sidebar .nav-link:hover, 
        .sidebar .nav-link.active {
            background-color: rgba(255, 255, 255, 0.08);
            color: #ffffff !important;
            transform: translateX(3px);
        }

        .sidebar .nav-link.active {
            border-left: 4px solid var(--nsti-magenta);
            border-radius: 0 10px 10px 0;
            background: linear-gradient(90deg, rgba(2, 132, 199, 0.15), transparent);
            color: #ffffff !important;
        }
        
        .sidebar-brand {
            font-weight: 800;
            font-size: 20px;
            letter-spacing: -0.5px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }
        
        .sidebar-brand span { 
            color: var(--nsti-magenta); 
        }

        .dash-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.015);
            border: 1px solid var(--border-element);
            transition: var(--transition-smooth);
            height: 100%;
        }
        
        .dash-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.04);
        }
        
        .icon-shape {
            width: 52px;
            height: 52px;
            background-color: var(--nsti-magenta-light);
            color: var(--nsti-magenta);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            transition: var(--transition-smooth);
        }
        
        .table-container {
            background: white;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.015);
            border: 1px solid var(--border-element);
        }

        .timeline-wrapper {
            background: #fff;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.015);
            border: 1px solid var(--border-element);
        }
        
        .timeline-stream {
            border-left: 3px solid var(--nsti-magenta-light);
            position: relative;
            padding-left: 24px;
            margin-left: 8px;
        }
        
        .timeline-node {
            position: relative;
            margin-bottom: 24px;
        }
        
        .timeline-node::before {
            content: '';
            position: absolute;
            width: 14px;
            height: 14px;
            background: #fff;
            border: 3px solid var(--nsti-magenta);
            border-radius: 50%;
            left: -33px;
            top: 5px;
            box-shadow: 0 0 0 4px #fff;
        }

        .announcement-banner {
            border-left: 4px solid var(--nsti-magenta);
            background-color: #fff;
            border-radius: 6px 16px 16px 6px;
            border: 1px solid var(--border-element);
        }

        .clock-badge {
            font-size: 13px;
            font-weight: 600;
            color: #475569;
            background: #fff;
            padding: 10px 20px;
            border-radius: 50px;
            display: inline-block;
            border: 1px solid var(--border-element);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.02);
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        
        <nav class="col-md-3 col-lg-2 d-md-block sidebar p-3 collapse">
            <div class="sidebar-brand text-center py-4 mb-4">
                NSTI-<span>Faculty</span>
                <div class="small text-white-50 fs-6 mt-1 fw-normal">Staff Workspace</div>
            </div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link active" href="#" aria-current="page"><i class="bi bi-grid-1x2-fill me-2"></i> Control Desk</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-info fw-bold bg-dark-subtle border-start border-3 border-info rounded-end my-2" href="#records-section">
                        <i class="bi bi-patch-check-fill me-2 text-info"></i> Performance Records
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#"><i class="bi bi-people-fill me-2"></i> Manage Students</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#events-section"><i class="bi bi-calendar3-event-fill me-2"></i> Institutional Bulletins</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#"><i class="bi bi-book-half me-2"></i> Curriculums & Trades</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#"><i class="bi bi-shield-lock-fill me-2"></i> Security Keys</a>
                </li>
                <li class="nav-item mt-5">
                    <a class="nav-link text-danger fw-semibold" href="logout.php"><i class="bi bi-power me-2"></i> Disconnect Portal</a>
                </li>
            </ul>
        </nav>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">

            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4 border-bottom">
                <div>
                    <h3 class="fw-bold" style="color: var(--nsti-royal); letter-spacing: -0.5px;">Welcome Back, Professor <?php echo htmlspecialchars($user_display_name, ENT_QUOTES, 'UTF-8'); ?>!</h3>
                    <p class="text-muted small mb-2">Directorate General of Training (DGT) Academic Monitoring Console Terminal.</p>
                </div>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <div id="portalSystemLiveClock" class="clock-badge"></div>
                </div>
            </div>

            <div class="announcement-banner p-3 mb-4 d-flex align-items-center justify-content-between shadow-sm">
                <div class="d-flex align-items-center">
                    <div class="bg-info-subtle text-info rounded-3 p-2 me-3">
                        <i class="bi bi-info-circle-fill fs-5"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-0 text-dark" style="font-size: 14px;">Academic Secretariat Internal Directive</h6>
                        <small class="text-muted">Terminal NCVT grade processing sheets require cryptographic batch clearance before upcoming Friday session closure.</small>
                    </div>
                </div>
                <a href="#" class="btn btn-sm btn-outline-secondary rounded-pill px-3 small">View Queue</a>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-xl-3 col-sm-6">
                    <div class="dash-card d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted small mb-1 fw-semibold">Active Enrolled Trainees</p>
                            <h3 class="fw-bold mb-0 text-dark" style="letter-spacing: -1px;"><?= $totalStudents; ?></h3>
                            <small class="text-muted" style="font-size: 11px;">Registered Profiles</small>
                        </div>
                        <div class="icon-shape"><i class="bi bi-people-fill"></i></div>
                    </div>
                </div>
                
                <div class="col-xl-3 col-sm-6">
                    <div class="dash-card d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted small mb-1 fw-semibold">Tracked Vocational Trades</p>
                            <h3 class="fw-bold mb-0 text-dark" style="letter-spacing: -1px;"><?= $totalTrades; ?></h3>
                            <small class="text-muted" style="font-size: 11px;">Active Modules</small>
                        </div>
                        <div class="icon-shape"><i class="bi bi-person-workspace"></i></div>
                    </div>
                </div>

                <div class="col-xl-3 col-sm-6">
                    <div class="dash-card d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted small mb-1 fw-semibold">Institutional Passing Index</p>
                            <h3 class="fw-bold mb-0 text-success" style="letter-spacing: -1px;"><?= $average_passing_pct; ?>%</h3>
                            <small class="text-muted" style="font-size: 11px;">Target Performance Level: 75%</small>
                        </div>
                        <div class="icon-shape"><i class="bi bi-graph-up-arrow"></i></div>
                    </div>
                </div>

                <div class="col-xl-3 col-sm-6">
                    <div class="dash-card d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted small mb-1 fw-semibold">Next Academic Assessment</p>
                            <h6 class="fw-bold mb-0 text-danger text-truncate" style="max-width: 170px; font-size: 14px;"><?= $upcoming_board_meeting; ?></h6>
                            <small class="text-muted" style="font-size: 11px;">DGT Examination Board</small>
                        </div>
                        <div class="icon-shape"><i class="bi bi-calendar-check text-danger"></i></div>
                    </div>
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-lg-8">
                    <div class="dash-card">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="fw-bold mb-0 fs-6" style="color: var(--nsti-royal);"><i class="bi bi-activity me-2"></i>Institutional Grading Success Vectors</h5>
                            <span class="badge bg-light text-dark border font-monospace px-2.5 py-1.5 small">Overall Average Passing Threshold</span>
                        </div>
                        <p class="text-muted small">Aggregated distribution layout maps relative batch evaluation profiles collected for validation matrices.</p>
                        
                        <div style="position: relative; height: 200px; width: 100%;">
                            <canvas id="campusPerformanceChartCanvas"></canvas>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="dash-card d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="fw-bold mb-0 fs-6" style="color: var(--nsti-royal);"><i class="bi bi-database-check me-2"></i>Grade Metric Sync</h5>
                                <span class="badge bg-primary rounded-pill small px-2">Live Monitor</span>
                            </div>
                            
                            <div class="row g-2 text-center">
                                <div class="col-6">
                                    <div class="p-3 bg-light rounded border">
                                        <small class="text-muted d-block mb-1" style="font-size: 11px;">Processed Batches</small>
                                        <span class="fw-bold text-success fs-5"><?= $passed_records_count; ?> / <?= $total_records_analyzed; ?></span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-3 bg-light rounded border">
                                        <small class="text-muted d-block mb-1" style="font-size: 11px;">Published Events</small>
                                        <span class="fw-bold text-primary fs-5"><?= $totalEvents; ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="bg-light p-2.5 rounded border text-muted mt-3" style="font-size: 11px; line-height: 1.4;">
                            <i class="bi bi-check-circle-fill text-success me-1"></i> These statistical properties automatically reflect modifications applied across internal academic registries.
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4 mb-4" id="records-section">
                <div class="col-12">
                    <div class="table-container">
                        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                            <div>
                                <h5 class="fw-bold mb-1 text-dark"><i class="bi bi-shield-lock-fill text-info me-2"></i>Trainee Performance Grid</h5>
                                <p class="text-muted small mb-0">Unified administrative stream tracing student performance reports logged inside the master repository cluster.</p>
                            </div>
                            <button onclick="window.location.reload();" class="btn btn-sm btn-outline-primary fw-medium px-3 rounded-pill">
                                <i class="bi bi-arrow-clockwise me-1"></i> Refresh Storage Grid
                            </button>
                        </div>
                        
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 text-secondary">
                                <thead class="table-light text-dark fw-bold small">
                                    <tr>
                                        <th>Student Context</th>
                                        <th>Subject Code</th>
                                        <th>Subject Target Name</th>
                                        <th>Marks Obtained</th>
                                        <th>Weightage Scale</th>
                                        <th>Grade Vector Summary</th>
                                    </tr>
                                </thead>
                                <tbody class="small text-dark">
                                    <?php if ($total_records_analyzed > 0): ?>
                                        <?php foreach ($globalResultsList as $res): 
                                            $pct = ($res['max_marks'] > 0) ? round(($res['marks_obtained'] / $res['max_marks']) * 100, 1) : 0;
                                            $passed = ($pct >= 40);
                                        ?>
                                            <tr>
                                                <td class="fw-semibold text-dark"><?= htmlspecialchars($res['student_name'] ?? 'Trainee #' . $res['student_id']); ?></td>
                                                <td class="font-monospace text-primary fw-bold">0<?= htmlspecialchars($res['subject_code']); ?></td>
                                                <td class="fw-medium text-capitalize"><?= htmlspecialchars($res['subject_name']); ?></td>
                                                <td class="fw-bold fs-6"><?= $res['marks_obtained']; ?></td>
                                                <td class="text-muted"><?= $res['max_marks']; ?></td>
                                                <td>
                                                    <div class="d-flex align-items-center gap-3">
                                                        <span class="badge <?= $passed ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-danger-subtle text-danger border border-danger-subtle'; ?> rounded-pill px-2.5 py-1">
                                                            <?= $pct; ?>% Summary
                                                        </span>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6" class="text-center text-muted py-5 bg-light-subtle rounded">
                                                <i class="bi bi-database-exclamation text-warning fs-3 d-block mb-2"></i>
                                                <span class="fw-semibold text-dark d-block">No Active Database Records Found</span>
                                                Your connection to <code>college_db</code> is working, but there are no dynamic records loaded inside the <code>results</code> relational structure tables.
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4" id="events-section">
                <div class="col-lg-7">
                    <h4 class="fw-bold mb-3 fs-5" style="color: var(--nsti-royal);"><i class="bi bi-calendar-event me-2"></i> Logged Campus Events Bulletin</h4>
                    <div class="timeline-wrapper">
                        <?php if (count($eventsList) > 0): ?>
                            <div class="timeline-stream">
                                <?php foreach ($eventsList as $event): ?>
                                    <div class="timeline-node">
                                        <div class="d-flex justify-content-between align-items-start mb-1">
                                            <h6 class="fw-bold text-dark mb-0"><?php echo htmlspecialchars($event['title'], ENT_QUOTES, 'UTF-8'); ?></h6>
                                            <span class="badge bg-info-subtle text-info rounded-pill px-2 py-1" style="font-size: 9px;">
                                                <?php echo htmlspecialchars($event['status'] ?? 'Draft', ENT_QUOTES, 'UTF-8'); ?>
                                            </span>
                                        </div>
                                        <small class="text-warning fw-semibold d-block mb-2">
                                            <i class="bi bi-calendar3 me-1"></i> <?php echo date('F d, Y', strtotime($event['event_date'])); ?>
                                        </small>
                                        <p class="text-muted small mb-0">
                                            <?php echo htmlspecialchars($event['description'] ?? 'No descriptions mapped to validation file fields.', ENT_QUOTES, 'UTF-8'); ?>
                                        </p>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-5 text-muted">
                                <i class="bi bi-calendar-x fs-2 d-block mb-2 text-secondary"></i>
                                No active scheduler directives initialized in the administrative layout logs.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="col-lg-5">
                    <h4 class="fw-bold mb-3 fs-5" style="color: var(--nsti-royal);"><i class="bi bi-binoculars me-2"></i> Vocational Trades Monitor</h4>
                    <div class="dash-card">
                        <?php if (count($tradesList) > 0): ?>
                            <?php foreach ($tradesList as $index => $trade): ?>
                                <div class="d-flex align-items-center mb-3 pb-3 <?php echo ($index < count($tradesList) - 1) ? 'border-bottom' : ''; ?>">
                                    <div class="icon-shape me-3 flex-shrink-0">
                                        <i class="bi <?php echo htmlspecialchars($trade['icon_class'] ?? 'bi-book', ENT_QUOTES, 'UTF-8'); ?>"></i>
                                    </div>
                                    <div class="overflow-hidden">
                                        <h6 class="fw-bold mb-0 text-truncate text-dark">
                                            <?php echo htmlspecialchars($trade['name'], ENT_QUOTES, 'UTF-8'); ?>
                                        </h6>
                                        <small class="text-muted d-block text-truncate">Batch Parameters: <?php echo htmlspecialchars($trade['batch'], ENT_QUOTES, 'UTF-8'); ?> &bull; <?php echo (int)$trade['trainee_count']; ?> Enrolled Trainees</small>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-center py-4 text-muted small">
                                <i class="bi bi-info-circle mb-2 d-block fs-4 text-secondary"></i>
                                No vocational batch streams tracked inside database context properties.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function updateDashboardClock() {
    const clockElement = document.getElementById("portalSystemLiveClock");
    if(clockElement) {
        clockElement.innerHTML = '<i class="bi bi-clock-history text-info me-2"></i>' + new Date().toLocaleString();
    }
}
setInterval(updateDashboardClock, 1000);
updateDashboardClock();

// Chart Display Configuration Logic Engine
const analyticalDatasetValues = <?php echo json_encode($monthly_performance_values); ?>;
const bgFillColorVectors = analyticalDatasetValues.map(() => 'rgba(2, 132, 199, 0.85)');
const borderStrokeColorVectors = analyticalDatasetValues.map(() => '#0284c7');

const canvasCtx = document.getElementById('campusPerformanceChartCanvas').getContext('2d');
new Chart(canvasCtx, {
    type: 'line',
    data: {
        labels: <?php echo json_encode($monthly_performance_labels); ?>,
        datasets: [{
            label: 'Average Academic Rate',
            data: analyticalDatasetValues,
            backgroundColor: 'rgba(2, 132, 199, 0.15)',
            borderColor: '#0284c7',
            borderWidth: 2,
            tension: 0.3,
            fill: true
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: {
                beginAtZero: true,
                max: 100,
                grid: { color: '#f1f5f9' },
                ticks: {
                    stepSize: 20,
                    color: '#64748b',
                    callback: function(tickValue) { return tickValue + '%'; }
                }
            }
        },
        x: {
            grid: { display: false },
            ticks: { color: '#1e293b', font: { weight: '500', size: 11 } }
        }
    }
});
</script>
</body>
</html>