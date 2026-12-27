<?php if (!empty($_SESSION['admin_id'])): ?>
    </main>
  </div>
</div>
<div class="admin-sidebar-backdrop" id="adminSidebarBackdrop"></div>
<script>
(function () {
  const btn = document.getElementById('adminMenuBtn');
  const sb  = document.getElementById('adminSidebar');
  const bd  = document.getElementById('adminSidebarBackdrop');
  if (!btn || !sb) return;
  function toggle() {
    sb.classList.toggle('open');
    if (bd) bd.classList.toggle('show');
  }
  btn.addEventListener('click', toggle);
  if (bd) bd.addEventListener('click', toggle);
})();
</script>
<?php endif; ?>
</body>
</html>