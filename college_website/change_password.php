<?php
require_once "auth.php";
$s = require_student(true);
$error = ""; $done = false;
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    check_csrf();
    $new = post("new");
    if (!password_verify(post("current"), $s["password"])) $error = "मौजूदा पासवर्ड गलत है।";
    elseif (password_error($new)) $error = password_error($new);
    elseif ($new !== post("confirm")) $error = "दोनों नए पासवर्ड एक जैसे नहीं हैं।";
    elseif ($new === post("current")) $error = "नया पासवर्ड पुराने से अलग रखें।";
    else {
        query("UPDATE students SET password=?, must_change=0 WHERE id=?", password_hash($new, PASSWORD_DEFAULT), $s["id"]);
        session_regenerate_id(true);
        $done = true;
    }
}
page_top("Change Password", $s["must_change"] && !$done ? ['logout.php'=>'Logout'] : STUDENT_LINKS);
if ($done) echo '<p style="color:green">पासवर्ड बदल गया। <a href="dashboard.php">Dashboard पर जाएँ</a></p>';
else { ?>
<?php if ($s["must_change"]): ?><p>पहली बार लॉगिन है, अपना नया पासवर्ड बनाइए।</p><?php endif; ?>
<p style="color:red"><?php echo e($error); ?></p>
<form class="form-container" method="POST"><?php echo csrf_field(); ?>
    <div class="form-group"><label>मौजूदा पासवर्ड</label><input type="password" name="current" required></div>
    <div class="form-group"><label>नया पासवर्ड (कम से कम 8 अक्षर)</label><input type="password" name="new" minlength="8" required></div>
    <div class="form-group"><label>नया पासवर्ड दोबारा</label><input type="password" name="confirm" minlength="8" required></div>
    <button type="submit" class="submit-btn">Save</button>
</form>
<?php } page_end(); ?>
