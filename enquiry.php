<?php
/**
 * Arba Minch Tourism Management System - Enquiry Page
 */
include_once('includes/config.php');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$msg = "";
$error = "";

if(isset($_POST['submit'])) {
    $fname = mysqli_real_escape_string($conn, $_POST['fname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $mobile = mysqli_real_escape_string($conn, $_POST['mobile']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    $sql = "INSERT INTO tblenquiry(FullName, EmailId, MobileNumber, Subject, Description) 
            VALUES('$fname', '$email', '$mobile', '$subject', '$description')";
    
    if(mysqli_query($conn, $sql)) {
        $msg = "Enquiry successfully submitted. Our team will contact you soon.";
    } else {
        $error = "Something went wrong. Please try again.";
    }
}
?>
<!DOCTYPE HTML>
<html>
<head>
    <title>TMS | Enquiry</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<?php include_once('includes/header.php'); ?>

<div class="container">
    <div class="enquiry-container">
        <h2 class="enquiry-header">Send us an Enquiry</h2>
        <p class="enquiry-subtext">Have questions about Nechisar Park or Lake Chamo tours? Fill out the form below.</p>

        <?php if($msg) { ?>
            <div class="success-msg"><strong>SUCCESS:</strong> <?php echo htmlentities($msg); ?></div>
        <?php } ?>
        
        <?php if($error) { ?>
            <div class="error-msg"><strong>ERROR:</strong> <?php echo htmlentities($error); ?></div>
        <?php } ?>

        <form name="enquiry" method="post">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="fname" placeholder="Enter your full name" required>
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="Enter your email" required>
            </div>

            <div class="form-group">
                <label>Mobile Number</label>
                <input type="text" name="mobile" maxlength="10" placeholder="e.g. 0912345678" required>
            </div>

            <div class="form-group">
                <label>Subject</label>
                <input type="text" name="subject" placeholder="What is this regarding?" required>
            </div>

            <div class="form-group">
                <label>Description / Questions</label>
                <textarea name="description" rows="5" placeholder="Tell us more about your travel plans..." required></textarea>
            </div>

            <button type="submit" name="submit" class="btn-submit">Submit Enquiry</button>
        </form>
    </div>
</div>

<?php include_once('includes/footer.php'); ?>

</body>
</html>