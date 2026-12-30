<?php
require_once "db.php";

$status = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $f = [];
    foreach (["fullname","email","subject","message"] as $k) {
        $v = $_POST[$k] ?? "";
        $f[$k] = is_string($v) ? trim($v) : "";
    }
    if (in_array("", $f, true) || !filter_var($f["email"], FILTER_VALIDATE_EMAIL)) {
        $status = "Please fill all fields with a valid email.";
    } elseif (mb_strlen($f["fullname"]) > 100 || mb_strlen($f["email"]) > 150 || mb_strlen($f["subject"]) > 200 || mb_strlen($f["message"]) > 5000) {
        $status = "One of the fields is too long.";
    } else {
        $stmt = $conn->prepare("INSERT INTO contact_messages (fullname, email, subject, message) VALUES (?,?,?,?)");
        $stmt->bind_param("ssss", ...array_values($f));
        $stmt->execute();
        $status = "Your message has been sent successfully!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - GCET Jammu</title>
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
        <h2 class="page-title">Contact Us</h2>

        <div class="contact-container">

            <div class="contact-info">
                <h3>Get in Touch</h3>
                <p><strong>Address:</strong><br>
                Govt. College of Engineering and Technology,<br>
                Chak Bhalwal, Jammu, J&K - 181122</p>

                <p><strong>Phone:</strong><br>+91-191-2623087</p>
                <p><strong>Email:</strong><br>info@gcetjammu.org.in</p>
                <p><strong>Working Hours:</strong><br>
                Monday - Friday: 9:00 AM - 4:00 PM</p>
            </div>

            <div class="contact-form-area">
                <h3>Send us a Message</h3>
                <p role="status"><?php echo htmlspecialchars($status); ?></p>

                <form action="contact.php" method="POST">

                    <div class="form-group">
                        <label>Your Name</label>
                        <input type="text" name="fullname" required>
                    </div>

                    <div class="form-group">
                        <label>Your Email</label>
                        <input type="email" name="email" required>
                    </div>

                    <div class="form-group">
                        <label>Subject</label>
                        <input type="text" name="subject" required>
                    </div>

                    <div class="form-group">
                        <label>Message</label>
                        <textarea name="message" rows="5" required></textarea>
                    </div>

                    <button type="submit" class="submit-btn">Send Message</button>

                </form>
            </div>
        </div>
    </main>

</body>
</html>
