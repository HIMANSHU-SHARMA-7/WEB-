<?php
require_once "auth.php";
require_admin();
require_once "db.php";

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    check_csrf();
    $b = post("branch"); $sem = (int)post("semester"); $name = trim(post("name")); $code = trim(post("code"));
    if (!in_array($b, BRANCHES, true) || $sem < 1 || $sem > 8 || $name === "") $error = "सही जानकारी भरें।";
    else query("INSERT IGNORE INTO courses (branch,semester,code,name) VALUES (?,?,?,?)", $b, $sem, $code, $name);
}
page_top("Courses", ADMIN_LINKS);
?>
<p style="color:red"><?php echo e($error); ?></p>
<form class="form-container" method="POST"><?php echo csrf_field(); ?>
    <div class="form-group"><label>Branch</label><select name="branch"><?php foreach (BRANCHES as $b) echo "<option>$b</option>"; ?></select></div>
    <div class="form-group"><label>Semester</label><input type="number" name="semester" min="1" max="8" required></div>
    <div class="form-group"><label>Course Code</label><input name="code" maxlength="20"></div>
    <div class="form-group"><label>Course Name</label><input name="name" maxlength="100" required></div>
    <button class="submit-btn">Add Course</button>
</form>
<table class="courses-table"><tr><th>Branch</th><th>Sem</th><th>Code</th><th>Course</th></tr>
<?php foreach (query("SELECT * FROM courses ORDER BY branch, semester, name") as $c): ?>
<tr><td><?php echo e($c['branch']); ?></td><td><?php echo (int)$c['semester']; ?></td><td><?php echo e($c['code']); ?></td><td><?php echo e($c['name']); ?></td></tr>
<?php endforeach; ?>
</table>
<?php page_end(); ?>
