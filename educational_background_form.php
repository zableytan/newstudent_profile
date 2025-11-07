<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Educational Background Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .container {
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            margin: 20px auto;
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-weight: bold;
        }
        .form-group input[type="text"],
        .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .form-group .radio-group label {
            display: inline-block;
            margin-right: 15px;
            font-weight: normal;
        }
        .form-group .radio-group {
            margin-top: 5px;
        }
        .form-group .inline-fields input {
            width: 48%;
            display: inline-block;
            margin-right: 4%;
        }
        .form-group .inline-fields input:last-child {
            margin-right: 0;
        }
        .btn-submit {
            background-color: #007bff;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
        }
        .btn-submit:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>II. EDUCATIONAL BACKGROUND</h2>
        <form action="save_educational_background.php" method="POST">
            <div class="form-group">
                <label for="program_enrolled">Program Enrolled:</label>
                <input type="text" id="program_enrolled" name="program_enrolled" required>
            </div>

            <div class="form-group">
                <label for="year_level">Year Level:</label>
                <select id="year_level" name="year_level" required>
                    <option value="">Select Year Level</option>
                    <option value="1st year">1st year</option>
                    <option value="2nd year">2nd year</option>
                    <option value="3rd year">3rd year</option>
                    <option value="4th year">4th year</option>
                    <option value="5th year">5th year</option>
                    <option value="6th year">6th year</option>
                </select>
            </div>

            <div class="form-group">
                <label>Type of Student:</label>
                <div class="radio-group">
                    <label><input type="radio" name="student_type" value="Regular" required> Regular</label>
                    <label><input type="radio" name="student_type" value="Irregular"> Irregular</label>
                    <label><input type="radio" name="student_type" value="Transferee"> Transferee</label>
                    <label><input type="radio" name="student_type" value="Foreign Student"> Foreign Student</label>
                </div>
            </div>

            <div class="form-group">
                <label for="scholarship_grant">Scholarship / Grant (if any):</label>
                <input type="text" id="scholarship_grant" name="scholarship_grant">
            </div>

            <div class="form-group">
                <label>Junior Highschool:</label>
                <div class="inline-fields">
                    <input type="text" id="jhs_school" name="jhs_school" placeholder="School Name" required>
                    <input type="text" id="jhs_year_graduated" name="jhs_year_graduated" placeholder="Year Graduated" required>
                </div>
            </div>

            <div class="form-group">
                <label>Senior Highschool:</label>
                <div class="inline-fields">
                    <input type="text" id="shs_school" name="shs_school" placeholder="School Name" required>
                    <input type="text" id="shs_year_graduated" name="shs_year_graduated" placeholder="Year Graduated" required>
                </div>
            </div>

            <div class="form-group">
                <label>College School:</label>
                <div class="inline-fields">
                    <input type="text" id="college_school" name="college_school" placeholder="School Name">
                    <input type="text" id="college_year_graduated" name="college_year_graduated" placeholder="Year Graduated">
                </div>
            </div>

            <div class="form-group">
                <label for="degree_course">Degree / Course:</label>
                <input type="text" id="degree_course" name="degree_course">
            </div>

            <div class="form-group">
                <label for="academic_honors">Academic Honors or Awards Received:</label>
                <input type="text" id="academic_honors" name="academic_honors">
            </div>

            <button type="submit" class="btn-submit">Submit Educational Background</button>
        </form>
    </div>
</body>
</html>