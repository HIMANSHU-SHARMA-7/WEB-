<?php
require_once "auth.php";
$student = require_student();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>GCET Jammu - Student Dashboard</title>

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
            <span>🔔</span>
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

            <h1>Welcome, <?php echo e($student["name"]); ?>!</h1>

            <p>
                Roll No: <span id="roll"><?php echo e($student["roll"] ?: "Not provided"); ?></span> |
                Branch: <span id="branch"><?php echo e($student["branch"] ?: "Not provided"); ?></span> |
                Semester: <span id="semester"><?php echo e($student["semester"] ?: "Not provided"); ?></span>
            </p>

     
<div class="dashboard-cards">

    <div class="dashboard-card">
        <h4>Total Courses</h4>
        <h2>6</h2>
    </div>

    <div class="dashboard-card">
        <h4>Current Semester</h4>
        <h2><?php echo e($student["semester"]); ?></h2>
    </div>

    <div class="dashboard-card">
        <h4>Result Status</h4>
        <h2>Pending</h2>
    </div>

    <div class="dashboard-card">
        <h4>Department</h4>
        <h2><?php echo e($student["branch"]); ?></h2>
    </div>

</div>


  
<div class="dashboard-section">

    <div class="personal-info">
        <h3>👤 Personal Information</h3>

        <p><b>Name:</b> <span id="name"><?php echo e($student["name"] ?: "Not provided"); ?></span></p>
        <p><b>Roll No:</b> <span id="personalRoll"><?php echo e($student["roll"] ?: "Not provided"); ?></span></p>
        <p><b>Branch:</b> <span id="personalBranch"><?php echo e($student["branch"] ?: "Not provided"); ?></span></p>
        <p><b>Semester:</b> <span id="personalSemester"><?php echo e($student["semester"] ?: "Not provided"); ?></span></p>
        <p><b>Email:</b> <span id="email"><?php echo e($student["email"] ?: "Not provided"); ?></span></p>
    </div>

    <div class="recent-notices">
        <h3>🔔 Recent Notices</h3>
        <p>• Academic Schedule Updates</p>
        <p>• Examination Notifications</p>
        <p>• CSE Department Announcements</p>
        <p>• Attendance Guidelines</p>
    </div>

</div>


            <br>


        </main>

    </div>

</body>

</html>
