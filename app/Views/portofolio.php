<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

  <main class="content-page container">

    <a class="btn-back-aesthetic mb-4" href="<?= base_url('/') ?>#projects">
      <i class="bi bi-arrow-left"></i> Kembali
    </a>

    <div class="text-center mb-5 anim-fade-in-down">
      <h1 class="fw-bold display-4 mb-4">Portofolio Saya</h1>
      <p class="lead text-muted">Kumpulan karya yang pernah saya buat.</p>
    </div>

    <div class="row g-4">
      <?php if (empty($semua_proyek)): ?>
        <div class="col-12">
          <div class="alert alert-warning text-center shadow-sm rounded-3">
            <i class="bi bi-exclamation-circle me-2"></i> Belum ada data proyek yang diisi.
          </div>
        </div>
      <?php else: ?>
        
        <?php foreach ($semua_proyek as $proyek): ?>
          <div class="col-md-4 reveal-on-scroll">
            <div class="card project-card h-100 border-0 shadow-sm hover-shadow transition-all">
              
              <a href="<?= base_url('project/' . $proyek['id']) ?>" class="project-card-image-link">
                <img 
                  src="<?= base_url('img/' . htmlspecialchars($proyek['image_url'])) ?>" 
                  class="card-img-top rounded-top" 
                  alt="<?= htmlspecialchars($proyek['title']) ?>">
              </a>

              <div class="card-body d-flex flex-column">
                <h5 class="fw-semibold mb-2">
                  <a href="<?= base_url('project/' . $proyek['id']) ?>" class="text-dark text-decoration-none hover-text-primary">
                    <?= htmlspecialchars($proyek['title']) ?>
                  </a>
                </h5>

                <p class="text-muted small mb-3">
                  <?php
                    $description = $proyek['description'];
                    $maxLength = 80;
                    if (strlen($description) > $maxLength) {
                      $shortDesc = substr($description, 0, $maxLength);
                      $smartDesc = substr($shortDesc, 0, strrpos($shortDesc, ' ')) . '...';
                      echo htmlspecialchars($smartDesc);
                    } else {
                      echo htmlspecialchars($description);
                    }
                  ?>
                </p>

                <div class="card-tech-icons mb-3">
                  <?php
                    $tech_array = explode(',', $proyek['tech_stack']);
                    foreach ($tech_array as $tech) {
                      $safe_tech = trim($tech);
                      if (isset($techIcons[$safe_tech])) {
                        echo $techIcons[$safe_tech];
                      }
                    }
                  ?>
                </div>

                <div class="mt-auto d-flex flex-wrap gap-2">
                  <?php if (!empty($proyek['local_link']) && $proyek['local_link'] != '#'): ?>
                    <a href="<?= htmlspecialchars($proyek['local_link']) ?>" 
                       class="btn btn-info btn-sm shadow-sm" 
                       target="_blank" title="Lihat di Localhost">
                      <i class="bi bi-display"></i> Local
                    </a>
                  <?php endif; ?>

                  <?php if ($proyek['github_link'] == '#'): ?>
                    <a href="#" class="btn btn-outline-secondary btn-sm shadow-sm" 
                       data-bs-toggle="modal" data-bs-target="#privateRepoModal">
                      <i class="bi bi-lock-fill"></i> Code
                    </a>
                  <?php else: ?>
                    <a href="<?= htmlspecialchars($proyek['github_link']) ?>" 
                       class="btn btn-outline-primary btn-sm shadow-sm" 
                       target="_blank">
                      <i class="bi bi-github"></i> Code
                    </a>
                  <?php endif; ?>

                  <?php if ($proyek['live_link'] == '#'): ?>
                    <a href="#" class="btn btn-secondary btn-sm shadow-sm" 
                       data-bs-toggle="modal" data-bs-target="#notHostedModal">
                      <i class="bi bi-hourglass-split"></i> Live
                    </a>
                  <?php else: ?>
                    <a href="<?= htmlspecialchars($proyek['live_link']) ?>" 
                       class="btn btn-primary btn-sm shadow-sm" 
                       target="_blank">
                      <i class="bi bi-box-arrow-up-right"></i> Live
                    </a>
                  <?php endif; ?>
                </div>
                
              </div>
            </div>
          </div>
        <?php endforeach; ?>
        <?php endif; ?>
    </div> 
    
  </main> <?= $this->endSection() ?>