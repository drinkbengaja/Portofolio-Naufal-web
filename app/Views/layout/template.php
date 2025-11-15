<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="icon" type="image/png" href="<?= base_url('img/icon.png') ?>">
  
  <title><?= $title ?? 'Naufal Rajab | Portfolio' ?></title>

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  
  <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
  
  <?= $this->renderSection('page_css') ?>
</head>
<body>

  <div class="preloader" id="preloader">
    <div class="spinner"></div>
  </div>

  <nav class="navbar fixed-top px-3">
    <a class="navbar-brand fw-bold text-light" href="<?= base_url('/') ?>">NR.</a>
    <div class="menu-toggle" id="menuToggle">
      <div class="bar"></div><div class="bar"></div><div class="bar"></div>
    </div>
  </nav>

  <?php if ($activeMenu == 'home'): ?>
    <div class="scroll-nav">
  <a href="#home" class="dot active" title="Home"><i class="bi bi-house"></i></a>
  <a href="#profile" class="dot" title="Profile"><i class="bi bi-person"></i></a>

  <a href="#pendidikan" class="dot" title="Pendidikan"><i class="bi bi-book"></i></a>
  <a href="#pengalaman" class="dot" title="Pengalaman"><i class="bi bi-briefcase"></i></a>
  <a href="#keahlian" class="dot" title="Keahlian"><i class="bi bi-gear"></i></a>

  <a href="#projects" class="dot" title="Projects"><i class="bi bi-grid"></i></a>
  <a href="#contact" class="dot" title="Contact"><i class="bi bi-envelope"></i></a>
</div>
  <?php endif; ?>
  
  <div class="menu-overlay-slide" id="menuOverlay">
    <div class="menu-links-container">
      <h1 class="menu">Menu</h1>
      <a href="<?= base_url('/') ?>" class="menu-link">Home<i></i></a>
      <a href="<?= base_url('pendidikan') ?>" class="menu-link">Pendidikan <i></i></a>
      <a href="<?= base_url('pengalaman') ?>" class="menu-link">Pengalaman <i></i></a>
      <a href="<?= base_url('keahlian') ?>" class="menu-link">Keahlian <i></i></a>
      <a href="<?= base_url('portofolio') ?>" class="menu-link">Portofolio <i></i></a>
      </div>
  </div>
  <?= $this->renderSection('content') ?>


  <?php if ($activeMenu != 'home'): ?>
    <footer class="text-center py-3 bg-black text-white-50 mt-5">
      <p>© 2025 Naufal Rajab | All Rights Reserved</p>
    </footer>
  <?php endif; ?>
  
  <div class="modal fade" id="notHostedModal" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content"><div class="modal-header"><h5 class="modal-title"><i class="bi bi-info-circle-fill text-warning"></i> Informasi</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body">Maaf, project ini sedang dalam pengembangan dan belum di-hosting untuk demo live.</div><div class="modal-footer"><button type="button" class="btn btn-primary" data-bs-dismiss="modal">Mengerti</button></div></div></div></div>
  <div class="modal fade" id="privateRepoModal" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content"><div class="modal-header"><h5 class="modal-title"><i class="bi bi-lock-fill text-danger"></i> Repositori Privat</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body">Maaf, repositori untuk project ini bersifat privat dan tidak bisa diakses publik.</div><div class="modal-footer"><button type="button" class="btn btn-primary" data-bs-dismiss="modal">Mengerti</button></div></div></div></div>

  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  
  <script src="<?= base_url('js/loader.js') ?>"></script>
  <script src="<?= base_url('js/profile_anim.js') ?>"></script>
  <script src="<?= base_url('js/script.js') ?>"></script> <?= $this->renderSection('page_js') ?>
</body>
</html>