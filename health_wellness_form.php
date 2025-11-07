<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Health and Wellness Information Form</title>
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
            align-items: center;
        }
        .form-group .inline-fields input {
            width: 45%;
        }
        .form-group .inline-fields span {
            width: 5%;
            text-align: center;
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
        <h2>VI. HEALTH AND WELLNESS INFORMATION</h2>
        <form action="save_health_wellness.php" method="POST">
            <div class="form-group">
                <label>Height and Weight:</label>
                <div class="inline-fields">
                    <input type="text" id="height" name="height" placeholder="Height" required>
                    <span>cm</span>
                    <input type="text" id="weight" name="weight" placeholder="Weight" required>
                    <span>kg</span>
                </div>
            </div>

            <div class="form-group">
                <label>Do you have any medical condition requiring regular care or medication?</label>
                <div class="radio-group">
                    <label><input type="radio" name="medical_condition" value="Yes" required> Yes</label>
                    <label><input type="radio" name="medical_condition" value="No"> No</label>
                </div>
                <input type="text" id="medical_condition_specify" name="medical_condition_specify" placeholder="Specify if 'Yes'">
            </div>

            <div class="form-group">
                <label for="emergency_contact_person">Emergency Contact Person:</label>
                <input type="text" id="emergency_contact_person" name="emergency_contact_person" required>
            </div>

            <div class="form-group">
                <label for="emergency_contact_number">Contact Number:</label>
                <input type="text" id="emergency_contact_number" name="emergency_contact_number" required>
            </div>

            <div class="form-group">
                <label for="emergency_contact_relationship">Relationship:</label>
                <input type="text" id="emergency_contact_relationship" name="emergency_contact_relationship" required>
            </div>

            <button type="submit" class="btn-submit">Submit Health and Wellness Information</button>
        </form>
    </div>
</body>
</html>