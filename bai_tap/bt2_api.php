<?php
// bt2_api.php - API endpoint for BT2 (solve ax + b = 0)
header('Content-Type: application/json; charset=utf-8');

$a = $_POST['a'] ?? '';
$b = $_POST['b'] ?? '';

$errors = [];
$result = null;

if ($a === '' || !is_numeric($a)) {
    $errors[] = 'Vui lòng nhập số hợp lệ cho a.';
}
if ($b === '' || !is_numeric($b)) {
    $errors[] = 'Vui lòng nhập số hợp lệ cho b.';
}

if (empty($errors)) {
    $na = (float)$a;
    $nb = (float)$b;
    if ($na == 0.0) {
        if ($nb == 0.0) {
            $result = 'Phương trình có vô số nghiệm.';
        } else {
            $result = 'Phương trình vô nghiệm.';
        }
    } else {
        $x = -$nb / $na;
        $result = 'x = ' . $x;
    }
}

echo json_encode(['success' => empty($errors), 'result' => $result, 'errors' => $errors]);
