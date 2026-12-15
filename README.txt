E-PERPUS LAYOUT REPAIR

Cara pakai:
1. Hentikan php artisan serve yang sedang berjalan dengan CTRL+C.
2. Ekstrak seluruh isi ZIP ini langsung ke D:\laragon\www\perpustakaan.
   Pastikan folder "patch" dan file "install-layout.ps1" berada di root proyek,
   sejajar dengan file "artisan".
3. Buka PowerShell 5.1:
   cd D:\laragon\www\perpustakaan
   powershell -ExecutionPolicy Bypass -File .\install-layout.ps1
4. Buka http://127.0.0.1:8000 lalu tekan CTRL+F5.

Yang diubah:
- Hanya resources/views/layouts/app.blade.php.
- Sidebar desktop stabil dengan lebar 220px.
- Navbar sejajar dengan sidebar dan mengisi ruang sampai tepi kanan.
- Tombol hamburger hanya muncul di layar kecil.
- Di mobile, tombol hamburger menggunakan pushmenu bawaan AdminLTE.
- Tema pink, halaman, controller, route, database, dan fitur lain tidak diubah.

Backup layout lama otomatis dibuat di storage/app/layout-backups.
