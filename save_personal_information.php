<?php
session_start();
require 'config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name_last = $_POST['name_last'];
    $name_first = $_POST['name_first'];
    $name_middle = isset($_POST['name_middle']) ? $_POST['name_middle'] : '';
    $student_id = $_POST['student_id'];
    $dob = $_POST['dob'];
    $age = $_POST['age'];
    $sex = $_POST['sex'];
    $citizenship = $_POST['citizenship'];
    $citizenship_other = isset($_POST['citizenship_other']) ? $_POST['citizenship_other'] : '';
    $religion = $_POST['religion'];
    $religion_other = isset($_POST['religion_other']) ? $_POST['religion_other'] : '';
    $contact_number = $_POST['contact_number'];
    $school_email = $_POST['school_email'];
    $address_city = $_POST['address_city'];
    $permanent_address = $_POST['permanent_address'];

    // Prepare an insert statement
    $sql = "INSERT INTO student_profiles (name_last, name_first, name_middle, student_id, dob, age, sex, citizenship, citizenship_other, religion, religion_other, contact_number, school_email, address_city, permanent_address)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("sssssisssssssss", $name_last, $name_first, $name_middle, $student_id, $dob, $age, $sex, $citizenship, $citizenship_other, $religion, $religion_other, $contact_number, $school_email, $address_city, $permanent_address);

        if ($stmt->execute()) {
            $_SESSION['student_id'] = $student_id;
            echo "Records added successfully.";
            header('Location: educational_background_form.php');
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