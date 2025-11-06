<?php
// admin_sidebar.php
?>
<div id="overlay"></div>

<!-- Sidebar -->
 <!DOCTYPE html>
 <html lang="en">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
 </head>
 <style>
/* Sidebar and body styling (same as your dashboard) */
body { font-family: 'Quicksand', sans-serif; background: #0d0d0d; color: #fff; }
#wrapper { display: flex; min-height: 100vh; }
#sidebar { width: 220px; background: linear-gradient(160deg, #111827, #1b1b2f); color: #fff; display: flex; flex-direction: column; align-items: center; padding: 2rem 1rem; transition: transform 0.3s ease-in-out; z-index:1050; }
#sidebar h3 { margin-bottom: 2rem; color: #00d4ff; text-align: center; }
#sidebar ul { list-style: none; padding: 0; width: 100%; }
#sidebar ul li { margin-bottom: 1rem; width: 100%; }
#sidebar ul li a { display: flex; align-items: center; gap: 10px; color: #fff; text-decoration: none; padding: 8px 12px; border-radius: 8px; transition: 0.3s; }
#sidebar ul li a:hover, #sidebar ul li a.active { background: #00d4ff; color: #000; }
#sidebar ul li a i { font-size: 1.2rem; }
.container-fluid { flex: 1; padding: 2rem; }
.sidebar-toggle { display: none; border-radius: 8px; padding: 6px 10px; background: #111827; color: #fff; border: none; }
#overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.45); opacity: 0; visibility: hidden; transition: 0.25s; z-index: 1040; }
@media (max-width: 767.98px) {
  .sidebar-toggle { display: inline-block; }
  #sidebar { position: fixed; top:0; left:0; height:100vh; transform: translateX(-100%); }
  #sidebar.open { transform: translateX(0); box-shadow: 0 8px 30px rgba(0,0,0,0.3); }
  #overlay.active { opacity:1; visibility:visible; }
}
</style>

<script>
(function() {
  const sidebar = document.getElementById('sidebar');
  const toggleBtn = document.getElementById('sidebarToggle');
  const overlay = document.getElementById('overlay');

  function openSidebar() { sidebar.classList.add('open'); overlay.classList.add('active'); document.body.classList.add('no-scroll'); }
  function closeSidebar() { sidebar.classList.remove('open'); overlay.classList.remove('active'); document.body.classList.remove('no-scroll'); }

  toggleBtn?.addEventListener('click', e => { e.stopPropagation(); sidebar.classList.contains('open') ? closeSidebar() : openSidebar(); });
  overlay?.addEventListener('click', closeSidebar);

  window.addEventListener('resize', () => { if(window.innerWidth>=768){ sidebar.classList.remove('open'); overlay.classList.remove('active'); document.body.classList.remove('no-scroll'); } });
})();
</script>

 <body>
    
<div id="sidebar">
  <h3>🎧 AudioFlux</h3>
  <ul>
    <li><a href="index.php" class="<?= basename($_SERVER['PHP_SELF'])=='index.php'?'active':'' ?>"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
    <li><a href="admin_order.php" class="<?= basename($_SERVER['PHP_SELF'])=='admin_order.php'?'active':'' ?>"><i class="bi bi-bag-check"></i> Orders</a></li>
    <li><a href="admin_users.php" class="<?= basename($_SERVER['PHP_SELF'])=='admin_users.php'?'active':'' ?>"><i class="bi bi-people"></i> Users</a></li>
    <li><a href="admin_Product.php" class="<?= basename($_SERVER['PHP_SELF'])=='admin_Product.php'?'active':'' ?>"><i class="bi bi-box-seam"></i> Products</a></li>
    <li><a href="admin_admins.php" class="<?= basename($_SERVER['PHP_SELF'])=='admin_admins.php'?'active':'' ?>"><i class="bi bi-person-badge"></i> Admins</a></li>
    <li><a href="admin_logout.php" class="<?= basename($_SERVER['PHP_SELF'])=='admin_logout.php'?'active':'' ?>"><i class="bi bi-chat-dots"></i> Logout</a></li>
  </ul>
</div>

 </body>
 </html>