<?php
// Giao diện mẫu giống ảnh đính kèm
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Thư mục bài tập - WebBanSach</title>
  <link rel="stylesheet" href="/WebBanSach/style.css">
</head>
<body>
  <div class="site-wrap">
     <?php include __DIR__ . '/../header.php'; ?>

    <main class="site-main">
      <nav class="left-nav">
        <h3>Trang chủ</h3>
        <div class="nav-section">
          <div class="section-title">Bài tập PHP căn bản</div>
          <ul>
            <li><a href="?page=bt1">BT1 - Máy tính</a></li>
            <li><a href="?page=bt2">BT2 - Giải PT bậc I một ẩn</a></li>
            <li><a href="?page=bt3">BT3 - Giải PT bậc II một ẩn</a></li>
            <li><a href="#">BT4 - Tính diện tích</a></li>
            <li><a href="#">BT5 - Tam giác</a></li>
            <li><a href="#">BT6 - Số ngày trong tháng</a></li>
            <li><a href="#">BT7 - Bảng cửu chương</a></li>
            <li><a href="#">BT8 - Bảng cửu chương NC</a></li>
            <li><a href="#">BT9 - Số nguyên tố</a></li>
            <li><a href="#">BT10 - Ngày tháng hiện tại</a></li>
          </ul>
        </div>

        <div class="nav-section">
          <div class="section-title">Bài tập PHP-MySQL</div>
          <ul>
            <li><a href="#">Đăng ký thành viên</a></li>
            <li><a href="#">Quản trị</a></li>
          </ul>
        </div>
      </nav>

      <section class="content">
        <?php $page = $_GET['page'] ?? '';?>
        <h2><?php echo ($page === 'bt1') ? 'Bài tập 1' : 'Trang chủ'; ?></h2>
        <div class="content-box">
          <?php
            if ($page === 'bt1') {
             

              include __DIR__ . '/bt1_inc.php';
            } elseif ($page === 'bt2') {
              // Process POST server-side as fallback for BT2
              $a = '';
              $b = '';
              $errors = [];
              $result = null;

              if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['a']) || isset($_POST['b']))) {
                $a = $_POST['a'] ?? '';
                $b = $_POST['b'] ?? '';

                if ($a === '' || !is_numeric($a)) {
                  $errors[] = 'Vui lòng nhập số hợp lệ cho a.';
                }
                if ($b === '' || !is_numeric($b)) {
                  $errors[] = 'Vui lòng nhập số hợp lệ cho b.';
                }

                if (empty($errors)) {
                  $na = (float)$a; $nb = (float)$b;
                  if ($na == 0.0) {
                    if ($nb == 0.0) { $result = 'Phương trình có vô số nghiệm.'; }
                    else { $result = 'Phương trình vô nghiệm.'; }
                  } else {
                    $result = 'x = ' . (-$nb / $na);
                  }
                }
              }

              include __DIR__ . '/bt2_inc.php';
              } elseif ($page === 'bt3') {
                // Process POST server-side as fallback for BT3
                $a = '';
                $b = '';
                $c = '';
                $errors = [];
                $result = null;

                if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['a']) || isset($_POST['b']) || isset($_POST['c']))) {
                  $a = $_POST['a'] ?? '';
                  $b = $_POST['b'] ?? '';
                  $c = $_POST['c'] ?? '';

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
                      if ($nb == 0.0) {
                        if ($nc == 0.0) { $result = 'Vô số nghiệm.'; }
                        else { $result = 'Vô nghiệm.'; }
                      } else {
                        $result = 'Phương trình suy giảm thành bậc 1, x = ' . (-$nc / $nb);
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
                }

                include __DIR__ . '/bt3_inc.php';
              } else {
              echo '<p>Chào mừng bạn đến với thư mục bài tập của WebBanSach. Mở các bài tập từ menu bên trái để bắt đầu.</p>';
            }
          ?>
        </div>
      </section>

  <aside class="right-panel">
        <h3>Đăng nhập</h3>
        <form class="login-form" action="#" method="post">
          <label for="username">Tên đăng nhập:</label>
          <input id="username" name="username" type="text" placeholder="Tên đăng nhập">

          <label for="password">Mật khẩu:</label>
          <input id="password" name="password" type="password" placeholder="Mật khẩu">

          <div class="actions">
            <button type="submit">Đăng nhập</button>
            <button type="reset" class="btn-cancel">Hủy bỏ</button>
          </div>
        </form>
      </aside>
    </main>

  <?php include __DIR__ . '/footer.php'; ?>
    <?php include __DIR__ . '/../footer.php'; ?>
  </div>
</body>
</html>