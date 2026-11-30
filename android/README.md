# EDUfisika LMS - Native Android Project

Proyek aplikasi Native Android (Kotlin + Jetpack + Modern WebView) untuk **EDUfisika LMS**.
Aplikasi ini memungkinkan siswa dan guru mengakses platform EDUfisika langsung dari HP Android secara native dengan dukungan:
- Pengunggahan berkas Modul PDF & Video langsung dari file manager / galeri HP.
- Pengunduhan Modul PDF otomatis melalui Android `DownloadManager`.
- Integrasi WhatsApp (`wa.me`) dan YouTube native.
- Gesture *Pull-to-Refresh* bertema Navy & Gold.
- Dialog konfigurasi alamat IP server dinamis (bisa diubah langsung dari aplikasi jika IP Wi-Fi berganti).
- Splash screen & Ikon Adaptif EDUfisika.

---

## Cara Build APK Menggunakan Android Studio

1. **Buka Proyek**:
   - Buka **Android Studio**.
   - Pilih **Open**, lalu arahkan ke folder: `c:\xampp\htdocs\edufisika-lms\android`
   - Tunggu Android Studio melakukan sinkronisasi Gradle (otomatis mengunduh dependensi).

2. **Jalankan Server Laravel (di PC)**:
   Pastikan server Laravel berjalan di host `0.0.0.0` agar bisa diakses oleh perangkat lain di jaringan yang sama:
   ```bash
   php artisan serve --host=0.0.0.0 --port=8080
   ```

3. **Build APK**:
   - Di menu Android Studio, klik: **Build** > **Build Bundle(s) / APK(s)** > **Build APK(s)**.
   - Setelah selesai, klik tombol **locate** pada notifikasi di pojok kanan bawah.
   - File APK akan berada di: `android/app/build/outputs/apk/debug/app-debug.apk`.
   - Kirimkan file `app-debug.apk` tersebut ke teman Anda (misal via WhatsApp atau Google Drive) untuk diinstal dan direview.

---

## Cara Cepat Tanpa Build APK (Instant WebAPK / PWA)

EDUfisika juga sudah dilengkapi fitur **Progressive Web App (PWA)**:
1. Sambungkan HP teman ke Wi-Fi / Hotspot yang sama dengan laptop.
2. Buka Google Chrome di HP teman, lalu kunjungi:
   `http://192.168.43.182:8080`
3. Tekan menu titik tiga di Chrome > pilih **"Tambahkan ke Layar Utama"** atau klik pop-up **"Install Aplikasi EDUfisika"**.
4. Aplikasi akan terpasang di HP teman layaknya aplikasi native Android dengan ikon EDUfisika, splash screen, dan mode layar penuh (standalone tanpa bar browser).
