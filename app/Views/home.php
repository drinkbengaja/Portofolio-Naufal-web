<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

  <section id="home" class="d-flex align-items-center justify-content-center text-center hero">
    <canvas id="particles"></canvas>
    <div class="hero-image anim-slide-in-left">
      <img src="<?= base_url('img/foto-saya-5.jpg') ?>" alt="Naufal Rajab"> 
    </div>
    <div class="content anim-slide-in-right">
      <h1 class="fw-bold">Hi, I'm <span>Naufal Rajab</span></h1>
      <p class="lead">Web Developer • Designer • Dream Builder</p>
      <div class="mt-4 d-flex flex-wrap justify-content-center gap-3">
        <a href="<?= base_url('cv/NaufalRajab-CV.pdf') ?>" class="btn btn-primary" download>
            <i class="bi bi-download"></i> Download CV
        </a>
        <a href="#contact" class="btn btn-outline-light">Contact Me</a>
        <a href="#projects" class="btn btn-outline-light">My Work</a>
      </div>
    </div>
    <div class="wave-bg"></div>
  </section>

  <section id="profile" class="container py-5">
  <div class="row align-items-center">
    <section id="profile" class="container py-5">
      <div class="text-center mb-5">
        <h2 class="fw-bold reveal-on-scroll">My Profile</h2>
        <p class="text-muted reveal-on-scroll">Data Diri Singkat</p>
      </div>
      
      <div class="row align-items-center">
        <div class="col-md-5 mb-4 mb-md-0 reveal-on-scroll">
          <img src="<?= base_url('img/foto-saya-3.jpg') ?>" class="profile-pic-small" alt="Profile">
        </div>
        
        <div class="col-md-7 reveal-on-scroll">
          <h1>Saya <b>Naufal Rajab</b>,</h1>
          
          <p class="lead" style="font-size: 1.15rem;">
            Seorang <strong>Web Developer</strong> dan <strong>Desainer Kreatif</strong> dari Sukabumi,
            berfokus pada pembuatan website yang modern, interaktif, dan fungsional.
          </p>
          <p class="text-muted">
            Saya menikmati proses mengubah ide-ide kompleks menjadi solusi digital yang elegan dan mudah digunakan.
          </p>

          <h5 class="fw-bold mt-4">Keahlian Utama Saya:</h5>
          <div class="tech-icons d-flex flex-wrap gap-4">
            <i class="bi bi-filetype-html" title="HTML5"></i>
            <i class="bi bi-filetype-css" title="CSS3"></i>
            <i class="bi bi-filetype-js" title="JavaScript"></i>
            <i class="bi bi-bootstrap" title="Bootstrap 5"></i>
            <i class="bi bi-filetype-php" title="PHP"></i>
            <i class="bi bi-database" title="MySQL"></i>
          </div>
          
          <a href="<?= base_url('profile') ?>" class="btn btn-primary mt-4">
            Lihat Profile Lengkap Saya <i class="bi bi-arrow-right-short"></i>
          </a>
        </div>
        
      </div>
      </section>
  </div>
</section>
  
  <section id="pendidikan" class="container py-5">
  <div class="text-center mb-5">
    <h2 class="fw-bold reveal-on-scroll">Riwayat Pendidikan</h2>
    <p class="text-muted reveal-on-scroll">Pendidikan terakhir saya.</p>
  </div>

  <div class="row justify-content-center">
    <div class="col-lg-10">

      <?php if (empty($pendidikan_terbaru)): ?>
        <div class="alert alert-warning text-center shadow-sm rounded-3">
          <i class="bi bi-exclamation-circle"></i> Data pendidikan belum diisi.
        </div>
      <?php else: ?>
        <div class="card border-0 shadow-lg rounded-4 reveal-on-scroll">
          <div class="card-body p-4">
            <div class="table-responsive">
              <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-light">
                  <tr>
                    <th style="width: 70px;">Logo</th>
                    <th>Jenjang</th>
                    <th>Nama Institusi</th>
                    <th>Tahun</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($pendidikan_terbaru as $pendidikan): ?>
                    <tr>
                      <td>
                        <?php if (!empty($pendidikan['logo_url'])): ?>
                          <img src="<?= base_url('img/' . htmlspecialchars($pendidikan['logo_url'])) ?>"
                               alt="Logo Sekolah"
                               class="school-logo rounded-circle shadow-sm"
                               style="width: 50px; height: 50px; object-fit: cover;">
                        <?php endif; ?>
                      </td>
                      <td><strong class="text-primary"><?= htmlspecialchars($pendidikan['jenjang']) ?></strong></td>
                      <td><?= htmlspecialchars($pendidikan['nama_sekolah']) ?></td>
                      <td><?= htmlspecialchars($pendidikan['tahun']) ?></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      <?php endif; ?>

      <div class="text-center mt-4 reveal-on-scroll">
        <a href="<?= base_url('pendidikan') ?>" class="btn btn-primary rounded-pill px-4 shadow-sm">
          Lihat Semua Riwayat Pendidikan <i class="bi bi-arrow-right-short"></i>
        </a>
      </div>

    </div>
  </div>
