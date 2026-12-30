<?php
require_once "auth.php";
require_once "db.php";

if (isset($_SESSION["student"])) { header("Location: dashboard.php"); exit; }

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    check_csrf();
    $roll = trim((string)($_POST["roll_no"] ?? ""));
    $stmt = $conn->prepare("SELECT * FROM students WHERE roll_no = ?");
    $stmt->bind_param("s", $roll);
    $stmt->execute();
    $s = $stmt->get_result()->fetch_assoc();

    if ($s && password_verify((string)($_POST["password"] ?? ""), $s["password"])) {
        session_regenerate_id(true);
        $_SESSION["student"] = ["roll"=>$s["roll_no"], "name"=>$s["name"], "email"=>$s["email"], "branch"=>$s["branch"], "semester"=>$s["semester"]];
        header("Location: dashboard.php");
        exit;
    }
    $error = "Invalid roll number or password.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login - GCET Jammu</title>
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
    <div class="login-box">
        <h2>Student Login</h2>
        <form method="POST" action="login.php">
            <input type="hidden" name="csrf" value="<?php echo csrf_token(); ?>">
            <input type="text" name="roll_no" placeholder="Enter Roll Number" required>
            <input type="password" name="password" placeholder="Enter Password" required>
            <button type="submit">Login</button>
        </form>
        <p style="color:red;"><?php echo e($error); ?></p>
    </div>

</body>
</html>
