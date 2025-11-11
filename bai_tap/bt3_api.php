<?php
// bt3_api.php - API endpoint for BT3 (solve ax^2 + bx + c = 0)
header('Content-Type: application/json; charset=utf-8');

$a = $_POST['a'] ?? '';
$b = $_POST['b'] ?? '';
$c = $_POST['c'] ?? '';

$errors = [];
$result = null;

if ($a === '' || !is_numeric($a)) {
    $errors[] = 'Vui lòng nhập số hợp lệ cho a.';
}
if ($b === '' || !is_numeric($b)) {
    $errors[] = 'Vui lòng nhập số hợp lệ cho b.';
}
if ($c === '' || !is_numeric($c)) {
    $errors[] = 'Vui lòng nhập số hợp lệ cho c.';
}

if (empty($errors)) {
    $na = (float)$a; $nb = (float)$b; $nc = (float)$c;
    if ($na == 0.0) {
        // reduce to linear bx + c = 0
        if ($nb == 0.0) {
            if ($nc == 0.0) {
                $result = 'Vô số nghiệm.';
            } else {
                $result = 'Vô nghiệm.';
            }
        } else {
            $x = -$nc / $nb;
            $result = 'Phương trình suy giảm thành bậc 1, x = ' . $x;
        }
    } else {
        $delta = $nb*$nb - 4*$na*$nc;
        if ($delta < 0) {
            $result = 'Phương trình vô nghiệm thực (delta < 0).';
        } elseif ($delta == 0) {
            $x = -$nb / (2*$na);
            $result = 'Phương trình có nghiệm kép x = ' . $x;
        } else {
            $sqrt = sqrt($delta);
            $x1 = (-$nb + $sqrt) / (2*$na);
            $x2 = (-$nb - $sqrt) / (2*$na);
            $result = 'x1 = ' . $x1 . '; x2 = ' . $x2;
        }
    }
}

echo json_encode(['success' => empty($errors), 'result' => $result, 'errors' => $errors]);
