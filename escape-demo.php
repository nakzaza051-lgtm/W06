<?php
header('Content-Type: text/html; charset=UTF-8');
$productName = '<b>Keyboard</b>';
echo '<p>แสดงโดยตรง:</p>';
echo $productName;
echo '<p>แสดงด้วย Output Escaping:</p>';
echo htmlspecialchars(
    $productName,
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8'
);
?>