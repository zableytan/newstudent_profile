<?php
session_start();
require 'config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_SESSION['student_id'])) {
        die("Error: Student ID not found in session.");
    }
    $student_id = $_SESSION['student_id'];

    $height = $_POST['height'];
    $weight = $_POST['weight'];
    $medical_condition = $_POST['medical_condition'];
    $medical_condition_specify = isset($_POST['medical_condition_specify']) ? $_POST['medical_condition_specify'] : '';
    $emergency_contact_person = $_POST['emergency_contact_person'];
    $emergency_contact_number = $_POST['emergency_contact_number'];
    $emergency_contact_relationship = $_POST['emergency_contact_relationship'];

    // Prepare an update statement
    $sql = "UPDATE student_profiles SET height=?, weight=?, medical_condition=?, medical_condition_specify=?, emergency_contact_person=?, emergency_contact_number=?, emergency_contact_relationship=? WHERE student_id=?";

    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("ssssssss", $height, $weight, $medical_condition, $medical_condition_specify, $emergency_contact_person, $emergency_contact_number, $emergency_contact_relationship, $student_id);

        if ($stmt->execute()) {
            echo "Records updated successfully.";
            header('Location: declaration_form.php');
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