</section>


  <section id="pengalaman" class="container py-5">
  <div class="text-center mb-5">
    <h2 class="fw-bold reveal-on-scroll">Riwayat Pengalaman</h2>
    <p class="text-muted reveal-on-scroll">Pengalaman terakhir saya.</p>
  </div>

  <div class="row justify-content-center">
    <div class="col-lg-10">

      <?php if (empty($pengalaman_terbaru)): ?>
        <div class="alert alert-warning text-center shadow-sm rounded-3">
          <i class="bi bi-exclamation-circle"></i> Data pengalaman belum diisi.
        </div>
      <?php else: ?>
        <?php foreach ($pengalaman_terbaru as $pengalaman): ?>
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
                <i class="bi bi-building"></i> <?= htmlspecialchars($pengalaman['perusahaan']) ?>
              </h6>
              <p class="card-text text-secondary mb-0">
                <?= nl2br(htmlspecialchars($pengalaman['deskripsi'])) ?>
              </p>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>

      <div class="text-center mt-4 reveal-on-scroll">
        <a href="<?= base_url('pengalaman') ?>" class="btn btn-primary rounded-pill px-4 shadow-sm">
          Lihat Semua Riwayat Pengalaman <i class="bi bi-arrow-right-short"></i>
        </a>
      </div>

    </div>
  </div>
</section>

<section id="keahlian" class="container py-5">
  <div class="text-center mb-5">
    <h2 class="fw-bold reveal-on-scroll">Keahlian Saya</h2>
    <p class="text-muted reveal-on-scroll">Teknologi dan <i>soft skill</i> yang saya kuasai.</p>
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

  <div class="text-center mt-4 reveal-on-scroll">
    <a href="<?= base_url('keahlian') ?>" class="btn btn-primary rounded-pill px-4 shadow-sm">
      Lihat Detail Keahlian <i class="bi bi-arrow-right-short"></i>
    </a>
  </div>
