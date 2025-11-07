<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scholastic Data Form</title>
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
        <h2>IV. SCHOLASTIC DATA</h2>
        <form action="save_scholastic_data.php" method="POST">
            <div class="form-group">
                <label for="current_gwa">Current General Weighted Average (GWA):</label>
                <input type="text" id="current_gwa" name="current_gwa" required>
            </div>

            <div class="form-group">
                <label>Academic Standing:</label>
                <div class="radio-group">
                    <label><input type="radio" name="academic_standing" value="Good" required> Good</label>
                    <label><input type="radio" name="academic_standing" value="Warning"> Warning</label>
                    <label><input type="radio" name="academic_standing" value="Probation"> Probation</label>
                    <label><input type="radio" name="academic_standing" value="Others"> Others</label>
                </div>
                <input type="text" id="academic_standing_other" name="academic_standing_other" placeholder="Specify if 'Others'">
            </div>

            <div class="form-group">
                <label for="units_enrolled">Number of Units Enrolled (Current Semester):</label>
                <input type="text" id="units_enrolled" name="units_enrolled" required>
            </div>

            <div class="form-group">
                <label>Attendance Record (Previous Term):</label>
                <div class="radio-group">
                    <label><input type="radio" name="attendance_record" value="Satisfactory" required> Satisfactory</label>
                    <label><input type="radio" name="attendance_record" value="Needs Improvement"> Needs Improvement</label>
                </div>
            </div>

            <div class="form-group">
                <label>Participation in Academic / Research Activities:</label>
                <div class="radio-group">
                    <label><input type="radio" name="academic_research_participation" value="Yes" required> Yes</label>
                    <label><input type="radio" name="academic_research_participation" value="No"> No</label>
                </div>
                <input type="text" id="academic_research_specify" name="academic_research_specify" placeholder="Specify if 'Yes'">
            </div>

            <button type="submit" class="btn-submit">Submit Scholastic Data</button>
        </form>
    </div>
</body>
</html>