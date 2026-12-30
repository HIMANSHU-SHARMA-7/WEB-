<?php
require_once "auth.php";
require_admin();
require_once "db.php";

$msg = ""; $error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    check_csrf();
    $roll = trim(post("roll")); $pass = post("password");
    $error = password_error($pass);
    if (!$error && post("action") === "create") {
        $name = trim(post("name")); $email = trim(post("email")); $phone = trim(post("phone"));
        $branch = post("branch"); $sem = (int)post("semester");
        if ($roll === "" || $name === "" || !in_array($branch, BRANCHES, true) || $sem < 1 || $sem > 8) $error = "सभी ज़रूरी जानकारी सही भरें।";
        elseif (query("SELECT id FROM students WHERE roll_no=?", $roll)) $error = "इस roll number का account पहले से है।";
        else {
            query("INSERT INTO students (roll_no,name,email,phone,branch,semester,password,must_change) VALUES (?,?,?,?,?,?,?,1)",
                $roll, $name, $email, $phone, $branch, $sem, password_hash($pass, PASSWORD_DEFAULT));
            $msg = "Account बन गया।";
        }
    } elseif (!$error && post("action") === "reset") {
        if (!query("SELECT id FROM students WHERE roll_no=?", $roll)) $error = "Student नहीं मिला।";
        else { query("UPDATE students SET password=?, must_change=1 WHERE roll_no=?", password_hash($pass, PASSWORD_DEFAULT), $roll); $msg = "Password reset हो गया।"; }
    }
    if ($msg) $msg .= " Student को दें: Roll No = $roll, Password = $pass";
}

// "Create login" on the admissions page pre-fills this form
$a = query("SELECT * FROM admissions WHERE id=?", (int)($_GET["from"] ?? 0))[0] ?? [];
$map = ['cse'=>'CSE','ece'=>'ECE','me'=>'ME','civil'=>'CIVIL','ee'=>'EE'];
$suggest = "Gcet@" . random_int(100000, 999999);

page_top("Student Accounts", ADMIN_LINKS);
?>
<p style="color:green"><b><?php echo e($msg); ?></b></p><p style="color:red"><?php echo e($error); ?></p>
<h3>नया account</h3>
<form class="form-container" method="POST" action="admin_students.php"><?php echo csrf_field(); ?>
    <input type="hidden" name="action" value="create">
    <div class="form-group"><label>Roll Number</label><input name="roll" maxlength="20" required value="<?php echo e($a['roll_number'] ?? ''); ?>"></div>
    <div class="form-group"><label>Name</label><input name="name" maxlength="100" required value="<?php echo e($a['student_name'] ?? ''); ?>"></div>
    <div class="form-group"><label>Email</label><input type="email" name="email" value="<?php echo e($a['email'] ?? ''); ?>"></div>
    <div class="form-group"><label>Mobile</label><input name="phone" maxlength="10" value="<?php echo e($a['mobile'] ?? ''); ?>"></div>
    <div class="form-group"><label>Branch</label><select name="branch">
        <?php foreach (BRANCHES as $b): ?><option <?php if (($map[$a['course'] ?? ''] ?? '') === $b) echo 'selected'; ?>><?php echo $b; ?></option><?php endforeach; ?></select></div>
    <div class="form-group"><label>Semester</label><input type="number" name="semester" min="1" max="8" value="1" required></div>
    <div class="form-group"><label>Temporary password (आप बदल सकते हैं)</label><input name="password" minlength="8" required value="<?php echo $suggest; ?>"></div>
    <button class="submit-btn">Create Account</button>
</form>

<h3>सभी students</h3>
<table class="result-table"><tr><th>Roll</th><th>Name</th><th>Branch</th><th>Sem</th><th>नया temporary password</th></tr>
<?php foreach (query("SELECT * FROM students ORDER BY roll_no") as $s): ?>
<tr><td><?php echo e($s['roll_no']); ?></td><td><?php echo e($s['name']); ?></td><td><?php echo e($s['branch']); ?></td><td><?php echo (int)$s['semester']; ?></td>
<td><form method="POST" action="admin_students.php"><?php echo csrf_field(); ?><input type="hidden" name="action" value="reset"><input type="hidden" name="roll" value="<?php echo e($s['roll_no']); ?>">
<input name="password" minlength="8" placeholder="नया password" required><button class="view-btn">Reset</button></form></td></tr>
<?php endforeach; ?>
</table>
<?php page_end(); ?>
