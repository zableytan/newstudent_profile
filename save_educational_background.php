<?php
session_start();
require 'config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_SESSION['student_id'])) {
        die("Error: Student ID not found in session.");
    }
    $student_id = $_SESSION['student_id'];

    $program_enrolled = $_POST['program_enrolled'];
    $year_level = $_POST['year_level'];
    $student_type = $_POST['student_type'];
    $scholarship_grant = isset($_POST['scholarship_grant']) ? $_POST['scholarship_grant'] : '';
    $jhs_school = $_POST['jhs_school'];
    $jhs_year_graduated = $_POST['jhs_year_graduated'];
    $shs_school = $_POST['shs_school'];
    $shs_year_graduated = $_POST['shs_year_graduated'];
    $college_school = isset($_POST['college_school']) ? $_POST['college_school'] : '';
    $college_year_graduated = isset($_POST['college_year_graduated']) ? $_POST['college_year_graduated'] : '';
    $degree_course = isset($_POST['degree_course']) ? $_POST['degree_course'] : '';
    $academic_honors = isset($_POST['academic_honors']) ? $_POST['academic_honors'] : '';

    // Prepare an update statement
    $sql = "UPDATE student_profiles SET program_enrolled=?, year_level=?, student_type=?, scholarship_grant=?, jhs_school=?, jhs_year_graduated=?, shs_school=?, shs_year_graduated=?, college_school=?, college_year_graduated=?, degree_course=?, academic_honors=? WHERE student_id=?";

    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("sssssssssssss", $program_enrolled, $year_level, $student_type, $scholarship_grant, $jhs_school, $jhs_year_graduated, $shs_school, $shs_year_graduated, $college_school, $college_year_graduated, $degree_course, $academic_honors, $student_id);

        if ($stmt->execute()) {
            echo "Records updated successfully.";
            header('Location: family_background_form.php');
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