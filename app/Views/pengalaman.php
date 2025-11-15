<?= $this->extend('layout/template') ?>

<?= $this->section('page_css') ?>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css">
<?= $this->endSection() ?>

<?= $this->section('content') ?>

  <main class="content-page container">

    <a class="btn-back-aesthetic mb-4" href="<?= base_url('/') ?>#pengalaman">
      <i class="bi bi-arrow-left"></i> Kembali
    </a>
    
    <div class="text-center mb-5 anim-fade-in-down">
      <h1 class="fw-bold display-4 mb-4">Riwayat Pengalaman</h1>
      <p class="lead text-muted">Pengalaman organisasi, magang, atau pekerjaan.</p>
    </div>

    <div class="row justify-content-center">
      <div class="col-lg-10">
        
        <?php if (empty($semua_pengalaman)): ?>
          <div class="alert alert-warning text-center shadow-sm rounded-3">
            <i class="bi bi-exclamation-circle me-2"></i> Data pengalaman belum diisi.
          </div>
        <?php else: ?>
          
          <?php foreach ($semua_pengalaman as $pengalaman): ?>
            <div class="card border-0 shadow-lg mb-4 rounded-4 reveal-on-scroll">
              <div class="card-body p-4">
                
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <h5 class="card-title fw-bold text-primary mb-0">
                    <?= htmlspecialchars($pengalaman['judul_pekerjaan']) ?>
                  </h5>
                  <span class="badge bg-light text-dark border fw-semibold">
                    <i class="bi bi-calendar-event me-1"></i> <?= htmlspecialchars($pengalaman['tahun']) ?>
                  </span>
                </div>
                
                <h6 class="card-subtitle mb-3 text-muted">
                  <i class="bi bi-building me-2"></i> <?= htmlspecialchars($pengalaman['perusahaan']) ?>
                </h6>
                
                <p class="card-text text-secondary mb-0">
                  <?= nl2br(htmlspecialchars($pengalaman['deskripsi'])) ?>
                </p>

                <?php if (!empty($pengalaman['image_url'])): ?>
                  <hr class="my-4">
                  <h6 class="fw-bold text-muted mb-3">Galeri Foto:</h6>
                  <div class="row g-2">
                    <?php 
                      $foto_array = explode(',', $pengalaman['image_url']);
                      foreach ($foto_array as $foto): 
                        $foto_path = base_url('img/' . htmlspecialchars(trim($foto)));
                    ?>
                      <div class="col-lg-3 col-md-4 col-6">
                        <a href="<?= $foto_path ?>" 
                           data-lightbox="pengalaman-<?= $pengalaman['id'] ?>" 
                           data-title="<?= htmlspecialchars($pengalaman['judul_pekerjaan']) ?>">
                          <img src="<?= $foto_path ?>" class="experience-photo" alt="Foto Kegiatan">
                        </a>
                      </div>
                    <?php endforeach; ?>
                  </div>
                <?php endif; ?>
                </div>
            </div>
          <?php endforeach; ?>
          
        <?php endif; ?>
        
      </div>
    </div>
    
  </main> <?= $this->endSection() ?>

<?= $this->section('page_js') ?>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox.min.js"></script>
<?= $this->endSection() ?>