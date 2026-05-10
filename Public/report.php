<?php
require_once '../Lib/functions.php';

$students = loadStudents("../Data/Students.csv");

$nameFilter   = $_GET['name']   ?? '';
$gradeFilter  = $_GET['grade']  ?? '';
$statusFilter = $_GET['status'] ?? '';

function matchesFilters($student, $nameFilter, $gradeFilter, $statusFilter) {
    $points = calculatePoints($student);
    $status = getStatus($points);

    if ($nameFilter !== '' && stripos($student['First_Name'] . ' ' . $student['Last_Name'], $nameFilter) === false) {
        return false;
    }

    if ($gradeFilter !== '' && $student['Grade_Level'] != $gradeFilter) {
        return false;
    }

    if ($statusFilter !== '' && $status != $statusFilter) {
        return false;
    }

    return true;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reports</title>
    <style>
        body { background-color: #FBE7A1; font-family: Arial; margin: 20px; }
        table, th, td { border: 1px solid #151B54; border-collapse: collapse; }
        th, td { padding: 8px; text-align: center; }
        th { background-color: #F7E7A9; }
        .gifted { background-color: #AAF0D1; }
        .not-gifted { background-color: #FF4040; }
        .mismatch { background-color: #ECC5C0; }
        form { margin-bottom: 20px; }
    </style>
</head>

<body>
    <nav style="margin-bottom: 20px;">
        <a href="index.php">Home</a> |
        <a href="add.php">Add Student</a> |
        <a href="report.php">Reports</a>
    </nav>


    <h1>Reports</h1>

    <form method="GET">
        <label>Student Name:</label>
        <input type="text" name="name" value="<?= htmlspecialchars($nameFilter) ?>">

        <label>Grade Level:</label>
        <input type="number" name="grade" min="1" max="12" value="<?= htmlspecialchars($gradeFilter) ?>">

        <label>Status:</label>
        <select name="status">
            <option value="">-- Any --</option>
            <option value="Gifted" <?= $statusFilter=="Gifted" ? "selected" : "" ?>>Gifted</option>
            <option value="Needs Review" <?= $statusFilter=="Needs Review" ? "selected" : "" ?>>Needs Review</option>
            <option value="Not Gifted" <?= $statusFilter=="Not Gifted" ? "selected" : "" ?>>Not Gifted</option>
        </select>

        <button type="submit">Filter</button>
    </form>

<table>
    <tr>
        <th>Name</th>
        <th>Grade</th>
        <th>Total Points</th>
        <th>Status</th>
    </tr>

    <?php foreach ($students as $student): ?>
        <?php if (matchesFilters($student, $nameFilter, $gradeFilter, $statusFilter)): ?>

            <?php
                $name = $student['First_Name'] . ' ' . $student['Last_Name'];
                $grade = $student['Grade_Level'];
                $points = calculatePoints($student);
                $status = getStatus($points);

                if ($status === "Gifted") {
                    $rowClass = "gifted";
                } elseif ($status === "Needs Review") {
                    $rowClass = "mismatch";
                } else {
                    $rowClass = "not-gifted";
                }
            ?>

            <tr class="<?= $rowClass ?>">
                <td><?= $name ?></td>
                <td><?= $grade ?></td>
                <td><?= $points ?></td>
                <td><?= $status ?></td>
            </tr>

        <?php endif; ?>
    <?php endforeach; ?>
</table>

</body>
</html>