</section>

  <section id="projects" class="py-5">
    <div class="container">
      <div class="text-center mb-5">
        <h2 class="fw-bold reveal-on-scroll">Proyek Unggulan</h2>
        <p class="text-muted reveal-on-scroll">Karya Saya</p>
      </div>
      <div class="row g-4">
        <?php if (empty($semua_proyek)): ?>
            <div class="alert alert-warning text-center">Data proyek belum diisi.</div>
        <?php else: ?>
            <?php foreach ($semua_proyek as $proyek): ?>
            <div class="col-md-4 reveal-on-scroll">
              <div class="card project-card h-100">
                <a href="<?= base_url('project/' . $proyek['id']) ?>" class="project-card-image-link">
                  <img src="<?= base_url('img/' . htmlspecialchars($proyek['image_url'])) ?>" class="card-img-top" alt="<?= htmlspecialchars($proyek['title']) ?>">
                </a>
                <div class="card-body d-flex flex-column">
                  <h5><a href="<?= base_url('project/' . $proyek['id']) ?>" class="project-card-title-link"><?= htmlspecialchars($proyek['title']) ?></a></h5>
                  <p>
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
                  <div class="mt-auto">
                    <?php $local_link = $proyek['local_link']; if (!empty($local_link) && $local_link != '#'): ?>
                      <a href="<?= htmlspecialchars($local_link) ?>" class="btn btn-info btn-sm" target="_blank" title="Lihat di Localhost"><i class="bi bi-display"></i> Local</a>
                    <?php endif; ?>
                    <?php $github_link = $proyek['github_link']; if ($github_link == '#'): ?>
                      <a href="#" class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#privateRepoModal"><i class="bi bi-lock-fill"></i> Code</a>
                    <?php else: ?>
                      <a href="<?= htmlspecialchars($github_link) ?>" class="btn btn-outline-primary btn-sm" target="_blank"><i class="bi bi-github"></i> Code</a>
                    <?php endif; ?>
                    <?php $live_link = $proyek['live_link']; if ($live_link == '#'): ?>
                      <a href="#" class="btn btn-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#notHostedModal"><i class="bi bi-hourglass-split"></i> Live</a>
                    <?php else: ?>
                      <a href="<?= htmlspecialchars($live_link) ?>" class="btn btn-primary btn-sm" target="_blank"><i class="bi bi-box-arrow-up-right"></i> Live</a>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
      </div>
      
      <div class="text-center mt-5 reveal-on-scroll">
        <a href="<?= base_url('portofolio') ?>" class="btn btn-outline-primary">
          Lihat Semua Proyek <i class="bi bi-arrow-right-short"></i>
        </a>
      </div>
      
    </div>
  </section>
  
  <section id="contact" class="contact-section py-5">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-6 reveal-on-scroll">
          <h2 class="display-5 fw-bold mb-3">Mari Terhubung</h2>
          <p class="lead text-muted mb-4">
            Saya selalu terbuka untuk kolaborasi, diskusi proyek, atau sekadar berbagi ide.  
            Jangan ragu untuk menghubungi saya melalui email atau media sosial berikut.
          </p>
          <a href="mailto:muhammadnaufalarajab@gmail.com" 
             class="contact-email fw-semibold mb-4 d-block text-decoration-none text-primary">
            <i class="bi bi-envelope-fill me-2"></i> muhammadnaufalarajab@gmail.com
          </a>
          <div class="social-icons d-flex gap-3 mt-3">
            <a href="mailto:muhammadnaufalarajab@gmail.com" 
               class="social-icon btn btn-outline-secondary rounded-circle p-3 shadow-sm" 
               title="Email">
              <i class="bi bi-envelope-fill fs-5"></i>
            </a>
            <a href="https://github.com/drinkbengaja" 
               class="social-icon btn btn-outline-dark rounded-circle p-3 shadow-sm" 
               target="_blank" title="GitHub">
              <i class="bi bi-github fs-5"></i>
            </a>
            <a href="https://www.instagram.com/nnaupalarajab_/" 
               class="social-icon btn btn-outline-danger rounded-circle p-3 shadow-sm" 
               target="_blank" title="Instagram">
              <i class="bi bi-instagram fs-5"></i>
            </a>
            <a href="https://www.linkedin.com/in/muhammad-naufal-al-rajab-a808ab287/" 
               class="social-icon btn btn-outline-primary rounded-circle p-3 shadow-sm" 
               target="_blank" title="LinkedIn">
              <i class="bi bi-linkedin fs-5"></i>
            </a>
            <a href="#" 
               class="social-icon btn btn-outline-info rounded-circle p-3 shadow-sm" 
               target="_blank" title="Discord">
              <i class="bi bi-discord fs-5"></i>
            </a>
          </div>
        </div>  
        <div class="col-lg-6 text-center reveal-on-scroll">
          <div class="contact-image-wrapper position-relative">
            <img src="<?= base_url('img/foto-profile2.png') ?>" 
                 class="img-fluid rounded-4 shadow-lg border border-3 border-light-subtle" 
                 alt="Foto Muhammad Naufal Al Rajab">
            <div class="position-absolute top-50 start-50 translate-middle bg-primary opacity-10 rounded-circle" 
                 style="width: 350px; height: 350px; z-index: -1;"></div>
          </div>
        </div>
      </div>
    </div>
  </section>
  
  <footer class="text-center py-3 bg-black text-white-50 mt-0">
    <p>© 2025 Naufal Rajab | All Rights Reserved</p>
  </footer>

<?= $this->endSection() ?>