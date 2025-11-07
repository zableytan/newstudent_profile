<?php

require 'config/db.php';

// Re-establish connection without specifying DB name initially to create it
$conn_no_db = new mysqli($servername, $username, $password);

// Check connection
if ($conn_no_db->connect_error) {
    die("Connection failed: " . $conn_no_db->connect_error);
}

// Create database if it doesn't exist
$sql_create_db = "CREATE DATABASE IF NOT EXISTS $dbname";
if ($conn_no_db->query($sql_create_db) === TRUE) {
    echo "Database created successfully or already exists.\n";
} else {
    echo "Error creating database: " . $conn_no_db->error . "\n";
}

$conn_no_db->close();

// Now connect to the newly created/existing database
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// SQL to create table
$sql_create_table = "CREATE TABLE IF NOT EXISTS student_profiles (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name_last VARCHAR(255) NOT NULL,
    name_first VARCHAR(255) NOT NULL,
    name_middle VARCHAR(255),
    student_id VARCHAR(50) UNIQUE NOT NULL,
    dob DATE NOT NULL,
    age INT(3) NOT NULL,
    sex VARCHAR(20) NOT NULL,
    citizenship VARCHAR(50) NOT NULL,
    citizenship_other TEXT,
    religion VARCHAR(50) NOT NULL,
    religion_other TEXT,
    contact_number VARCHAR(20) NOT NULL,
    school_email VARCHAR(100) NOT NULL,
    address_city TEXT NOT NULL,
    permanent_address TEXT NOT NULL,
    program_enrolled TEXT NOT NULL,
    year_level VARCHAR(20) NOT NULL,
    student_type VARCHAR(50) NOT NULL,
    scholarship_grant TEXT,
    jhs_school TEXT NOT NULL,
    jhs_year_graduated VARCHAR(10) NOT NULL,
    shs_school TEXT NOT NULL,
    shs_year_graduated VARCHAR(10) NOT NULL,
    college_school TEXT,
    college_year_graduated VARCHAR(10),
    degree_course TEXT,
    academic_honors TEXT,
    father_name TEXT NOT NULL,
    father_occupation TEXT NOT NULL,
    mother_name TEXT NOT NULL,
    mother_occupation TEXT NOT NULL,
    guardian_name TEXT,
    family_income VARCHAR(50),
    parent_guardian_contact VARCHAR(20) NOT NULL,
    current_gwa VARCHAR(10) NOT NULL,
    academic_standing VARCHAR(50) NOT NULL,
    academic_standing_other TEXT,
    units_enrolled INT(3) NOT NULL,
    attendance_record VARCHAR(50) NOT NULL,
    academic_research_participation VARCHAR(5) NOT NULL,
    academic_research_specify TEXT,
    student_organizations TEXT,
    positions_held TEXT,
    community_involvement VARCHAR(5) NOT NULL,
    community_involvement_specify TEXT,
    height VARCHAR(10) NOT NULL,
    weight VARCHAR(10) NOT NULL,
    medical_condition VARCHAR(5) NOT NULL,
    medical_condition_specify TEXT,
    emergency_contact_person TEXT NOT NULL,
    emergency_contact_number VARCHAR(20) NOT NULL,
    emergency_contact_relationship TEXT NOT NULL,
    declaration_agree VARCHAR(5) NOT NULL,
    additional_comments TEXT,
    reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if ($conn->query($sql_create_table) === TRUE) {
    echo "Table student_profiles created successfully or already exists.\n";
} else {
    echo "Error creating table: " . $conn->error . "\n";
}

$conn->close();

?>