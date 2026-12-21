<!-- Tempel isi file ini ke README.md project lu (di bawah bagian Praktikum 11) -->

## Praktikum 12: Integrasi API dan Web Dinamis

### Endpoint
Base URL: `http://localhost/Lab10Web/api/artikel.php`

| Method | URL | Login | Body (JSON) | Sukses |
|---|---|---|---|---|
| GET | `/api/artikel.php` | tidak | - | 200 + daftar artikel |
| GET | `/api/artikel.php?id=5` | tidak | - | 200 + satu artikel / 404 |
| POST | `/api/artikel.php` | ya | `{"judul":"...","isi":"..."}` | 201 + id baru |
| PUT | `/api/artikel.php?id=5` | ya | `judul` dan `isi` wajib | 200 |
| PATCH | `/api/artikel.php?id=5` | ya | `judul` dan/atau `isi` | 200 |
| DELETE | `/api/artikel.php?id=5` | ya | - | 200 / 404 |

Request tulis (POST/PUT/PATCH/DELETE) wajib membawa header `X-Requested-With: XMLHttpRequest` (perlindungan CSRF dasar) dan cookie session login.

### Format Response
```json
{ "success": true, "data": [ { "id": 1, "judul": "Belajar API", "isi": "..." } ] }
{ "success": false, "message": "Judul dan isi wajib diisi" }
```

### Status HTTP yang Dipakai
200, 201, 400 (validasi/ID tidak valid), 401 (belum login), 403 (header keamanan tidak ada), 404 (data tidak ada), 405 (method tidak didukung), 500 (error server, pesan umum).

### File Baru/Berubah
- `api/artikel.php`, `assets/js/artikel-api.js`, `module/artikel/api-demo.php`
- `class/Database.php`: tambah `getAllArticles`, `getArticleById`, `createArticle`, `updateArticle`, `deleteArticle`
- `index.php`: route `artikel/api-demo`; `template/sidebar.php`: link Demo API

### Cara Menjalankan
1. Nyalakan Apache dan MySQL.
2. Buka `http://localhost/Lab10Web/artikel/api-demo`.
3. Login dulu (`/auth/login`) untuk mencoba tambah/ubah/hapus.

### Jawaban Pertanyaan Pemahaman
1. **API vs REST API:** API adalah antarmuka komunikasi antar perangkat lunak secara umum. REST API adalah API yang dirancang dengan gaya REST: berbasis resource, URL sebagai alamat resource, dan memakai method HTTP.
2. **Endpoint:** alamat (URL) resource yang menerima request, misalnya `GET /api/artikel.php`.
3. **GET/POST/PUT-PATCH/DELETE:** GET membaca data; POST membuat data baru; PUT mengganti seluruh resource; PATCH mengubah sebagian; DELETE menghapus.
4. **Kenapa JSON:** ringan, mudah dibaca manusia, berbasis teks, didukung hampir semua bahasa, dan langsung bisa diubah ke objek JavaScript.
5. **JSON vs form-urlencoded:** JSON mendukung struktur bersarang dan tipe data (angka, boolean, array) dan dibaca dari `php://input`; form-urlencoded berupa pasangan `key=value` datar dan terbaca di `$_POST`.
6. **Cek response.ok:** Fetch tidak melempar error untuk status 4xx/5xx; tanpa cek, error server bisa diproses seolah sukses.
7. **JSON.stringify() dan response.json():** `JSON.stringify()` mengubah objek JS jadi string JSON untuk dikirim; `response.json()` membaca body response dan mengubahnya jadi objek JS.
8. **Validasi POST di server:** validasi JavaScript bisa dilewati (misal lewat Postman/cURL), jadi server harus tetap memeriksa semua input.
9. **CSRF:** browser otomatis menyertakan cookie session pada request ke situs yang sama, sehingga situs jahat bisa memicu request atas nama pengguna yang sedang login. Perlu token CSRF atau header khusus.
10. **401, 403, 404, 500:** 401 belum login/autentikasi; 403 sudah dikenali tapi tidak berhak; 404 resource tidak ada; 500 kesalahan di server.

### Kendala dan Solusi
(Isi dengan kendala yang benar-benar lu alami.)

### Screenshot
(JSON endpoint, Network tab GET/POST, uji tanpa login, data di phpMyAdmin, penolakan input tidak valid)
