<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Co-Curricular and Community Involvement Form</title>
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
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
            resize: vertical;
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
        <h2>V. CO-CURRICULAR AND COMMUNITY INVOLVEMENT</h2>
        <form action="save_cocurricular.php" method="POST">
            <div class="form-group">
                <label for="student_organizations">Student Organization(s) Affiliated With:</label>
                <input type="text" id="student_organizations" name="student_organizations">
            </div>

            <div class="form-group">
                <label for="positions_held">Position(s) Held (if any):</label>
                <input type="text" id="positions_held" name="positions_held">
            </div>

            <div class="form-group">
                <label>Community Extension or Outreach Involvement:</label>
                <div class="radio-group">
                    <label><input type="radio" name="community_involvement" value="Yes" required> Yes</label>
                    <label><input type="radio" name="community_involvement" value="No"> No</label>
                </div>
                <input type="text" id="community_involvement_specify" name="community_involvement_specify" placeholder="Specify if 'Yes'">
            </div>

            <button type="submit" class="btn-submit">Submit Co-Curricular Information</button>
        </form>
    </div>
</body>
</html>