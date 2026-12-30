<?php
require_once "auth.php";
$student = require_student();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GCET Jammu - Notice Board</title>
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
            <h1>Notice Board</h1>
            <p>Latest announcements and updates from the college.</p>

        
<div class="recent-notices">
    <h3>Important Notices</h3>

    <p><b>Academic Notice</b></p>
    <p>Students are advised to attend all classes regularly and follow the academic schedule.</p>
    <hr>

    <p><b>Examination Notice</b></p>
    <p>Students should check the official college website for examination schedules and updates.</p>
    <hr>

    <p><b>Attendance Notice</b></p>
    <p>All students are advised to maintain the required attendance as per college rules.</p>
    <hr>

    <p><b>Department Notice</b></p>
    <p>CSE students should regularly check department announcements for practicals and academic activities.</p>
    <hr>

    <p><b>Important Information</b></p>
    <p>For official updates, refer to the college notice board and official website.</p>
</div>

        </main>
    </div>
</body>
</html>
