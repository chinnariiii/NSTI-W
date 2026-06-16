<?php
session_start(); // Initialize PHP session mapping engine
header('Content-Type: application/json');

// Connect to the operational environment data engine
$conn = mysqli_connect("localhost", "root", "", "college_db");

if (!$conn) {
    echo json_encode(["status" => "error", "message" => "Database node handshake failed."]);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($email) || empty($password)) {
        echo json_encode(["status" => "error", "message" => "Please complete all field constraints."]);
        exit;
    }

    // Prepare statement to pull records matching email parameters
    $query = "SELECT id, email, password, role FROM users WHERE email = ? LIMIT 1";
    $stmt = mysqli_prepare($conn, $query);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($result)) {
            // Cryptographically verify the typed password against the storage hash match rules
            if (password_verify($password, $row['password'])) {
                
                // Establish verification tracking states inside Session arrays
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['user_email'] = $row['email'];
                $_SESSION['user_role'] = $row['role'];

                echo json_encode([
                    "status" => "success", 
                    "message" => "Identity verified! Opening dashboard...",
                    "redirect" => "admin_panel.php"
                ]);
            } else {
                echo json_encode(["status" => "error", "message" => "Invalid account authentication password metrics."]);
            }
        } else {
            echo json_encode(["status" => "error", "message" => "No account records found matching that email identity."]);
        }
        mysqli_stmt_close($stmt);
    } else {
        echo json_encode(["status" => "error", "message" => "Statement tracing engine preparation execution fault."]);
    }
}
mysqli_close($conn);
exit;