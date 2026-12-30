<?php
require_once "auth.php";
$student = require_student();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GCET Jammu - My Profile</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header class="dashboard-header">
        <div class="dashboard-logo">
            <img src="college-logo.webp" alt="GCET Logo">
            <div>
                <h2>GCET Jammu</h2>
                <p>Student Portal</p>
            </div>
        </div>

        <div class="student-top">
            <span id="topName"><?php echo e($student["name"] ?: "Not provided"); ?></span>
            <span id="topRoll"><?php echo e($student["roll"] ?: "Not provided"); ?></span>
        </div>
    </header>

    <div class="dashboard-container">
        <aside class="sidebar">
            <a href="dashboard.php">Dashboard</a>
            <a href="profile.php">My Profile</a>
            <a href="courses.php">My Courses</a>
            <a href="results.php">My Results</a>
            <a href="notice.php">Notice Board</a>
            <a href="logout.php">Logout</a>
        </aside>

        <main class="dashboard-main">
            <h1>My Profile</h1>
            <p>View your personal and academic information.</p>

            <div class="dashboard-section">
                <div class="personal-info">
                    <h3>Personal Information</h3>
                    <p><b>Name:</b> <span id="name"><?php echo e($student["name"] ?: "Not provided"); ?></span></p>
                    <p><b>Roll No:</b> <span id="personalRoll"><?php echo e($student["roll"] ?: "Not provided"); ?></span></p>
                    <p><b>Email:</b> <span id="email"><?php echo e($student["email"] ?: "Not provided"); ?></span></p>
                    <p><b>Phone:</b> Not Provided</p>
<p><b>Address:</b> Jammu, Jammu and Kashmir</p>

                </div>

                <div class="personal-info">
                    <h3>Academic Information</h3>
                    <p><b>Branch:</b> <span id="personalBranch"><?php echo e($student["branch"] ?: "Not provided"); ?></span></p>
                    <p><b>Semester:</b> <span id="personalSemester"><?php echo e($student["semester"] ?: "Not provided"); ?></span></p>
                    <p><b>College:</b> Government College of Engineering and Technology, Jammu</p>
                    <p><b>Session:</b> 2025-26</p>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
