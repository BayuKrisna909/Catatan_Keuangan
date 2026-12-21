CATATAN KEUANGAN HARIAN - PHP + MYSQL (LARAGON)

FITUR
- Register dan login menggunakan database MySQL.
- Password disimpan menggunakan password_hash() dan diverifikasi dengan password_verify().
- Dashboard pemasukan, pengeluaran, saldo, dan sisa budget.
- Tambah dan hapus transaksi.
- Filter riwayat berdasarkan bulan.
- Pengaturan budget per bulan.
- Ringkasan cash flow harian.
- Data setiap akun dipisahkan berdasarkan user_id.

CARA MENJALANKAN DI LARAGON
1. Ekstrak folder ZIP ini.
2. Salin folder "catatan-keuangan-laragon" ke C:\laragon\www\
3. (Opsional) Ubah nama folder menjadi "catatan-keuangan".
4. Pastikan Apache dan MySQL aktif melalui Laragon (Start All).
5. Database db_catatan_keuangan sudah dibuat dari file SQL sebelumnya.
   Jika belum, impor file database.sql melalui HeidiSQL.
6. Buka config/database.php dan sesuaikan host, port, username, password jika berbeda.
   Default Laragon biasanya host 127.0.0.1, port 3306, user root, password kosong.
7. Buka browser:
   http://localhost/catatan-keuangan-laragon/
   atau jika folder diubah namanya:
   http://localhost/catatan-keuangan/
8. Pilih Daftar untuk membuat akun, lalu login.

CATATAN
- Jalankan melalui localhost, jangan membuka file PHP dengan double-click.
- Pastikan ekstensi PHP PDO MySQL aktif pada Laragon.
- Jika muncul error koneksi, cek config/database.php dan status MySQL.
- Gunakan password kuat. Ini project latihan lokal; untuk deployment publik perlu HTTPS,
  konfigurasi server yang aman, backup, dan penguatan keamanan tambahan.
