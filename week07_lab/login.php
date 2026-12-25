<?php
require_once __DIR__ . "/includes/bootstrap.php";
require_once __DIR__ . "/includes/functions.php";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!validCsrf($_POST["csrf_token"] ?? null)) {
        http_response_code(400);
        exit("Invalid token");
    }
    $username = $_POST["username"] ?? "";
    $password = $_POST["password"] ?? "";
    if (
        !is_string($username) || !is_string($password)
        || trim($username) === "" || $password === ""
    ) {
        $error = "กรอกข้อมูลให้ครบ";
    } else {
        $accounts = require __DIR__ . "/data/accounts.php";
        if (isset($accounts[$username]) && password_verify($password, $accounts[$username])) {
            session_regenerate_id(true);
            $_SESSION["user"] = $username;
            header("Location: index.php", true, 303);
            exit;
        } else {
            $error = "Username หรือ Password ไม่ถูกต้อง";
        }
    }
}

require __DIR__ . "/includes/header.php";
require __DIR__ . "/includes/nav.php";
?>
<h2>เข้าสู่ระบบ</h2>
<?php if ($error !== ""): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
<form method="post" action="login.php">
    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
    <label>Username <input name="username" required></label>
    <label>Password <input type="password" name="password" required></label>
    <button>Login</button>
</form>
<?php require __DIR__ . "/includes/footer.php"; ?>
