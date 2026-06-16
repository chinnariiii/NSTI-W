<?php
header('Content-Type: application/json');
require_once 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Collect and sanitize parameters to prevent SQL injection
    $first_name      = mysqli_real_escape_string($conn, trim($_POST['first_name']));
    $last_name       = mysqli_real_escape_string($conn, trim($_POST['last_name']));
    $email           = mysqli_real_escape_string($conn, trim($_POST['email']));
    $phone_number    = mysqli_real_escape_string($conn, trim($_POST['phone_number']));
    $city            = mysqli_real_escape_string($conn, trim($_POST['city']));
    $course_interest = mysqli_real_escape_string($conn, trim($_POST['course_interest']));
    $qualification   = mysqli_real_escape_string($conn, trim($_POST['qualification']));
    $joining_reason  = mysqli_real_escape_string($conn, trim($_POST['joining_reason']));

    // Empty verification validation layer
    if (empty($first_name) || empty($last_name) || empty($email) || empty($phone_number) || empty($city) || empty($course_interest) || empty($qualification)) {
        echo json_encode(["status" => "error", "message" => "Please complete all mandatory processing fields."]);
        exit();
    }

    // Corrected target table to 'admissions'
    $query = "INSERT INTO admissions (first_name, last_name, email, phone_number, city, course_interest, qualification, joining_reason) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $query);
    
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ssssssss", $first_name, $last_name, $email, $phone_number, $city, $course_interest, $qualification, $joining_reason);
        if (mysqli_stmt_execute($stmt)) {
            echo json_encode(["status" => "success", "message" => "Application submitted successfully! Redirecting..."]);
        } else {
            echo json_encode(["status" => "error", "message" => "Execution breakdown encountered. Please retry registration."]);
        }
        mysqli_stmt_close($stmt);
    } else {
        echo json_encode(["status" => "error", "message" => "Database statement prep failure code verified."]);
    }
    mysqli_close($conn);
} else {
    echo json_encode(["status" => "error", "message" => "Invalid transmission method tracking layer."]);
}
?>