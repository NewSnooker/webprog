<?php require_once __DIR__ . "/functions.php"; ?>
<nav>
    <a href="index.php">หน้าหลัก</a>
    <a href="products.php">รายการสินค้า</a>
    <a href="preferences.php">ตั้งค ่าตาราง</a>
    <?php if (isset($_SESSION["user"])): ?>
        <span style="color: white;">ผู้ใช้: <?= e($_SESSION["user"]) ?></span>
        <form method="post" action="logout.php">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken())
                                                            ?>"><button>Logout</button>
        </form>
    <?php endif; ?>
</nav>
<main>
