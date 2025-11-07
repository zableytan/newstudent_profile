<?php
session_start();
require 'config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_SESSION['student_id'])) {
        die("Error: Student ID not found in session.");
    }
    $student_id = $_SESSION['student_id'];

    $student_organizations = $_POST['student_organizations'];
    $positions_held = $_POST['positions_held'];
    $community_involvement = $_POST['community_involvement'];
    $community_involvement_specify = isset($_POST['community_involvement_specify']) ? $_POST['community_involvement_specify'] : '';

    // Prepare an update statement
    $sql = "UPDATE student_profiles SET student_organizations=?, positions_held=?, community_involvement=?, community_involvement_specify=? WHERE student_id=?";

    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("sssss", $student_organizations, $positions_held, $community_involvement, $community_involvement_specify, $student_id);

        if ($stmt->execute()) {
            echo "Records updated successfully.";
            header('Location: health_wellness_form.php');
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