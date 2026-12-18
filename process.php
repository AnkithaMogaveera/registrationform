<?php

include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = clean($_POST['name'] ?? '');
    $email = clean($_POST['email'] ?? '');
    $phone = clean($_POST['phone'] ?? '');
    $dob = clean($_POST['dob'] ?? '');
    $gender = clean($_POST['gender'] ?? '');
    $course = clean($_POST['course'] ?? '');
    $address = clean($_POST['address'] ?? '');

    if (
        $name == '' ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        !preg_match('/^[0-9]{10}$/', $phone) ||
        $dob == '' ||
        $gender == '' ||
        $course == '' ||
        $address == ''
    ) {
        die("Invalid information. Please go back and check your form.");
    }
} else {
    die("Please submit the registration form first.");
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Registration Successful</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Registration Successful!</h1>
    <p>Your application has been submitted successfully.</p>
    <hr>
    <h3>Submitted Details</h3>

    <p><b>Full Name:</b> <?php echo $name; ?></p>
    <p><b>Email:</b> <?php echo $email; ?></p>
    <p><b>Phone:</b> <?php echo $phone; ?></p>
    <p><b>Date of Birth:</b> <?php echo $dob; ?></p>
    <p><b>Gender:</b> <?php echo $gender; ?></p>
    <p><b>Course:</b> <?php echo $course; ?></p>
    <p><b>Address:</b> <?php echo $address; ?></p>

    <button onclick="window.location.href='index.html'">Back to Registration</button>
</div>
</body>
</html>
