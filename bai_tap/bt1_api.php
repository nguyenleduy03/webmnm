<?php
// API endpoint for BT1 calculator - created to support AJAX requests
header('Content-Type: application/json; charset=utf-8');

$a = $_POST['a'] ?? '';
$b = $_POST['b'] ?? '';
$op = $_POST['op'] ?? '+';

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
    switch ($op) {
        case '+': $result = $na + $nb; break;
        case '-': $result = $na - $nb; break;
        case '*': $result = $na * $nb; break;
        case '/':
            if ($nb == 0) { $errors[] = 'Không thể chia cho 0.'; }
            else { $result = $na / $nb; }
            break;
        case '%':
            if ($nb == 0) { $errors[] = 'Không thể chia lấy dư khi b = 0.'; }
            else { $result = fmod($na, $nb); }
            break;
        default:
            $errors[] = 'Phép toán không hợp lệ.';
    }
}

echo json_encode([ 'success' => empty($errors), 'result' => $result, 'errors' => $errors ]);
