<?php
require_once "db.php";
require_once "admission_lib.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") { header("Location: admission.html"); exit; }

$d = read_admission();
$error = admission_error($d);
if (!$error) {
    try {
        $stmt = $conn->prepare("INSERT INTO admissions (student_name, roll_number, dob, email, mobile, course, address, gender) VALUES (?,?,?,?,?,?,?,?)");
        $stmt->bind_param("ssssssss", ...array_values($d));
        $stmt->execute();
    } catch (mysqli_sql_exception $ex) {
        $error = $ex->getCode() === 1062 ? "An application with this roll number already exists." : "Could not save the application. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admission - GCET Jammu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="college-header">
        <img src="college-logo.webp" alt="GCET Jammu Logo" class="logo">
        <div class="title-container">
            <h1>Govt. College of Engineering and Technology, Jammu</h1>
            <p>(Autonomous College)</p>
        </div>
    </header>
    <nav class="navbar">
        <a href="index.html">Home</a>
        <a href="about.html">About</a>
        <a href="faculty.html">Faculty</a>
        <a href="gallery.html">Gallery</a>
        <a href="admission.html">Admission</a>
        <a href="contact.php">Contact</a>
        <a href="login.php">Student Login</a>
        <a href="admin_login.php">Admin</a>
    </nav>
    <main class="main-content">
        <h2 class="page-title"><?php echo htmlspecialchars($error ?: "Admission submitted successfully!"); ?></h2>
        <p style="text-align:center;"><a href="admission.html">Back to the admission form</a></p>
    </main>

</body>
</html>
