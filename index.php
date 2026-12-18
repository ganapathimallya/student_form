<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration Portal</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="page-wrapper">
        <div class="split-card">
            <aside class="side-panel">
                <div>
                    <span class="badge">Academic Year 2026–27</span>
                    <h1>Student Registration</h1>
                    <p class="side-text">
                        Complete the form to enroll in the student directory. All fields marked with an asterisk are required.
                    </p>
                </div>
                <div class="side-footer">
                    <a href="student.php" class="side-link">View Registered Students &rarr;</a>
                </div>
            </aside>

            <section class="form-panel">
                <h2>Applicant Details</h2>
                <form id="registrationForm" action="register.php" method="POST" novalidate>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="full_name">Full Name *</label>
                            <input type="text" id="full_name" name="full_name" placeholder="e.g. Ganapathi Mallya" required>
                        </div>
                        <div class="form-group">
                            <label for="usn">Student ID / USN *</label>
                            <input type="text" id="usn" name="usn" placeholder="e.g. 4MW24CS047" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email" placeholder="student@example.com" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone Number *</label>
                            <input type="tel" id="phone" name="phone" placeholder="10-digit mobile number" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="department">Department *</label>
                            <select id="department" name="department" required>
                                <option value="">Select Department</option>
                                <option value="Computer Science & Engineering">Computer Science &amp; Engineering</option>
                                <option value="Electronics & Communication">Electronics &amp; Communication</option>
                                <option value="Artificial Intelligence & Data Science">Artificial Intelligence &amp; Data Science</option>
                                <option value="Mechanical Engineering">Mechanical Engineering</option>
                                <option value="Civil Engineering">Civil Engineering</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="semester">Semester *</label>
                            <select id="semester" name="semester" required>
                                <option value="">Select Semester</option>
                                <option value="1st Semester">1st Semester</option>
                                <option value="2nd Semester">2nd Semester</option>
                                <option value="3rd Semester">3rd Semester</option>
                                <option value="4th Semester">4th Semester</option>
                                <option value="5th Semester">5th Semester</option>
                                <option value="6th Semester">6th Semester</option>
                                <option value="7th Semester">7th Semester</option>
                                <option value="8th Semester">8th Semester</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Gender *</label>
                        <div class="radio-group">
                            <label class="radio-pill">
                                <input type="radio" name="gender" value="Male" required>
                                <span>Male</span>
                            </label>
                            <label class="radio-pill">
                                <input type="radio" name="gender" value="Female">
                                <span>Female</span>
                            </label>
                            <label class="radio-pill">
                                <input type="radio" name="gender" value="Other">
                                <span>Other</span>
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="address">Address *</label>
                        <textarea id="address" name="address" rows="3" placeholder="Enter your residential address" required></textarea>
                    </div>

                    <p id="formError" class="error-banner"></p>

                    <div class="form-actions">
                        <button type="reset" class="btn btn-secondary">Clear</button>
                        <button type="submit" class="btn btn-primary">Submit Registration</button>
                    </div>
                </form>
            </section>
        </div>
    </div>

    <script src="assets/script.js"></script>
</body>
</html>