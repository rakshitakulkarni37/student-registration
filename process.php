<?php
// Helper function to safely escape output against XSS attacks
function escape_output($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// Redirect or show error if accessed directly without POST submission
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html');
    exit();
}

// Collect and trim POST inputs
$full_name = trim($_POST['full_name'] ?? '');
$email     = trim($_POST['email'] ?? '');
$phone     = trim($_POST['phone'] ?? '');
$gender    = trim($_POST['gender'] ?? '');
$dob       = trim($_POST['dob'] ?? '');
$course    = trim($_POST['course'] ?? '');
$address   = trim($_POST['address'] ?? '');

// Server-side validation
$errors = [];

if ($full_name === '') {
    $errors[] = 'Full Name is required.';
} elseif (mb_strlen($full_name) < 3) {
    $errors[] = 'Full Name must be at least 3 characters.';
}

if ($email === '') {
    $errors[] = 'Email Address is required.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Invalid Email Address format.';
}

$phone_digits = preg_replace('/[\s\-()]/', '', $phone);
$phone_digits = ltrim($phone_digits, '+');
if ($phone === '') {
    $errors[] = 'Phone Number is required.';
} elseif (!preg_match('/^\d{10,15}$/', $phone_digits)) {
    $errors[] = 'Phone Number must contain 10 to 15 digits.';
}

$allowed_genders = ['Male', 'Female', 'Other'];
if ($gender === '' || !in_array($gender, $allowed_genders, true)) {
    $errors[] = 'Please select a valid Gender.';
}

if ($dob === '') {
    $errors[] = 'Date of Birth is required.';
} else {
    $dob_time = strtotime($dob);
    if ($dob_time === false || $dob_time >= strtotime('today')) {
        $errors[] = 'Date of Birth must be a valid date in the past.';
    }
}

if ($course === '') {
    $errors[] = 'Course Selection is required.';
}

if ($address === '') {
    $errors[] = 'Residential Address is required.';
} elseif (mb_strlen($address) < 10) {
    $errors[] = 'Residential Address must be at least 10 characters.';
}

// Format Date of Birth nicely if valid
$formatted_dob = $dob;
if (!empty($dob) && strtotime($dob) !== false) {
    $formatted_dob = date('d M Y', strtotime($dob));
}

$submitted_at = date('d M Y, h:i A');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Summary - Student Online Registration System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="page-wrapper">
        <div class="container">
            <header class="form-header">
                <div class="header-badge">Academic Portal &bull; 2026</div>
                <h1>Registration Details</h1>
                <p>Server-side processed student application summary.</p>
            </header>

            <section class="card">
                <?php if (!empty($errors)): ?>
                    <div class="status-banner status-error">
                        <div class="status-icon">!</div>
                        <div>
                            <h2>Submission Failed</h2>
                            <p>Please correct the following validation errors:</p>
                        </div>
                    </div>

                    <ul class="error-list">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo escape_output($error); ?></li>
                        <?php endforeach; ?>
                    </ul>

                    <div class="form-actions">
                        <a href="index.html" class="btn btn-primary">Go Back to Registration Form</a>
                    </div>
                <?php else: ?>
                    <div class="status-banner status-success">
                        <div class="status-icon">&#10003;</div>
                        <div>
                            <h2>Registration Successful</h2>
                            <p>Submitted on <?php echo escape_output($submitted_at); ?></p>
                        </div>
                    </div>

                    <table class="details-table">
                        <tbody>
                            <tr>
                                <th>Full Name</th>
                                <td><?php echo escape_output($full_name); ?></td>
                            </tr>
                            <tr>
                                <th>Email Address</th>
                                <td><?php echo escape_output($email); ?></td>
                            </tr>
                            <tr>
                                <th>Phone Number</th>
                                <td><?php echo escape_output($phone); ?></td>
                            </tr>
                            <tr>
                                <th>Gender</th>
                                <td><?php echo escape_output($gender); ?></td>
                            </tr>
                            <tr>
                                <th>Date of Birth</th>
                                <td><?php echo escape_output($formatted_dob); ?></td>
                            </tr>
                            <tr>
                                <th>Selected Course</th>
                                <td><?php echo escape_output($course); ?></td>
                            </tr>
                            <tr>
                                <th>Residential Address</th>
                                <td><?php echo nl2br(escape_output($address)); ?></td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="form-actions">
                        <a href="index.html" class="btn btn-primary">Register Another Student</a>
                    </div>
                <?php endif; ?>
            </section>

            <footer class="page-footer">
                <p>Web Technology Lab Assignment &bull; Student Registration System</p>
            </footer>
        </div>
    </main>
</body>
</html>
