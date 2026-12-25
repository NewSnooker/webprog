<?php
require_once __DIR__ . "/includes/auth.php";
require_once __DIR__ . "/includes/functions.php";
$products = require __DIR__ . "/data/products.php";
require __DIR__ . "/includes/header.php";
require __DIR__ . "/includes/nav.php";
$view = $_COOKIE["table_view"] ?? "normal";
if (!is_string($view) || !in_array($view, ["normal", "compact"], true)) {
    $view = "normal";
}
?>
<h2>รายการสินค้า</h2>
<table class="<?= e($view ?? "normal") ?>">
    <thead>
        <tr>
            <th>สินค้า</th>
            <th>ราคา</th>
            <th>จำนวน</th>
            <th>มูลค่า</th>
            <th>สถานะ</th>
        </tr>
    </thead>
    <tbody>
        <?php $total = 0;
        foreach ($products as $p):
            $value = stockValue($p["price"], $p["qty"]);
            $total += $value; ?>
            <tr>
                <td><?= e($p["name"]) ?></td>
                <td><?= formatPrice($p["price"]) ?></td>
                <td><?= $p["qty"] ?></td>
                <td><?= formatPrice($value) ?></td>
                <td><?= e(stockStatus($p["qty"])) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<p class="total">รวม <?= formatPrice($total) ?> บาท</p>
<?php require __DIR__ . "/includes/footer.php"; ?>
