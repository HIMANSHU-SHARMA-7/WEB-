<?php
require_once "auth.php";
require_once "db.php";

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    check_csrf();
    $user = trim((string)($_POST["username"] ?? ""));
    $stmt = $conn->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $a = $stmt->get_result()->fetch_assoc();
    if ($a && password_verify((string)($_POST["password"] ?? ""), $a["password"])) {
        session_regenerate_id(true);
        $_SESSION["admin"] = $a["username"];
        header("Location: admin_admissions.php");
        exit;
    }
    $error = "Invalid username or password.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - GCET Jammu</title>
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
        <h2>Admin Login</h2>
        <form method="POST" action="admin_login.php">
            <input type="hidden" name="csrf" value="<?php echo csrf_token(); ?>">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
        <p style="color:red;"><?php echo e($error); ?></p>
    </div>

</body>
</html>
