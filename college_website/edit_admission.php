<?php
require_once "auth.php";
require_admin();
require_once "db.php";
require_once "admission_lib.php";

$id = (int)($_POST["id"] ?? $_GET["id"] ?? 0);
$stmt = $conn->prepare("SELECT * FROM admissions WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$s = $stmt->get_result()->fetch_assoc();
if (!$s) { http_response_code(404); exit("Student record not found."); }

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    check_csrf();
    $d = read_admission();
    $s = array_merge($s, $d);
    $error = admission_error($d);
    if (!$error) {
        try {
            $stmt = $conn->prepare("UPDATE admissions SET student_name=?, roll_number=?, dob=?, email=?, mobile=?, course=?, address=?, gender=? WHERE id=?");
            $stmt->bind_param("ssssssssi", ...[...array_values($d), $id]);
            $stmt->execute();
            header("Location: admin_admissions.php");
            exit;
        } catch (mysqli_sql_exception $ex) {
            $error = $ex->getCode() === 1062 ? "Another record already uses this roll number." : "Error updating record.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Admission - GCET Jammu</title>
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
        <h2 class="page-title">Edit Student Details</h2>
        <p style="color:red;text-align:center;"><?php echo e($error); ?></p>
        <form class="form-container" method="POST" action="edit_admission.php">
            <input type="hidden" name="csrf" value="<?php echo csrf_token(); ?>">
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <?php foreach (['student_name'=>['Name','text'], 'roll_number'=>['Roll Number','text'], 'dob'=>['Date of Birth','date'], 'email'=>['Email','email'], 'mobile'=>['Mobile','tel']] as $k=>[$label,$type]): ?>
            <div class="form-group"><label><?php echo $label; ?></label>
                <input type="<?php echo $type; ?>" name="<?php echo $k; ?>" value="<?php echo e($s[$k]); ?>" required></div>
            <?php endforeach; ?>
            <?php foreach (['course'=>['Course',COURSES], 'gender'=>['Gender',GENDERS]] as $k=>[$label,$options]): ?>
            <div class="form-group"><label><?php echo $label; ?></label>
                <select name="<?php echo $k; ?>" required>
                <?php foreach ($options as $v=>$t): ?>
                    <option value="<?php echo $v; ?>" <?php if ($s[$k] === $v) echo 'selected'; ?>><?php echo e($t); ?></option>
                <?php endforeach; ?>
                </select></div>
            <?php endforeach; ?>
            <div class="form-group"><label>Address</label>
                <textarea name="address" rows="4" required><?php echo e($s['address']); ?></textarea></div>
            <button type="submit" class="submit-btn">Update Record</button>
            <a href="admin_admissions.php">Cancel</a>
        </form>
    </main>

</body>
</html>
