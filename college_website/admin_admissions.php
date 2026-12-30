<?php

require_once 'auth.php';
require_admin();
require_once 'db.php';

$sql = "SELECT * FROM admissions ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin - Student Admissions</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background: #f4f4f4;
        }

        h2 {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 12px;
            text-align: left;
        }

        th {
            background: #263b5e;
            color: white;
        }

        tr:nth-child(even) {
            background: #eee;
        }

        a {
            text-decoration: none;
            margin: 3px;
        }

        .delete {
            color: red;
        }

        .edit {
            color: blue;
        }
    </style>

</head>

<body>

<h2>Student Admission Records</h2>
<p style="text-align:center;">
    <a href="admission.html">Add New Admission</a> | <a href="index.html">Home</a> | <a href="logout.php">Logout</a>
</p>

<table>

    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Roll Number</th>
        <th>DOB</th>
        <th>Email</th>
        <th>Mobile</th>
        <th>Course</th>
        <th>Gender</th>
        <th>Address</th>
        <th>Action</th>
    </tr>

    <?php

    if ($result && mysqli_num_rows($result) > 0) {

        while ($row = mysqli_fetch_assoc($result)) {

            $id = (int)$row['id'];

    ?>

    <tr>

        <td><?php echo $id; ?></td>
        <td><?php echo htmlspecialchars($row['student_name']); ?></td>
        <td><?php echo htmlspecialchars($row['roll_number']); ?></td>
        <td><?php echo e($row['dob']); ?></td>
        <td><?php echo htmlspecialchars($row['email']); ?></td>
        <td><?php echo htmlspecialchars($row['mobile']); ?></td>
        <td><?php echo htmlspecialchars($row['course']); ?></td>
        <td><?php echo htmlspecialchars($row['gender']); ?></td>
        <td><?php echo e($row['address']); ?></td>

        <td>
            <a class="edit" href="edit_admission.php?id=<?php echo $id; ?>">Edit</a>
            |
            <form method="POST" action="delete_admission.php" style="display:inline"
                  onsubmit="return confirm('Delete student ID <?php echo $id; ?>?');">
                <input type="hidden" name="csrf" value="<?php echo csrf_token(); ?>">
                <input type="hidden" name="id" value="<?php echo $id; ?>">
                <button type="submit" class="delete">Delete</button>
            </form>
        </td>

    </tr>

    <?php
        }

    } else {

        echo "<tr><td colspan='10'>No student records found.</td></tr>";

    }

    mysqli_close($conn);

    ?>

</table>

</body>
</html>
