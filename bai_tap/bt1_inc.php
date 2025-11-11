<?php
// bt1_inc.php - fragment for Bài tập 1 (form + xử lý) - suitable for include
$a = $a ?? '';
$b = $b ?? '';
$op = $op ?? '+';
$result = $result ?? null;
$errors = $errors ?? [];

// If this fragment is called directly (not ideal), handle POST here as well
if (basename($_SERVER['SCRIPT_FILENAME']) === basename(__FILE__)) {
    // Redirect to full page to keep consistent layout
    header('Location: bt1.php');
    exit;
}
?>
<div class="calc-box">
  <form id="bt1-form" method="post" action="">
    <div class="calc-row">
      <label for="a">Nhập a:</label>
      <input id="a" name="a" type="text" value="<?php echo htmlspecialchars($a); ?>">
    </div>
    <div class="calc-row">
      <label for="b">Nhập b:</label>
      <input id="b" name="b" type="text" value="<?php echo htmlspecialchars($b); ?>">
    </div>

    <div class="calc-row">
      <label>Chọn phép toán</label>
      <div class="ops">
        <input type="hidden" name="op" id="op" value="<?php echo htmlspecialchars($op); ?>">
        <button type="button" class="op-btn <?php if(($op ?? '+')=='+') echo 'active'; ?>" data-op="+">+</button>
        <button type="button" class="op-btn <?php if(($op ?? '')=='-') echo 'active'; ?>" data-op="-">-</button>
        <button type="button" class="op-btn <?php if(($op ?? '')=='*') echo 'active'; ?>" data-op="*">×</button>
        <button type="button" class="op-btn <?php if(($op ?? '')=='/') echo 'active'; ?>" data-op="/">÷</button>
        <button type="button" class="op-btn <?php if(($op ?? '')=='%') echo 'active'; ?>" data-op="%">%</button>
      </div>
    </div>

    <div class="calc-row">
      <label></label>
      <div>
        <button type="submit">Tính</button>
        <button type="reset" onclick="location.href=location.pathname + '?page=bt1'">Xóa</button>
      </div>
    </div>
  </form>

  <div id="bt1-errors" class="errors" style="display:none"></div>

  <div id="bt1-result" class="result">
    <strong>Kết quả:</strong>
    <span id="bt1-result-value"><?php
      if (isset($result) && $result !== null && empty($errors)) {
        echo htmlspecialchars($result);
      } else if (empty($errors)) {
        echo '<em>Chưa có phép tính.</em>';
      }
    ?></span>
  </div>

</div>

<script>
// AJAX submit for BT1 form
(function(){
  var form = document.getElementById('bt1-form');
  if (!form) return;

  // operation buttons behaviour
  var opBtns = document.querySelectorAll('.op-btn');
  var opInput = document.getElementById('op');
  opBtns.forEach(function(btn){
    btn.addEventListener('click', function(){
      opBtns.forEach(function(b){ b.classList.remove('active'); });
      btn.classList.add('active');
      if (opInput) opInput.value = btn.getAttribute('data-op');
    });
  });

  form.addEventListener('submit', function(e){
    e.preventDefault();
    var fd = new FormData(form);
  // send to API endpoint (absolute path so it works from root or /bai_tap/)
  fetch('/WebBanSach/bai_tap/bt1_api.php', {
      method: 'POST',
      body: fd,
      credentials: 'same-origin'
    }).then(function(resp){
      return resp.json();
    }).then(function(json){
      var errEl = document.getElementById('bt1-errors');
      var resEl = document.getElementById('bt1-result-value');
      if (!json.success) {
        // show errors
        if (json.errors && json.errors.length) {
          var html = '<ul>' + json.errors.map(function(it){ return '<li>'+escapeHtml(it)+'</li>'; }).join('') + '</ul>';
          errEl.innerHTML = html; errEl.style.display = 'block';
        } else {
          errEl.innerHTML = '<div>Không có thông tin lỗi.</div>'; errEl.style.display = 'block';
        }
        resEl.textContent = '';
      } else {
        errEl.style.display = 'none'; errEl.innerHTML = '';
        resEl.textContent = json.result;
      }
    }).catch(function(err){
      var errEl = document.getElementById('bt1-errors');
      errEl.innerHTML = '<div>Không thể kết nối tới server.</div>';
      errEl.style.display = 'block';
    });
  });

  // helper
  function escapeHtml(s){
    return String(s)
      .replace(/&/g,'&amp;')
      .replace(/</g,'&lt;')
      .replace(/>/g,'&gt;')
      .replace(/"/g,'&quot;')
      .replace(/'/g,'&#39;');
  }
})();
</script>
