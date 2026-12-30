<?php
require_once "auth.php";
$student = require_student();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GCET Jammu - My Results</title>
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
            <h1>My Results</h1>
            <p>View your semester examination results.</p>

            <div class="dashboard-section">
                <div class="personal-info">
                    <h3>Result Summary</h3>
                    <p><b>Student Name:</b> <span id="name"><?php echo e($student["name"] ?: "Not provided"); ?></span></p>
                    <p><b>Roll No:</b> <span id="personalRoll"><?php echo e($student["roll"] ?: "Not provided"); ?></span></p>
                    <p><b>Branch:</b> <span id="personalBranch"><?php echo e($student["branch"] ?: "Not provided"); ?></span></p>
                    <p><b>Semester:</b> <span id="personalSemester"><?php echo e($student["semester"] ?: "Not provided"); ?></span></p>
                </div>
            </div>

            <div class="personal-info">
                <h3>Examination Results</h3>

                <table class="result-table">
                    <thead>
                        <tr>
                            <th>S.No.</th>
                            <th>Semester</th>
                            <th>Exam Type</th>
                            <th>Percentage</th>
                            <th>CGPA</th>
                            <th>Status</th>
                            <th>View</th>
                        </tr>
                    </thead>
              
<tbody>
    <tr>
        <td>1</td>
        <td>1st Semester</td>
        <td>Regular</td>
        <td>Not Declared</td>
        <td>—</td>
        <td><span>Pending</span></td>
        <td>—</td>
    </tr>
</tbody>

                </table>
            </div>
        </main>
    </div>

</body>
</html>
