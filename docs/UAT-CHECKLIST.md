# UAT Checklist

| No | Modul | Skenario Pengujian | Hasil yang Diharapkan | Status | Catatan |
| --- | --- | --- | --- | --- | --- |
| 1 | Login | Admin login dengan email dan password valid | Admin diarahkan ke dashboard | PASS |  |
| 2 | Login | Staff login dengan email dan password valid | Staff diarahkan ke dashboard | PASS |  |
| 3 | Dashboard | Admin melihat kartu statistik | Total user, total laporan, dan laporan hari ini tampil benar | FAIL | Total laporan perlu diperiksa |
| 4 | User Management | Admin membuka list user | Admin melihat daftar user dan tombol tambah user | PASS |  |
| 5 | User Management | Admin menambah user baru | User baru tersimpan dengan role yang dipilih | PASS |  |
| 6 | User Management | Staff membuka menu user management | Staff mendapatkan halaman 403 | FAIL | Staff masih bisa akses |
| 7 | Laporan | User filter laporan berdasarkan tanggal awal dan akhir | Hanya laporan pada rentang tanggal yang tampil | FAIL | Filter tanggal tidak sesuai |
| 8 | Laporan | User filter laporan berdasarkan status | Hanya laporan dengan status terpilih yang tampil | PASS |  |
| 9 | Laporan | User export CSV laporan | CSV berisi header dan data laporan | FAIL | CSV hanya berisi header |
| 10 | Laporan | User tambah laporan dengan judul normal | Laporan tersimpan dan tampil di list | FAIL | Validasi judul terlalu pendek |
