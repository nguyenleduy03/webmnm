<?php
// Root index - simple launcher that redirects to bai_tap or includes it
// If you want the exercises to appear at the site root, this file will include the bai_tap index.
$base = __DIR__ . '/bai_tap';
if (is_dir($base)) {
    // Include the bai_tap index so the same app runs from root
    include $base . '/.php';
    return;
}
// Fallback simple homepage
 else {
        echo "<h3>Không tìm thấy file index.php trong thư mục <code>bai_tap</code>.</h3>";
        exit;
    }
?>


<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>WebBanSach</title>
  <link rel="stylesheet" href="/WEBBANSACH/style.css">
  <meta name="viewport" content="width=device-width,initial-scale=1">
</head>
<body>
  <div class="site-wrap">
    <?php include __DIR__ . '/header.php'; ?>
    <main class="site-main">
      <div class="left-nav">
        <div class="section-title">Menu</div>
        <a href="/WebBanSach/bai_tap/index.php">Bài tập</a>
      </div>
      <div class="content">
        <h2>Chào mừng tớiDSFE WebBanSach</h2>
        <p>Trang chính - nếu thư mục <code>bai_tap</code> tồn tại, bạn sẽ được chuyển tới đó.</p>
      </div>
      <div class="right-panel">
        <div class="section-title">Tài khoản</div>
        <p>Đăng nhập mẫu</p>
      </div>
    </main>
    <?php include __DIR__ . '/footer.php'; ?>
  </div>
</body>
</html>
