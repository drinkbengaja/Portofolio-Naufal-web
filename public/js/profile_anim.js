/* File ini tugasnya MENGAMATI halaman.
  Dia akan nambahin class 'show' pas elemen masuk layar,
  DAN NGAPUS class 'show' pas elemen keluar layar.
*/

// 1. Ambil semua elemen yang mau di-animasiin
const elementsToReveal = document.querySelectorAll('.reveal-on-scroll');

// 2. Buat 'Mata' (Observer)
const observer = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    
    // 3. Cek: Kalo elemennya ada di layar...
    if (entry.isIntersecting) {
      // 4. Tambahin class 'show' (buat animasi muncul)
      entry.target.classList.add('show');
    } 
    // 5. KALO ELEMENNYA KELUAR LAYAR...
    else {
      // 6. Hapus class 'show' (biar elemennya sembunyi lagi)
      entry.target.classList.remove('show');
    }
    
    /* Perubahan utamanya adalah:
      Kita HAPUS kode 'observer.unobserve(entry.target);'
      Ini bikin 'Mata'-nya ngamatin terus, nggak berhenti.
    */
  });
}, {
  threshold: 0.1 // Trigger pas 10% elemennya kelihatan
});

// 7. Suruh 'Mata' ngamatin semua elemennya
elementsToReveal.forEach(el => {
  observer.observe(el);
});