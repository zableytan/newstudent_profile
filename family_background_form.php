<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Family Background Form</title>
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
        .form-group .inline-fields {
            display: flex;
            justify-content: space-between;
        }
        .form-group .inline-fields input {
            width: 48%;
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
        <h2>III. FAMILY BACKGROUND</h2>
        <form action="save_family_background.php" method="POST">
            <div class="form-group">
                <label>Father's Name and Occupation:</label>
                <div class="inline-fields">
                    <input type="text" id="father_name" name="father_name" placeholder="Father's Name" required>
                    <input type="text" id="father_occupation" name="father_occupation" placeholder="Occupation" required>
                </div>
            </div>

            <div class="form-group">
                <label>Mother's Name and Occupation:</label>
                <div class="inline-fields">
                    <input type="text" id="mother_name" name="mother_name" placeholder="Mother's Name" required>
                    <input type="text" id="mother_occupation" name="mother_occupation" placeholder="Occupation" required>
                </div>
            </div>

            <div class="form-group">
                <label for="guardian_name">Guardian's Name (If applicable):</label>
                <input type="text" id="guardian_name" name="guardian_name">
            </div>

            <div class="form-group">
                <label>Total Monthly Family Income (Optional):</label>
                <div class="radio-group">
                    <label><input type="radio" name="family_income" value="20,000"> 20,000</label>
                    <label><input type="radio" name="family_income" value="21,000 - 40,000"> 21,000 - 40,000</label>
                    <label><input type="radio" name="family_income" value="41,001 - 80,000"> 41,001 - 80,000</label>
                    <label><input type="radio" name="family_income" value="Above 81,000"> Above 81,000</label>
                </div>
            </div>

            <div class="form-group">
                <label for="parent_guardian_contact">Parent/Guardian Contact Number:</label>
                <input type="text" id="parent_guardian_contact" name="parent_guardian_contact" required>
            </div>

            <button type="submit" class="btn-submit">Submit Family Background</button>
        </form>
    </div>
</body>
</html>