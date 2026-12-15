<?php
header('Content-Type: text/html; charset=UTF-8');
$values = [
    'product_code' => '',
    'product_name' => '',
    'price' => '',
    'category' => ''
];
$errors = [];
$isValid = false;
$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';

if ($isPost) {
    foreach (array_keys($values) as $key) {
        $raw = $_POST[$key] ?? '';
        if (!is_string($raw)) {
            $errors[$key] = 'ชนิดข้อมูลไม่ถูกต้อง';
        } else {
            $values[$key] = trim($raw);
        }
    }

    if (!isset($errors['product_code'])) {
        if ($values['product_code'] === '') {
            $errors['product_code'] = 'กรุณากรอกรหัสสินค้า';
        } elseif (preg_match('/\AP[0-9]{3}\z/', $values['product_code']) !== 1) {
            $errors['product_code'] = 'รหัสสินค้าต้องเป็น P ตามด้วยตัวเลข 3 หลัก';
        }
    }

    if (!isset($errors['product_name'])) {
        $productName = $values['product_name'];
        if ($productName === '') {
            $errors['product_name'] = 'กรุณากรอกชื่อสินค้า';
        } elseif (preg_match('//u', $productName) !== 1) {
            $errors['product_name'] = 'ข้อความต้องเป็น UTF-8 ที่ถูกต้อง';
        } else {
            if (function_exists('mb_strlen')) {
                $length = mb_strlen($productName, 'UTF-8');
            } else {
                $length = preg_match_all('//us', $productName);
            }
            if ($length === false || $length > 100) {
                $errors['product_name'] = 'ชื่อสินค้าต้องไม่เกิน 100 อักขระ';
            }
        }
    }

    if (!isset($errors['price'])) {
        $price = $values['price'];
        if ($price === '') {
            $errors['price'] = 'กรุณากรอกราคา';
        } elseif (preg_match('/\A[0-9]+(?:\.[0-9]{1,2})?\z/', $price) !== 1) {
            $errors['price'] = 'ราคาต้องเป็นตัวเลขทศนิยมไม่เกิน 2 ตำแหน่ง';
        } elseif (!is_finite((float) $price) || (float) $price <= 0) {
            $errors['price'] = 'ราคาต้องเป็นค่าจำกัดและมากกว่า 0';
        }
    }

    if (!isset($errors['category'])) {
        $allowedCategories = ['computer', 'accessory', 'network'];
        if (!in_array($values['category'], $allowedCategories, true)) {
            $errors['category'] = 'กรุณาเลือกหมวดหมู่ที่กำหนด';
        }
    }

    $isValid = count($errors) === 0;
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ตรวจสอบข้อมูลสินค้า</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<main>
    <h1>ตรวจสอบข้อมูลสินค้า</h1>
    <p><a href="search.php">ทดลองส่งข้อมูลแบบ GET</a></p>
    <?php if ($isPost && !$isValid) { ?>
        <p class="error">กรุณาแก้ไขข้อมูลที่ไม่ถูกต้อง</p>
    <?php } ?>
    <?php if ($isValid) { ?>
        <section class="notice">
            <h2>ข้อมูลผ่านการตรวจสอบ</h2>
            <p>รหัสสินค้า: <?php echo htmlspecialchars(
                $values['product_code'],
                ENT_QUOTES | ENT_SUBSTITUTE,
                'UTF-8'
            ); ?></p>
            <p>ชื่อสินค้า: <?php echo htmlspecialchars(
                $values['product_name'],
                ENT_QUOTES | ENT_SUBSTITUTE,
                'UTF-8'
            ); ?></p>
            <p>ราคา: <?php echo htmlspecialchars(
                number_format((float) $values['price'], 2),
                ENT_QUOTES | ENT_SUBSTITUTE,
                'UTF-8'
            ); ?> บาท</p>
            <p>หมวดหมู่: <?php echo htmlspecialchars(
                $values['category'],
                ENT_QUOTES | ENT_SUBSTITUTE,
                'UTF-8'
            ); ?></p>
            <p>ยังไม่ได้บันทึกลงฐานข้อมูล</p>
        </section>
    <?php } ?>
    <form action="index.php" method="post" novalidate>
        <label for="product_code">รหัสสินค้า</label>
        <input type="text" id="product_code" name="product_code" value="<?php
        echo htmlspecialchars(
            $values['product_code'],
            ENT_QUOTES | ENT_SUBSTITUTE,
            'UTF-8'
        );
        ?>">
        <?php if (isset($errors['product_code'])) { ?>
            <p class="error"><?php echo htmlspecialchars(
                $errors['product_code'],
                ENT_QUOTES | ENT_SUBSTITUTE,
                'UTF-8'
            ); ?></p>
        <?php } ?>

        <label for="product_name">ชื่อสินค้า</label>
        <input type="text" id="product_name" name="product_name" value="<?php
        echo htmlspecialchars(
            $values['product_name'],
            ENT_QUOTES | ENT_SUBSTITUTE,
            'UTF-8'
        );
        ?>">
        <?php if (isset($errors['product_name'])) { ?>
            <p class="error"><?php echo htmlspecialchars(
                $errors['product_name'],
                ENT_QUOTES | ENT_SUBSTITUTE,
                'UTF-8'
            ); ?></p>
        <?php } ?>

        <label for="price">ราคา (บาท)</label>
        <input type="text" id="price" name="price" inputmode="decimal" value="<?php
        echo htmlspecialchars(
            $values['price'],
            ENT_QUOTES | ENT_SUBSTITUTE,
            'UTF-8'
        );
        ?>">
        <?php if (isset($errors['price'])) { ?>
            <p class="error"><?php echo htmlspecialchars(
                $errors['price'],
                ENT_QUOTES | ENT_SUBSTITUTE,
                'UTF-8'
            ); ?></p>
        <?php } ?>

        <label for="category">หมวดหมู่</label>
        <select id="category" name="category">
            <option value="">-- เลือกหมวดหมู่ --</option>
            <option value="computer"<?php if ($values['category'] === 'computer') {
                echo ' selected';
            } ?>>Computer</option>
            <option value="accessory"<?php if ($values['category'] === 'accessory') {
                echo ' selected';
            } ?>>Accessory</option>
            <option value="network"<?php if ($values['category'] === 'network') {
                echo ' selected';
            } ?>>Network</option>
        </select>
        <?php if (isset($errors['category'])) { ?>
            <p class="error"><?php echo htmlspecialchars(
                $errors['category'],
                ENT_QUOTES | ENT_SUBSTITUTE,
                'UTF-8'
            ); ?></p>
        <?php } ?>

        <button type="submit">ตรวจสอบข้อมูล</button>
    </form>
</main>
</body>
</html>