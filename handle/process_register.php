<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once '../functions/admission_functions.php';

try {
    $full_name = $_POST['full_name'];
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];
    $identity_card = $_POST['identity_card'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $high_school = $_POST['high_school'];
    $program_id = $_POST['program_id'];
    $intake_id = $_POST['intake_id'];
    $method_id = $_POST['method_id'];
    $subject_group_id = $_POST['subject_group_id'] ?? null;
    $priority = 1;

    $student_id = addStudent($full_name, $gender, $dob, $identity_card, $email, $phone, $address, $high_school);
    if (!$student_id) {
        throw new Exception("Không thể thêm sinh viên.");
    }

    $application_id = addApplication($student_id, $program_id, $intake_id, $method_id, $subject_group_id, $priority);
    if (!$application_id) {
        throw new Exception("Không thể thêm hồ sơ đăng ký.");
    }

    if ($method_id == 1) {
        $math_score = $_POST['math_score'] ?? null;
        $subject_score_2 = $_POST['subject_score_2'] ?? null;
        $subject_score_3 = $_POST['subject_score_3'] ?? null;

        addApplicationScores($application_id, 'TOAN', floatval($math_score));
        addApplicationScores($application_id, 'LY', floatval($subject_score_2));
        addApplicationScores($application_id, 'HOA', floatval($subject_score_3));
    }

    // Nếu xét IELTS
    if ($method_id == 2 && isset($_FILES['ielts_file']) && $_FILES['ielts_file']['error'] == 0) {
        $upload_dir = '../uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $file_path = $upload_dir . basename($_FILES['ielts_file']['name']);
        if (!move_uploaded_file($_FILES['ielts_file']['tmp_name'], $file_path)) {
            throw new Exception("Không thể lưu file IELTS.");
        }

        addApplicationDocument($application_id, 'IELTS', $file_path);
    }

    header("Location: ../index.php?success=1");
    exit;
} catch (Exception $e) {
    error_log("Lỗi đăng ký: " . $e->getMessage());
    echo "<div style='color:red; margin:20px;'>❌ Đã xảy ra lỗi: " . htmlspecialchars($e->getMessage()) . "</div>";
}
?>
