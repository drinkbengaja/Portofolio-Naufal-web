<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

  <main class="content-page container">

    <a class="btn-back-aesthetic mb-4" href="<?= base_url('/') ?>#keahlian">
      <i class="bi bi-arrow-left"></i> Kembali
    </a>

    <div class="text-center mb-5 anim-fade-in-down">
      <h1 class="fw-bold display-4 mb-4">Keahlian Saya</h1>
      <p class="lead text-muted">Teknologi dan *soft skill* yang saya kuasai.</p>
    </div>

    <div class="row g-4 justify-content-center">
      
      <div class="col-lg-6">
        <div class="card border-0 shadow-lg h-100 rounded-4 reveal-on-scroll">
          <div class="card-body p-4">
            <h4 class="text-center fw-bold mb-4">
              <i class="bi bi-code-slash text-primary me-2"></i> Keahlian Teknis
            </h4>
            <ul class="list-group list-group-flush">
              <?php if (empty($teknis)): ?>
                <li class="list-group-item text-muted text-center">Belum ada data.</li>
              <?php else: ?>
                <?php foreach ($teknis as $skill): ?>
                  <li class="list-group-item">
                    <i class="bi bi-check-circle text-primary me-2"></i>
                    <?= htmlspecialchars($skill['nama_keahlian']) ?>
                  </li>
                <?php endforeach; ?>
              <?php endif; ?>
            </ul>
          </div>
        </div>
      </div>
      
      <div class="col-lg-6">
        <div class="card border-0 shadow-lg h-100 rounded-4 reveal-on-scroll">
          <div class="card-body p-4">
            <h4 class="text-center fw-bold mb-4">
              <i class="bi bi-person-check text-success me-2"></i> Soft Skills
            </h4>
            <ul class="list-group list-group-flush">
              <?php if (empty($soft_skill)): ?>
                <li class="list-group-item text-muted text-center">Belum ada data.</li>
              <?php else: ?>
                <?php foreach ($soft_skill as $skill): ?>
                  <li class="list-group-item">
                    <i class="bi bi-star text-warning me-2"></i>
                    <?= htmlspecialchars($skill['nama_keahlian']) ?>
                  </li>
                <?php endforeach; ?>
              <?php endif; ?>
            </ul>
          </div>
        </div>
      </div>
      
    </div>
    
  </main> <?= $this->endSection() ?>