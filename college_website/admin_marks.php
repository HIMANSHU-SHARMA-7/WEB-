<?php
require_once "auth.php";
require_admin();
require_once "db.php";

$msg = ""; $error = "";
$roll = trim((string)($_REQUEST["roll"] ?? ""));
$s = $roll === "" ? null : (query("SELECT * FROM students WHERE roll_no=?", $roll)[0] ?? null);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    check_csrf();
    $c = $s ? (query("SELECT id FROM courses WHERE id=? AND branch=?", (int)post("course"), $s["branch"])[0] ?? null) : null;
    $in = filter_var(post("internal"), FILTER_VALIDATE_INT, ['options'=>['min_range'=>0,'max_range'=>40]]);
    $ex = filter_var(post("external"), FILTER_VALIDATE_INT, ['options'=>['min_range'=>0,'max_range'=>60]]);
    if (!$c || $in === false || $ex === false) $error = "Course चुनें; internal 0-40 और external 0-60 होना चाहिए।";
    else {
        query("INSERT INTO marks (student_id,course_id,internal,external) VALUES (?,?,?,?) ON DUPLICATE KEY UPDATE internal=VALUES(internal), external=VALUES(external)", $s["id"], $c["id"], $in, $ex);
        $msg = "Marks save हो गए।";
    }
}
page_top("Marks", ADMIN_LINKS);
?>
<form method="GET"><input name="roll" placeholder="Roll Number" value="<?php echo e($roll); ?>" required><button class="view-btn">Search</button></form>
<?php if ($roll !== "" && !$s) echo "<p>Student नहीं मिला।</p>"; ?>
<?php if ($s): ?>
<h3><?php echo e($s['name'] . " (" . $s['branch'] . ")"); ?></h3>
<p style="color:green"><?php echo e($msg); ?></p><p style="color:red"><?php echo e($error); ?></p>
<form class="form-container" method="POST"><?php echo csrf_field(); ?>
    <input type="hidden" name="roll" value="<?php echo e($roll); ?>">
    <div class="form-group"><label>Course</label><select name="course">
    <?php foreach (query("SELECT * FROM courses WHERE branch=? ORDER BY semester,name", $s['branch']) as $c) echo '<option value="' . (int)$c['id'] . '">Sem ' . (int)$c['semester'] . ' - ' . e($c['name']) . '</option>'; ?>
    </select></div>
    <div class="form-group"><label>Internal (40 में से)</label><input type="number" name="internal" min="0" max="40" required></div>
    <div class="form-group"><label>External (60 में से)</label><input type="number" name="external" min="0" max="60" required></div>
    <button class="submit-btn">Save Marks</button>
</form>
<?php endif; page_end(); ?>
