<?php
header('Content-Type: text/html; charset=UTF-8');

function h(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// Allowlist หลักสูตร => อัตราต่อวัน (บาท)
$courses = [
    'Web Development' => 500,
    'Data Analytics' => 700,
    'Artificial Intelligence' => 900,
    'Cybersecurity' => 800,
];

$values = [
    'applicant_id' => '',
    'full_name' => '',
    'email' => '',
    'course' => '',
    'days' => '',
];
$errors = [];
$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
$isValid = false;
$fee = 0;

if ($isPost) {
    foreach (array_keys($values) as $key) {
        $raw = $_POST[$key] ?? '';
        if (!is_string($raw)) {
            $errors[$key] = 'ชนิดข้อมูลไม่ถูกต้อง';
        } else {
            $values[$key] = trim($raw);
        }
    }

    if (!isset($errors['applicant_id'])) {
        if ($values['applicant_id'] === '') {
            $errors['applicant_id'] = 'กรุณากรอกรหัสผู้สมัคร';
        } elseif (preg_match('/\ATR[0-9]{3}\z/', $values['applicant_id']) !== 1) {
            $errors['applicant_id'] = 'รหัสผู้สมัครต้องขึ้นต้นด้วย TR ตามด้วยตัวเลข 3 หลัก';
        }
    }

    if (!isset($errors['full_name'])) {
        $name = $values['full_name'];
        if ($name === '') {
            $errors['full_name'] = 'กรุณากรอกชื่อ-นามสกุล';
        } elseif (preg_match('//u', $name) !== 1) {
            $errors['full_name'] = 'ข้อความต้องเป็น UTF-8 ที่ถูกต้อง';
        } elseif (mb_strlen($name, 'UTF-8') > 100) {
            $errors['full_name'] = 'ชื่อ-นามสกุลต้องไม่เกิน 100 ตัวอักษร';
        }
    }

    if (!isset($errors['email'])) {
        if ($values['email'] === '') {
            $errors['email'] = 'กรุณากรอกอีเมล';
        } elseif (filter_var($values['email'], FILTER_VALIDATE_EMAIL) === false) {
            $errors['email'] = 'รูปแบบอีเมลไม่ถูกต้อง';
        }
    }

    if (!isset($errors['course']) && !array_key_exists($values['course'], $courses)) {
        $errors['course'] = 'กรุณาเลือกหลักสูตรที่กำหนด';
    }

    if (!isset($errors['days'])) {
        if ($values['days'] === '') {
            $errors['days'] = 'กรุณากรอกจำนวนวัน';
        } elseif (preg_match('/\A[1-3]\z/', $values['days']) !== 1) {
            $errors['days'] = 'จำนวนวันต้องเป็นจำนวนเต็มระหว่าง 1–3 วัน';
        }
    }

    $isValid = count($errors) === 0;
    if ($isValid) {
        $fee = $courses[$values['course']] * (int) $values['days'];
    }
}

function fieldClass(array $errors, string $key): string
{
    return isset($errors[$key]) ? ' class="invalid"' : '';
}

function fieldError(array $errors, string $key): string
{
    return isset($errors[$key]) ? '<p class="error">' . h($errors[$key]) . '</p>' : '';
}
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ลงทะเบียนเข้าร่วมกิจกรรมอบรม</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Thai:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>
    <main>
        <div class="title-banner">
            <h1>ลงทะเบียนเข้าร่วมกิจกรรมอบรม</h1>
        </div>
        <div class="grid">
            <form class="card" action="index.php" method="post" novalidate>
                <label for="applicant_id">รหัสผู้สมัคร</label>
                <input type="text" id="applicant_id" name="applicant_id" placeholder="TR001"
                    value="<?= h($values['applicant_id']) ?>" <?= fieldClass($errors, 'applicant_id') ?>>
                <?= fieldError($errors, 'applicant_id') ?>

                <label for="full_name">ชื่อ-นามสกุล</label>
                <input type="text" id="full_name" name="full_name"
                    value="<?= h($values['full_name']) ?>" <?= fieldClass($errors, 'full_name') ?>>
                <?= fieldError($errors, 'full_name') ?>

                <label for="email">อีเมล</label>
                <input type="email" id="email" name="email"
                    value="<?= h($values['email']) ?>" <?= fieldClass($errors, 'email') ?>>
                <?= fieldError($errors, 'email') ?>

                <label for="course">หลักสูตรอบรม</label>
                <select id="course" name="course" <?= fieldClass($errors, 'course') ?>>
                    <option value="">-- เลือกหลักสูตร --</option>
                    <?php foreach ($courses as $k => $v) { ?>
                        <option value="<?= h($k) ?>" <?= $values['course'] === $k ? 'selected' : '' ?>>
                            <?= h($k) ?> (<?= number_format($v) ?> บาท/วัน)
                        </option>
                    <?php } ?>
                </select>
                <?= fieldError($errors, 'course') ?>

                <label for="days">จำนวนวันที่อบรม</label>
                <input type="number" id="days" name="days" min="1" max="3" step="1"
                    value="<?= h($values['days']) ?>" <?= fieldClass($errors, 'days') ?>>
                <?= fieldError($errors, 'days') ?>

                <button type="submit">ลงทะเบียน</button>
            </form>

            <section class="card result<?= $isValid ? ' is-valid' : '' ?>">
                <?php if (!$isPost) { ?>
                    <p class="muted">กรอกข้อมูลแล้วกด <span class="register-text-banner">"ลงทะเบียน"</span> เพื่อดูผล</p>
                <?php } elseif ($isValid) { ?>
                    <p class="banner ok">ข้อมูลลงทะเบียนผ่านการตรวจสอบ</p>
                    <dl>
                        <dt>รหัสผู้สมัคร</dt>
                        <dd><?= h($values['applicant_id']) ?></dd>
                        <dt>ชื่อ-นามสกุล</dt>
                        <dd><?= h($values['full_name']) ?></dd>
                        <dt>อีเมล</dt>
                        <dd><?= h($values['email']) ?></dd>
                        <dt>หลักสูตร</dt>
                        <dd><?= h($values['course']) ?></dd>
                        <dt>จำนวนวัน</dt>
                        <dd><?= h($values['days']) ?></dd>
                    </dl>
                    <p class="total-label">ค่าลงทะเบียนทั้งหมด</p>
                    <p class="total"><?= number_format($fee, 2) ?> บาท</p>
                <?php } else { ?>
                    <p class="banner bad">กรุณาแก้ไขข้อมูลที่ไม่ถูกต้อง (<?= count($errors) ?> รายการ)</p>
                    <p>ข้อมูลเดิมยังคงอยู่ในแบบฟอร์ม</p>
                <?php } ?>
            </section>
        </div>
    </main>
    <footer>
        เครื่องมือ Generative AI ที่ใช้ Claude (Claude Code)<br>
        ใช้ช่วยวิเคราะห์ใบงานและเขียนโค้ด โดยผู้พัฒนาได้ตรวจสอบ ทดสอบ และทำความเข้าใจโค้ดทุกส่วนด้วยตนเองแล้ว
    </footer>
</body>

</html>
