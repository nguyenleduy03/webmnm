<?php
// bt3_inc.php - fragment for Bài tập 3 (solve ax^2 + bx + c = 0)
$a = $a ?? '';
$b = $b ?? '';
$c = $c ?? '';
$result = $result ?? null;
$errors = $errors ?? [];

// If accessed directly, redirect to index
if (basename($_SERVER['SCRIPT_FILENAME']) === basename(__FILE__)) {
    header('Location: index.php');
    exit;
}
?>
<div class="calc-box">
  <form id="bt3-form" method="post" action="">
    <div class="calc-row">
      <label for="a">Nhập a:</label>
      <input id="a" name="a" type="text" value="<?php echo htmlspecialchars($a); ?>">
    </div>
    <div class="calc-row">
      <label for="b">Nhập b:</label>
      <input id="b" name="b" type="text" value="<?php echo htmlspecialchars($b); ?>">
    </div>
    <div class="calc-row">
      <label for="c">Nhập c:</label>
      <input id="c" name="c" type="text" value="<?php echo htmlspecialchars($c); ?>">
    </div>

    <div class="calc-row">
      <label></label>
      <div>
        <button type="submit">Giải</button>
        <button type="reset" onclick="location.href=location.pathname + '?page=bt3'">Làm lại</button>
      </div>
    </div>
  </form>

  <div id="bt3-errors" class="errors" style="display:none"></div>

  <div id="bt3-result" class="result">
    <strong>Kết quả:</strong>
    <span id="bt3-result-value"><?php
      if (isset($result) && $result !== null && empty($errors)) {
        echo htmlspecialchars($result);
      } else if (empty($errors)) {
        echo '<em>Chưa có kết quả.</em>';
      }
    ?></span>
  </div>

</div>

<script>
// AJAX submit for BT3 form
(function(){
  var form = document.getElementById('bt3-form');
  if (!form) return;

  form.addEventListener('submit', function(e){
    e.preventDefault();
  var fd = new FormData(form);
  fetch('/WebBanSach/bai_tap/bt3_api.php', { method: 'POST', body: fd, credentials: 'same-origin' })
      .then(function(r){ return r.json(); })
      .then(function(json){
        var errEl = document.getElementById('bt3-errors');
        var resEl = document.getElementById('bt3-result-value');
        if (!json.success) {
          if (json.errors && json.errors.length) {
            errEl.innerHTML = '<ul>' + json.errors.map(function(it){ return '<li>'+escapeHtml(it)+'</li>'; }).join('') + '</ul>';
            errEl.style.display = 'block';
          } else {
            errEl.innerHTML = '<div>Không có thông tin lỗi.</div>'; errEl.style.display = 'block';
          }
          resEl.textContent = '';
        } else {
          errEl.style.display = 'none'; errEl.innerHTML = '';
          resEl.textContent = json.result;
        }
      }).catch(function(){
        var errEl = document.getElementById('bt3-errors');
        errEl.innerHTML = '<div>Không thể kết nối tới server.</div>'; errEl.style.display = 'block';
      });
  });

  function escapeHtml(s){ return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#39;'); }
})();
</script>
