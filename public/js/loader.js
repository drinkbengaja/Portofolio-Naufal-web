/* File ini akan nempel di SEMUA halaman (index.html dan profile.html).
  Tugasnya: Sembunyiin preloader-nya pas halaman udah selesai loading.
*/
window.addEventListener('load', () => {
  const preloader = document.getElementById('preloader');
  if (preloader) {
    preloader.classList.add('hidden');
  }
});