<?php
session_start();

function require_student() {
    if (!isset($_SESSION["student"])) { header("Location: login.php"); exit; }
    return $_SESSION["student"];
}
function require_admin() {
    if (!isset($_SESSION["admin"])) { header("Location: admin_login.php"); exit; }
}
function csrf_token() {
    return $_SESSION["csrf"] ??= bin2hex(random_bytes(32));
}
function check_csrf() {
    $t = $_POST["csrf"] ?? "";
    if (!is_string($t) || !hash_equals(csrf_token(), $t)) { http_response_code(403); exit("Invalid request. Go back and try again."); }
}
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8"); }
