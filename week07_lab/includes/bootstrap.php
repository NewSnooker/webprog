<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    ini_set("session.use_strict_mode", "1");
    session_name("WEEK07LAB");
    session_start([
        "cookie_path" => "webprog/week07_lab/",
        "cookie_httponly" => true,
        "cookie_samesite" => "Lax",
        "cookie_secure" => (!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off")
    ]);
}
function csrfToken(): string {
 return $_SESSION["csrf_token"] ??= bin2hex(random_bytes(32));
}
function validCsrf($token): bool {
 return is_string($token) && isset($_SESSION["csrf_token"])
 && hash_equals($_SESSION["csrf_token"], $token);
}
