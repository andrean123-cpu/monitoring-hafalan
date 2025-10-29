 import './bootstrap';
 import Alpine from 'alpinejs';
 
// Start Alpine hanya jika belum ada instance aktif (hindari double start di halaman Admin)
if (!window.Alpine || !window.Alpine.version) {
  window.Alpine = Alpine;       // ekspos satu-satunya instance
  Alpine.start();               // nyalakan Alpine
}
 
 import './siswa-charts'; // no-op bila elemen grafik tidak ada
