<?php
$dataFile = __DIR__ . "/data/registrations.json";
$students = [];

if (file_exists($dataFile)) {
    $decoded = json_decode(file_get_contents($dataFile), true);
    if (is_array($decoded)) {
        $students = $decoded;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registered Students</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="page-wrapper">
        <div class="directory-card">
            <div class="directory-header">
                <div>
                    <span class="badge">Student Directory</span>
                    <h1>Registered Students (<?php echo count($students); ?>)</h1>
                </div>
                <a href="index.php" class="btn btn-primary">+ New Registration</a>
            </div>

            <?php if (count($students) === 0): ?>
                <div class="empty-state">
                    <p>No students have registered yet.</p>
                    <a href="index.php" class="btn btn-secondary">Go to Registration Form</a>
                </div>
            <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>USN</th>
                                <th>Full Name</th>
                                <th>Department</th>
                                <th>Semester</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Gender</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($students as $index => $student): ?>
                                <tr>
                                    <td><?php echo $index + 1; ?></td>
                                    <td><strong><?php echo htmlspecialchars($student["usn"]); ?></strong></td>
                                    <td><?php echo htmlspecialchars($student["full_name"]); ?></td>
                                    <td><?php echo htmlspecialchars($student["department"]); ?></td>
                                    <td><?php echo htmlspecialchars($student["semester"]); ?></td>
                                    <td><?php echo htmlspecialchars($student["email"]); ?></td>
                                    <td><?php echo htmlspecialchars($student["phone"]); ?></td>
                                    <td><?php echo htmlspecialchars($student["gender"]); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>