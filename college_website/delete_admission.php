<?php
require_once "auth.php";
require_admin();
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") { header("Location: admin_admissions.php"); exit; }
check_csrf();

$id = (int)($_POST["id"] ?? 0);
$stmt = $conn->prepare("DELETE FROM admissions WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: admin_admissions.php");
exit;
