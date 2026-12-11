<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($title ?? 'Dashboard') ?> – COD Sampah DLH Pekalongan</title>
  
  <!-- Google Fonts - Poppins -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
  
  <?= $this->renderSection('css') ?>
</head>
<body>

<div id="sidebar-overlay"></div>

<!-- SIDEBAR -->
<nav id="sidebar" class="d-flex flex-column">
  <div class="sidebar-brand">
    <div class="d-flex align-items-center justify-content-center">
      <div style="width:40px;height:40px;border-radius:50%;background:rgba(255,255,255,0.2);display:flex;align-items:center;justify-content:center">
        <i class="bi bi-recycle text-white fs-5"></i>
      </div>
    </div>
    <div class="brand-title mt-2">
      <div class="fw-bold">COD Sampah</div>
      <div style="font-size:0.7rem;opacity:0.7">DLH Kota Pekalongan</div>
    </div>
  </div>

  <?= $this->renderSection('sidebar_menu') ?>

  <div class="sidebar-user p-3">
    <div class="d-flex align-items-center gap-2">
      <div style="width:34px;height:34px;border-radius:50%;background:rgba(255,255,255,0.2);display:flex;align-items:center;justify-content:center;color:#fff;font-size:0.8rem;font-weight:600;flex-shrink:0" id="sidebar-user-avatar">
        <?= strtoupper(substr(esc($user['nama_lengkap'] ?? 'U'), 0, 2)) ?>
      </div>
      <div style="min-width:0">
        <div class="user-name" id="sidebar-user-name"><?= esc($user['nama_lengkap'] ?? 'User') ?></div>
        <div class="user-role" id="sidebar-user-role"><?= esc($user['role_label'] ?? 'User') ?></div>
      </div>
    </div>
    <a href="<?= base_url('logout') ?>" class="btn btn-sm btn-outline-light w-100 mt-2">
      <i class="bi bi-box-arrow-right me-1"></i> Keluar
    </a>
  </div>
</nav>

<!-- MAIN CONTENT -->
<div id="main-content">
  <div class="topbar">
    <div class="d-flex align-items-center gap-2">
      <button class="sidebar-toggle" id="sidebar-toggle"><i class="bi bi-list"></i></button>
      <h6 class="page-title" id="page-title"><?= esc($page_title ?? 'Dashboard') ?></h6>
    </div>
    <div class="d-flex align-items-center gap-2">
      <?= $this->renderSection('topbar_right') ?>
      
      <div class="user-info">
        <div class="user-avatar" id="topbar-user-avatar">
          <?= strtoupper(substr(esc($user['nama_lengkap'] ?? 'U'), 0, 2)) ?>
        </div>
        <div class="d-none d-sm-block">
          <div style="font-size:0.82rem;font-weight:600;color:#333" id="topbar-user-name"><?= esc($user['nama_lengkap'] ?? 'User') ?></div>
          <div style="font-size:0.72rem;color:#888" id="topbar-user-role"><?= esc($user['role_label'] ?? 'User') ?></div>
        </div>
      </div>
    </div>
  </div>

  <!-- CONTENT AREA -->
  <?= $this->renderSection('content') ?>

</div><!-- /main-content -->

<!-- MODALS -->
<?= $this->renderSection('modals') ?>

<!-- Toast Container -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index:11000">
  <div id="toast-container"></div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('assets/js/data-dummy.js') ?>"></script>
<script src="<?= base_url('assets/js/auth.js') ?>"></script>

<?= $this->renderSection('scripts') ?>

<script>
// Global initialization
document.addEventListener('DOMContentLoaded', function() {
  initSidebarToggle();
  
  <?php if (isset($user)): ?>
  // Set current user data
  window.currentUser = <?= json_encode($user) ?>;
  <?php endif; ?>
  
  // Custom initialization from view
  if (typeof customInit === 'function') {
    customInit();
  }
});
</script>

</body>
</html>
