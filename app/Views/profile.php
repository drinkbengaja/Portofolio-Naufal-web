<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

  <main class="content-page container">
  
    <a class="btn-back-aesthetic mb-4" href="<?= base_url('/') ?>#profile">
      <i class="bi bi-arrow-left"></i> Kembali
    </a>
  
    <div class="row g-5">
    
      <div class="col-lg-7">
        <div class="anim-fade-in-down">
          <h1 class="display-4 fw-bold mb-4">Tentang Saya</h1>

          <div class="d-flex align-items-start mb-4">
            <i class="bi bi-person-badge display-6 text-primary me-4"></i>
            <div>
              <h4 class="fw-bold">Siapa Saya?</h4>
              <p class="lead">
                Halo! Saya Muhammad Naufal Al Rajab, mahasiswa Informatika di Universitas Muhammadiyah Sukabumi
                yang aktif dalam pengembangan web, pembuatan konten digital, dan dunia kreatif.
              </p>
            </div>
          </div>

          <div class="d-flex align-items-start mb-4">
            <i class="bi bi-code-slash display-6 text-success me-4"></i>
            <div>
              <h4 class="fw-bold">Developer & Kreatif</h4>
              <p>
                Saya adalah seorang pengembang web yang bersemangat menciptakan desain yang ramping, modern, dan interaktif.
              </p>
              <h5 class="fw-bold mt-4">Proyek Sampingan:</h5>
              <ul class="list-unstyled mt-3">
                <li class="mb-2"><i class="bi bi-mic-fill text-muted me-2"></i>Menjalankan Podcast Rumah Singgah</li>
                <li class="mb-2"><i class="bi bi-book-fill text-muted me-2"></i>Mengembangkan Sistem Buku Tamu Ke-RTan</li>
                <li class="mb-2"><i class="bi bi-pencil-square text-muted me-2"></i>Desain Logo & Pengembangan Blog</li>
              </ul>
            </div>
          </div>
          
          <div class="d-flex align-items-start mb-4">
            <i class="bi bi-gem display-6 text-warning me-4"></i>
            <div>
              <h4 class="fw-bold">Minat & Keahlian Lain</h4>
              <p>
                Selain <i>ngoding</i>, saya percaya teknologi dan komunikasi adalah dua hal yang tidak bisa dipisahkan.
              </p>
              <ul class="list-unstyled mt-3">
                <li class="mb-2"><i class="bi bi-megaphone-fill text-muted me-2"></i>Digital Marketing</li>
                <li class="mb-2"><i class="bi bi-film text-muted me-2"></i>Editing Video</li>
                <li class="mb-2"><i class="bi bi-palette-fill text-muted me-2"></i>Desain Grafis</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
      
      <div class="col-lg-5">
        <div class="profile-img-collage anim-slide-in-right">
          <div class="collage-item"><img src="<?= base_url('img/foto-saya-5.jpg') ?>" alt="Foto 1"></div>
          <div class="collage-item"><img src="<?= base_url('img/foto-saya-3.jpg') ?>" alt="Foto 2"></div>
          <div class="collage-item"><img src="<?= base_url('img/foto-profile2.png') ?>" alt="Foto 3"></div>
          <div class="collage-item"><img src="<?= base_url('img/foto-saya-5.jpg') ?>" alt="Foto 4"></div>
          <div class="collage-item"><img src="<?= base_url('img/foto-saya-3.jpg') ?>" alt="Foto 5"></div>
        </div>
      </div>
      
    </div>
    
  </main> <?= $this->endSection() ?>