<?php
session_start();
require 'config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_SESSION['student_id'])) {
        die("Error: Student ID not found in session.");
    }
    $student_id = $_SESSION['student_id'];

    $current_gwa = $_POST['current_gwa'];
    $academic_standing = $_POST['academic_standing'];
    $academic_standing_other = isset($_POST['academic_standing_other']) ? $_POST['academic_standing_other'] : '';
    $units_enrolled = $_POST['units_enrolled'];
    $attendance_record = $_POST['attendance_record'];
    $academic_research_participation = $_POST['academic_research_participation'];
    $academic_research_specify = isset($_POST['academic_research_specify']) ? $_POST['academic_research_specify'] : '';

    // Prepare an update statement
    $sql = "UPDATE student_profiles SET current_gwa=?, academic_standing=?, academic_standing_other=?, units_enrolled=?, attendance_record=?, academic_research_participation=?, academic_research_specify=? WHERE student_id=?";

    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("ssssssss", $current_gwa, $academic_standing, $academic_standing_other, $units_enrolled, $attendance_record, $academic_research_participation, $academic_research_specify, $student_id);

        if ($stmt->execute()) {
            echo "Records updated successfully.";
            header('Location: co_curricular_form.php');
            exit();
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "Error preparing statement: " . $conn->error;
    }

    $conn->close();
} else {
    echo "Invalid request method.";
}
?>