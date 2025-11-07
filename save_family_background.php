<?php
session_start();
require 'config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_SESSION['student_id'])) {
        die("Error: Student ID not found in session.");
    }
    $student_id = $_SESSION['student_id'];

    $father_name = $_POST['father_name'];
    $father_occupation = $_POST['father_occupation'];
    $mother_name = $_POST['mother_name'];
    $mother_occupation = $_POST['mother_occupation'];
    $guardian_name = isset($_POST['guardian_name']) ? $_POST['guardian_name'] : '';
    $family_income = isset($_POST['family_income']) ? $_POST['family_income'] : '';
    $parent_guardian_contact = $_POST['parent_guardian_contact'];

    // Prepare an update statement
    $sql = "UPDATE student_profiles SET father_name=?, father_occupation=?, mother_name=?, mother_occupation=?, guardian_name=?, family_income=?, parent_guardian_contact=? WHERE student_id=?";

    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("ssssssss", $father_name, $father_occupation, $mother_name, $mother_occupation, $guardian_name, $family_income, $parent_guardian_contact, $student_id);

        if ($stmt->execute()) {
            echo "Records added successfully.";
            header('Location: scholastic_data_form.php');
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