<?php
require_once __DIR__ . "/includes/auth.php";
if ($_SERVER["REQUEST_METHOD"] !== "POST" || !validCsrf($_POST["csrf_token"] ?? null)) {
 http_response_code(400); exit("Invalid request");
}
$_SESSION = [];
if (ini_get("session.use_cookies")) {
 $p = session_get_cookie_params();
 setcookie(session_name(), "", time()-3600, $p["path"], $p["domain"], $p["secure"], $p["httponly"]);
}
session_destroy();
header("Location: login.php", true, 303);
exit;


