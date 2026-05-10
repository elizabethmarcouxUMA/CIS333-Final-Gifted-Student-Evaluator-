<?php
require_once '../Lib/functions.php';

$filename = "../Data/Students.csv";
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Basic required field checks
    if (empty($_POST['First_Name'])) {
        $errors[] = "First name is required.";
    }
    if (empty($_POST['Last_Name'])) {
        $errors[] = "Last name is required.";
    }

    // Grade must be 1–12
    if ($_POST['Grade_Level'] < 1 || $_POST['Grade_Level'] > 12) {
        $errors[] = "Grade level must be between 1 and 12.";
    }

    // Percentiles must be 0–100
    $percentileFields = [
        'Verbal_Percentile',
        'Quantitative_Percentile',
        'Nonverbal_Percentile',
        'Math_Percentile',
        'Reading_Percentile',
        'Creativity_Percentile',
        'Class_Grade_Percent'
    ];

    foreach ($percentileFields as $field) {
        if ($_POST[$field] < 0 || $_POST[$field] > 100) {
            $errors[] = "$field must be between 0 and 100.";
        }
    }

    // If no errors, save student
    if (empty($errors)) {
        $studentData = [
            $_POST['First_Name'],
            $_POST['Last_Name'],
            $_POST['Grade_Level'],
            $_POST['Verbal_Percentile'],
            $_POST['Quantitative_Percentile'],
            $_POST['Nonverbal_Percentile'],
            $_POST['Math_Percentile'],
            $_POST['Reading_Percentile'],
            $_POST['Creativity_Percentile'],
            $_POST['Class_Grade_Percent'],
            strtolower($_POST['Teacher_Referral']),
            strtolower($_POST['Work_Ethic'])
        ];

        saveStudent($filename, $studentData);

        header("Location: index.php");
        exit();
    }
}
?>
 
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add Student</title>
    <style>
        body {
            background-color: #FBE7A1;
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        form {
            background: #F7E7A9;
            padding: 20px;
            border: 2px solid #151B54;
            width: 400px;
        }
        label {
            font-weight: bold;
        }
        input, select {
            width: 100%;
            padding: 6px;
            margin-bottom: 12px;
        }
        button {
            background-color: #151B54;
            color: white;
            padding: 10px;
            border: none;
            width: 100%;
            cursor: pointer;
        }
        button:hover {
            background-color: #0d1240;
        }
    </style>
</head>

<body>
<nav style="margin-bottom: 20px;">
        <a href="index.php">Home</a> |
        <a href="add.php">Add Student</a> |
        <a href="report.php">Reports</a>
    </nav>

    <h1>Add New Student</h1>

    <form method="POST">

        <label>First Name</label>
        <input type="text" name="First_Name" required>

        <label>Last Name</label>
        <input type="text" name="Last_Name" required>

        <label>Grade Level</label>
        <input type="number" name="Grade_Level" min="1" max="12" required>

        <label>Verbal Percentile</label>
        <input type="number" name="Verbal_Percentile" min="0" max="100" required>

        <label>Quantitative Percentile</label>
        <input type="number" name="Quantitative_Percentile" min="0" max="100" required>

        <label>Nonverbal Percentile</label>
        <input type="number" name="Nonverbal_Percentile" min="0" max="100" required>

        <label>Math Percentile</label>
        <input type="number" name="Math_Percentile" min="0" max="100" required>

        <label>Reading Percentile</label>
        <input type="number" name="Reading_Percentile" min="0" max="100" required>

        <label>Creativity Percentile</label>
        <input type="number" name="Creativity_Percentile" min="0" max="100" required>

        <label>Class Grade Percent</label>
        <input type="number" name="Class_Grade_Percent" min="0" max="100" required>

        <label>Teacher Referral</label>
        <select name="Teacher_Referral" required>
            <option value="yes">Yes</option>
            <option value="no">No</option>
        </select>

        <label>Work Ethic</label>
        <select name="Work_Ethic" required>
            <option value="yes">Yes</option>
            <option value="no">No</option>
        </select>

        <button type="submit">Add Student</button>
    </form>

</body>
</html>