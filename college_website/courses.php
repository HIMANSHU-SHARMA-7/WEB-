<?php
require_once "auth.php";
$student = require_student();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GCET Jammu - My Courses</title>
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
            <h1>My Courses</h1>
            <p>View your enrolled courses for the current semester.</p>

            <div class="dashboard-section">
                <div class="personal-info">
                    <h3>Course Details</h3>
                    <p><b>Branch:</b> <span id="personalBranch"><?php echo e($student["branch"] ?: "Not provided"); ?></span></p>
                    <p><b>Semester:</b> <span id="personalSemester"><?php echo e($student["semester"] ?: "Not provided"); ?></span></p>
                </div>
            </div>

            <div class="dashboard-section">
                <div class="personal-info">
                    <h3>My Course Details</h3>

                    <table class="courses-table">
                        <thead>
                            <tr>
                                <th>S.No.</th>
                                <th>Course Name</th>
                                <th>Course Code</th>
                                <th>Credits</th>
                            </tr>
                        </thead>
                   
<tbody>
    <tr><td>1</td><td>Engineering Mathematics</td><td>—</td><td>—</td></tr>
    <tr><td>2</td><td>Applied Engineering Physics</td><td>—</td><td>—</td></tr>
    <tr><td>3</td><td>Programming in C</td><td>—</td><td>—</td></tr>
    <tr><td>4</td><td>Basic Electronics Engineering</td><td>—</td><td>—</td></tr>
    <tr><td>5</td><td>Engineering Drawing</td><td>—</td><td>—</td></tr>
    <tr><td>6</td><td>Universal Human Values</td><td>—</td><td>—</td></tr>
</tbody>

                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
