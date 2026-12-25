<?php
require_once __DIR__ . "/includes/auth.php";
require_once __DIR__ . "/includes/functions.php";
$error = "";
require __DIR__ . "/includes/header.php";
require __DIR__ . "/includes/nav.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!validCsrf($_POST["csrf_token"] ?? null)) {
        http_response_code(400);
        exit("Invalid token");
    }
    $view = $_POST["table_view"] ?? "";
    if (!isset($_POST["reset"]) && is_string($view) && in_array($view, ["normal", "compact"], true)) {
        setcookie("table_view", $view, [
            "expires" => time() + 86400 * 30,
            "path" => "webprog/week07_lab/",
            "httponly" => true,
            "samesite" => "Lax",
            "secure" => (!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off")
        ]);
        header("Location: products.php", true, 303);
        exit;
    }
    if (isset($_POST["reset"])) {
        setcookie("table_view", "", [
            "expires" => time() - 3600,
            "path" => "webprog/week07_lab/",
            "httponly" => true,
            "samesite" => "Lax",
            "secure" => (!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off")
        ]);
        header("Location: products.php", true, 303);
        exit;
    }
    $error = "รูปแบบไม่ถูกต้อง";
}

?>
<h2>รูปแบบตาราง</h2>
<?php if ($error !== ""): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
<form method="post" action="preferences.php">
    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
    <label>รูปแบบ <select name="table_view">
            <option value="normal">Normal</option>
            <option value="compact" <?= ($_COOKIE["table_view"] ?? "normal") === "compact" ? "selected" : "" ?>>Compact</option>
        </select></label>
    <button>บันทึก</button> <button name="reset" value="1">Reset</button>
</form>
<?php require __DIR__ . "/includes/footer.php"; ?>
