// AMBIL ELEMEN YANG DIPERLUKAN
const menuToggle = document.getElementById("menuToggle");
const menuOverlay = document.getElementById("menuOverlay");
const menuLinks = document.querySelectorAll("#menuOverlay .menu-link");
const navbar = document.querySelector('.navbar'); 

// FIX ANTI-CACHE
if (menuOverlay) menuOverlay.classList.remove("active");
if (menuToggle) menuToggle.classList.remove("active");

/*
==================================
EFEK NAVBAR SCROLL
==================================
*/
if (navbar) {
  window.addEventListener('scroll', () => {
    if (window.scrollY > 50) { 
      navbar.classList.add('navbar-scrolled');
    } else {
      navbar.classList.remove('navbar-scrolled');
    }
  });
}

// Event klik tombol burger
if (menuToggle && menuOverlay) { // Ditambahin pengecekan biar aman
  menuToggle.addEventListener("click", () => {
    menuOverlay.classList.toggle("active");
    menuToggle.classList.toggle("active");
    
    // ======================================
    // INI DIA BARIS BARU-NYA (BIAR BODY-NYA TAU)
    // ======================================
    document.body.classList.toggle("menu-open");
  });
}

// Event klik link di dalam menu (biar nutup)
menuLinks.forEach(link => {
  link.addEventListener("click", () => {
    menuOverlay.classList.remove("active");
    menuToggle.classList.remove("active");
    
    // ======================================
    // TAMBAHIN INI JUGA (BIAR TITIKNYA MUNCUL LAGI)
    // ======================================
    document.body.classList.remove("menu-open");
  });
});

// Scroll nav aktif
const dots = document.querySelectorAll(".dot");
// Cek dulu 'dots'-nya ada (biar gak error di halaman lain)
if (dots.length > 0) { 
  window.addEventListener("scroll", () => {
    let current = "";
    document.querySelectorAll("section[id]").forEach(sec => {
      const top = window.scrollY;
      const offset = sec.offsetTop - 100;
      const height = sec.offsetHeight;
      if (top >= offset && top < offset + height) {
        current = sec.getAttribute("id");
      }
    });

    dots.forEach(dot => {
      dot.classList.remove("active");
      const dotHref = dot.getAttribute("href");
      if (dotHref && dotHref.includes(current)) {
        dot.classList.add("active");
      }
    });
  });
}

// Partikel halus di hero
const canvas = document.getElementById('particles');
if (canvas) {
  const ctx = canvas.getContext('2d');
  canvas.width = window.innerWidth;
  canvas.height = window.innerHeight;

  let particles = [];
  for (let i = 0; i < 60; i++) {
    particles.push({
      x: Math.random() * canvas.width,
      y: Math.random() * canvas.height,
      size: Math.random() * 3,
      speedX: (Math.random() - 0.5) * 0.5,
      speedY: (Math.random() - 0.5) * 0.5
    });
  }
  function animate() {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    ctx.fillStyle = "rgba(255,255,255,0.7)";
    particles.forEach(p => {
      ctx.beginPath();
      ctx.arc(p.x, p.y, p.size, 0, Math.PI * 2);
      ctx.fill();
      p.x += p.speedX;
      p.y += p.speedY;
      if (p.x < 0 || p.x > canvas.width) p.speedX *= -1;
      if (p.y < 0 || p.y > canvas.height) p.speedY *= -1;
    });
    requestAnimationFrame(animate);
  }
  animate(); 
}

// Cinematic reveal effect
// (Ini udah bener, nggak perlu diubah)

// PRELOADER ON CLICK
const preloader = document.getElementById('preloader');
const allLinks = document.querySelectorAll('a');
allLinks.forEach(link => {
  link.addEventListener('click', (e) => {
    const href = link.getAttribute('href');
    if (href && !href.startsWith('#') && link.getAttribute('target') !== '_blank') {
      e.preventDefault();
      if (preloader) {
        preloader.classList.remove('hidden');
      }
      setTimeout(() => {
        window.location.href = href;
      }, 500); 
    }
  });
});