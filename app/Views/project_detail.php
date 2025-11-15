<?= $this->extend('layout/template') ?>

<?= $this->section('page_css') ?>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css">
<?= $this->endSection() ?>


<?= $this->section('content') ?>

  <main class="content-page container">

    <a class="btn-back-aesthetic mb-4" href="<?= base_url('portofolio') ?>">
      <i class="bi bi-arrow-left"></i> Kembali ke Portofolio
    </a>

    <div class="row g-5">
      
      <div class="col-lg-8">
        
        <h1 class="fw-bold display-4 mb-4 anim-fade-in-down"><?= htmlspecialchars($proyek['title']) ?></h1>
        
        <a href="<?= base_url('img/' . htmlspecialchars($proyek['image_url'])) ?>" 
           data-lightbox="project-gallery-<?= $proyek['id'] ?>" 
           data-title="<?= htmlspecialchars($proyek['title']) ?>">
          <img src="<?= base_url('img/' . htmlspecialchars($proyek['image_url'])) ?>" class="img-fluid rounded-4 shadow-lg mb-4 anim-slide-in-left" alt="Gambar Utama <?= htmlspecialchars($proyek['title']) ?>">
        </a>
        
        <h2 class="fw-bold mt-5 reveal-on-scroll">Tentang Proyek Ini</h2>
        <div class="reveal-on-scroll" style="font-size: 1.1rem; line-height: 1.8;">
            <?php
              $deskripsi = !empty($proyek['long_description']) ? $proyek['long_description'] : $proyek['description'];
              echo nl2br(htmlspecialchars($deskripsi));
            ?>
        </div>

        <h2 class="fw-bold mt-5 reveal-on-scroll">Screenshots</h2>
        <div class="row g-3 reveal-on-scroll">
            <?php
              $screenshots = $proyek['screenshots'];
              if (!empty($screenshots)) {
                $ss_array = explode(',', $screenshots); 
                
                foreach ($ss_array as $ss_image) {
                  $ss_path = base_url('img/' . htmlspecialchars(trim($ss_image)));
                  echo '
                  <div class="col-md-6">
                    <a href="' . $ss_path . '" 
                       data-lightbox="project-gallery-' . $proyek['id'] . '" 
                       data-title="' . htmlspecialchars($proyek['title']) . ' - Screenshot">
                      <img src="' . $ss_path . '" class="img-fluid rounded-3 shadow-sm" alt="Screenshot Proyek">
                    </a>
                  </div>
                  ';
                }
              } else {
                echo '<p class="text-muted col-12">Tidak ada screenshot tambahan untuk proyek ini.</p>';
              }
            ?>
        </div>
      </div>
      
      <div class="col-lg-4">
        <div class="sticky-image-wrapper">
          <div class="card border-0 shadow-lg rounded-4 anim-slide-in-right">
            <div class="card-body p-4">
              <h5 class="card-title fw-bold">Info Proyek</h5>
              <hr>
              
              <h6 class="fw-bold mt-4">Teknologi</h6>
              <div class="card-tech-icons">
                <?php
                  $tech_string = $proyek['tech_stack'];
                  $tech_array = explode(',', $tech_string);
                  foreach ($tech_array as $tech) {
                    $safe_tech = trim($tech);
                    if (isset($techIcons[$safe_tech])) {
                        echo $techIcons[$safe_tech];
                    }
                  }
                ?>
              </div>
              
              <h6 class="fw-bold mt-4">Link Proyek</h6>
              <div class="d-grid gap-2">
                
                <?php $local_link = $proyek['local_link']; if (!empty($local_link) && $local_link != '#'): ?>
                  <a href="<?= htmlspecialchars($local_link) ?>" class="btn btn-info shadow-sm" target="_blank">
                    <i class="bi bi-display me-2"></i> Local
                  </a>
                <?php endif; ?>

                <?php $github_link = $proyek['github_link']; if ($github_link == '#'): ?>
                  <a href="#" class="btn btn-outline-secondary shadow-sm" data-bs-toggle="modal" data-bs-target="#privateRepoModal">
                    <i class="bi bi-lock-fill me-2"></i> Code (Privat)
                  </a>
                <?php else: ?>
                  <a href="<?= htmlspecialchars($github_link) ?>" class="btn btn-outline-primary shadow-sm" target="_blank">
                    <i class="bi bi-github me-2"></i> Code
                  </a>
                <?php endif; ?>
                
                <?php $live_link = $proyek['live_link']; if ($live_link == '#'): ?>
                  <a href="#" class="btn btn-secondary shadow-sm" data-bs-toggle="modal" data-bs-target="#notHostedModal">
                    <i class="bi bi-hourglass-split me-2"></i> Live (Offline)
                  </a>
                <?php else: ?>
                  <a href="<?= htmlspecialchars($live_link) ?>" class="btn btn-primary shadow-sm" target="_blank">
                    <i class="bi bi-box-arrow-up-right me-2"></i> Live
                  </a>
                <?php endif; ?>
                
              </div>
            </div>
          </div>
        </div>
      </div>
      
    </div> </main> <?= $this->endSection() ?>


<?= $this->section('page_js') ?>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox.min.js"></script>
<?= $this->endSection() ?>