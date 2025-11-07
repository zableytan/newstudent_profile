<?php
session_start();
require 'config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_SESSION['student_id'])) {
        die("Error: Student ID not found in session.");
    }
    $student_id = $_SESSION['student_id'];

    $declaration_agreement = isset($_POST['declaration_agree']) ? 1 : 0;
    $additional_comments = isset($_POST['additional_comments']) ? $_POST['additional_comments'] : '';
    $e_signature_data = null;

    if (isset($_POST['signature_method'])) {
        if ($_POST['signature_method'] == 'upload' && isset($_FILES['e_signature_upload']) && $_FILES['e_signature_upload']['error'] == UPLOAD_ERR_OK) {
            $upload_dir = 'signatures/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            $file_extension = pathinfo($_FILES['e_signature_upload']['name'], PATHINFO_EXTENSION);
            $file_name = uniqid('signature_') . '.' . $file_extension;
            $target_file = $upload_dir . $file_name;

            if (move_uploaded_file($_FILES['e_signature_upload']['tmp_name'], $target_file)) {
                $e_signature_data = $target_file;
            } else {
                echo "Error uploading signature file.";
            }
        } elseif ($_POST['signature_method'] == 'draw' && !empty($_POST['e_signature_data'])) {
            $e_signature_data = $_POST['e_signature_data'];
        }
    }

    // IMPORTANT: Ensure your 'student_profiles' table has an 'e_signature' column (e.g., LONGTEXT type).
    // Example SQL to add the column: ALTER TABLE student_profiles ADD COLUMN e_signature LONGTEXT;
    $sql = "UPDATE student_profiles SET declaration_agree=?, additional_comments=?, e_signature=? WHERE student_id=?";

    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("isss", $declaration_agreement, $additional_comments, $e_signature_data, $student_id);

        if ($stmt->execute()) {
            echo "Records updated successfully.";
            // Clear the student_id from session after all forms are submitted
            unset($_SESSION['student_id']);
            header('Location: display_data.php');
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