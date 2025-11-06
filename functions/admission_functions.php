<?php
require_once 'db_connection.php';

function getPrograms() {
    $conn = getDBConnection();
    $result = $conn->query("SELECT * FROM programs");
    return $result->fetch_all(MYSQLI_ASSOC);
}

function getIntakes() {
    $conn = getDBConnection();
    $result = $conn->query("SELECT * FROM intakes");
    return $result->fetch_all(MYSQLI_ASSOC);
}

function getAdmissionMethods() {
    $conn = getDBConnection();
    $result = $conn->query("SELECT * FROM admission_methods");
    return $result->fetch_all(MYSQLI_ASSOC);
}

function getSubjectGroups() {
    $conn = getDBConnection();
    $result = $conn->query("SELECT * FROM subject_groups");
    return $result->fetch_all(MYSQLI_ASSOC);
}

function addStudent($full_name, $gender, $dob, $identity_card, $email, $phone, $address, $high_school) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("INSERT INTO students (full_name, gender, dob, identity_card, email, phone, address, high_school, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("ssssssss", $full_name, $gender, $dob, $identity_card, $email, $phone, $address, $high_school);
    $stmt->execute();
    return $conn->insert_id;
}

function addApplication($student_id, $program_id, $intake_id, $method_id, $subject_group_id, $priority) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("INSERT INTO applications (applicant_id, program_id, intake_id, method_id, subject_group_id, priority, submitted_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("iiiiii", $student_id, $program_id, $intake_id, $method_id, $subject_group_id, $priority);
    $stmt->execute();
    return $conn->insert_id;
}

function addApplicationScores($application_id, $metric_code, $value_decimal) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("INSERT INTO application_scores (application_id, metric_code, metric_label, value_decimal) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("issd", $application_id, $metric_code, $metric_code, $value_decimal);
    $stmt->execute();
}

function addApplicationDocument($application_id, $doc_type, $file_path) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("INSERT INTO application_documents (application_id, doc_type, file_path, uploaded_at) VALUES (?, ?, ?, NOW())");
    $stmt->bind_param("iss", $application_id, $doc_type, $file_path);
    $stmt->execute();
}
?>
