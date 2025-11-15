<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

  <main class="content-page container">
  
    <a class="btn-back-aesthetic mb-4" href="<?= base_url('/') ?>#pendidikan">
      <i class="bi bi-arrow-left"></i> Kembali
    </a>

    <div class="text-center mb-5 anim-fade-in-down">
      <h1 class="fw-bold display-4 mb-4">Riwayat Pendidikan</h1>
      <p class="lead text-muted">Jejak formal pendidikan saya.</p>
    </div>

    <div class="row justify-content-center">
      <div class="col-lg-10">
        <?php if (empty($semua_pendidikan)): ?>
          <div class="alert alert-warning text-center shadow-sm rounded-3">
            <i class="bi bi-exclamation-circle me-2"></i> Data pendidikan belum diisi.
          </div>
        <?php else: ?>
          
          <?php foreach ($semua_pendidikan as $pendidikan): ?>
            <div class="card shadow-lg border-0 rounded-4 mb-3 reveal-on-scroll">
              <div class="card-body p-4">
                <div class="d-flex align-items-center">
                  
                  <div>
                    <?php if (!empty($pendidikan['logo_url'])): ?>
                      <img src="<?= base_url('img/' . htmlspecialchars($pendidikan['logo_url'])) ?>" 
                           alt="Logo" 
                           class="rounded-circle shadow-sm me-4" 
                           style="width: 60px; height: 60px; object-fit: contain; background: #fff;">
                    <?php else: ?>
                      <div class="rounded-circle shadow-sm me-4 bg-light d-flex justify-content-center align-items-center" 
                           style="width: 60px; height: 60px;">
                        <i class="bi bi-mortarboard fs-4 text-muted"></i>
                      </div>
                    <?php endif; ?>
                  </div>

                  <div class="flex-grow-1">
                    <h5 class="fw-bold text-primary mb-0">
                      <?= htmlspecialchars($pendidikan['jenjang']) ?>
                    </h5>
                    <p class="fw-semibold mb-0" style="font-size: 1.1rem;">
                      <?= htmlspecialchars($pendidikan['nama_sekolah']) ?>
                    </p>
                  </div>

                  <div class="ms-auto text-end">
                    <span class="badge bg-light text-dark border fw-semibold">
                      <i class="bi bi-calendar-event me-1"></i>
                      <?= htmlspecialchars($pendidikan['tahun']) ?>
                    </span>
                  </div>
                  
                </div>
              </div>
            </div>
          <?php endforeach; ?>
          <?php endif; ?>
      </div>
    </div>
    
  </main> <?= $this->endSection() ?>