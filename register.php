<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$fullName = trim($_POST["full_name"] ?? "");
$usn = strtoupper(trim($_POST["usn"] ?? ""));
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$department = trim($_POST["department"] ?? "");
$semester = trim($_POST["semester"] ?? "");
$gender = trim($_POST["gender"] ?? "");
$address = trim($_POST["address"] ?? "");

$errors = [];

if ($fullName === "") {
    $errors[] = "Full Name is required.";
}
if ($usn === "") {
    $errors[] = "Student ID / USN is required.";
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "A valid email address is required.";
}
if (!preg_match("/^[0-9]{10}$/", $phone)) {
    $errors[] = "Phone number must be 10 digits.";
}
if ($department === "") {
    $errors[] = "Department is required.";
}
if ($semester === "") {
    $errors[] = "Semester is required.";
}
if ($gender === "") {
    $errors[] = "Gender is required.";
}
if ($address === "") {
    $errors[] = "Address is required.";
}

$savedRecord = null;

if (count($errors) === 0) {
    $dataFile = __DIR__ . "/data/registrations.json";
    $records = [];

    if (file_exists($dataFile)) {
        $decoded = json_decode(file_get_contents($dataFile), true);
        if (is_array($decoded)) {
            $records = $decoded;
        }
    }

    $savedRecord = [
        "full_name" => $fullName,
        "usn" => $usn,
        "email" => $email,
        "phone" => $phone,
        "department" => $department,
        "semester" => $semester,
        "gender" => $gender,
        "address" => $address,
        "submitted_at" => date("Y-m-d H:i:s")
    ];

    $records[] = $savedRecord;
    file_put_contents($dataFile, json_encode($records, JSON_PRETTY_PRINT));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Status</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="page-wrapper">
        <div class="status-card">
            <?php if (count($errors) > 0): ?>
                <span class="badge badge-error">Submission Error</span>
                <h1>Please check your entries</h1>
                <ul class="error-list">
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
                <div class="form-actions">
                    <a href="index.php" class="btn btn-primary">Back to Form</a>
                </div>
            <?php else: ?>
                <span class="badge badge-success">Registration Confirmed</span>
                <h1>Welcome, <?php echo htmlspecialchars($savedRecord["full_name"]); ?></h1>
                <p class="muted-text">Your details have been saved successfully.</p>

                <div class="summary-grid">
                    <div><strong>Student ID / USN:</strong> <?php echo htmlspecialchars($savedRecord["usn"]); ?></div>
                    <div><strong>Email:</strong> <?php echo htmlspecialchars($savedRecord["email"]); ?></div>
                    <div><strong>Phone:</strong> <?php echo htmlspecialchars($savedRecord["phone"]); ?></div>
                    <div><strong>Department:</strong> <?php echo htmlspecialchars($savedRecord["department"]); ?></div>
                    <div><strong>Semester:</strong> <?php echo htmlspecialchars($savedRecord["semester"]); ?></div>
                    <div><strong>Gender:</strong> <?php echo htmlspecialchars($savedRecord["gender"]); ?></div>
                    <div class="full-span"><strong>Address:</strong> <?php echo htmlspecialchars($savedRecord["address"]); ?></div>
                    <div class="full-span"><strong>Submitted At:</strong> <?php echo htmlspecialchars($savedRecord["submitted_at"]); ?></div>
                </div>

                <div class="form-actions">
                    <a href="index.php" class="btn btn-secondary">Register Another</a>
                    <a href="student.php" class="btn btn-primary">View All Students</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>