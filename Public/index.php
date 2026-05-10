<?php
require_once '../Lib/functions.php'; 

$students = loadStudents("../Data/Students.csv");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Gifted Student Evealuator</title>
    <style>
        body {
            background-color: #FBE7A1;
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        table, th, td {
            border: 1px solid #151B54; /* Night Blue */
            border-collapse: collapse;
        }
        th, td {
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #F7E7A9; /* Pale Gold */
        }
        .gifted {
            background-color: #AAF0D1;
        }
        .not-gifted{
            background-color: #FF4040;
        }
        .mismatch{
            background-color: #ECC5C0;
        }
    </style>
</head>

<body>
    <nav style="margin-bottom: 20px;">
        <a href="index.php">Home</a> |
        <a href="add.php">Add Student</a> |
        <a href="report.php">Reports</a>
    </nav>
    <h1>Gifted Student Evaluator</h1>
   
    <table>
        <tr>
            <th>Name</th>
            <th>Grade</th>
            <th>Total Points</th>
            <th>Gifted Status</th>
        </tr>
        <?php foreach ($students as $student): ?>
            <?php 
                $name = $student['First_Name'] . ' ' . $student['Last_Name'];
                $grade = (int)$student['Grade_Level'];
                $points = calculatePoints($student);

                if ($points >= 9) {
                    $status = "Gifted";
                    $rowClass = "gifted";
                } elseif ($points >= 6) {
                    $status = "Needs Review";
                    $rowClass = "mismatch";
                } else {
                    $status = "Not Gifted";
                    $rowClass = "not-gifted";
                }
            ?>
        <tr class="<?= $rowClass ?>">
            <td><?= $name ?></td>
            <td><?= $grade ?></td>
            <td><?= $points ?></td>
            <td><?= $status ?></td>
        </tr>
        <?php endforeach; ?>
</table>
</body>
</html>
