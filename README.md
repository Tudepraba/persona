# Tude Praba — Portfolio + GET API

Project ini menggunakan website portofolio dari arsip `persona-main` yang diberikan, termasuk foto, CSS, JavaScript, dan HTML aslinya. Ditambahkan backend Node.js + Express untuk kebutuhan endpoint GET API.

## Struktur project

```text
persona-main/
├── index.html
├── assets/
│   ├── css/style.css
│   ├── js/script.js
│   └── img/foto-profil.jpg
├── data/
│   └── cv.json
├── server.js
├── package.json
├── .gitignore
└── README.md
```

## Menjalankan website dan API di VS Code

1. Install Node.js.
2. Extract ZIP, lalu buka folder `persona-main` di VS Code.
3. Buka Terminal pada folder tersebut.
4. Jalankan:

```bash
npm install
npm start
```

5. Buka website: http://localhost:3000
6. Endpoint GET API CV: http://localhost:3000/api/cv

## Uji menggunakan Postman

- Method: `GET`
- URL: `http://localhost:3000/api/cv`
- Klik **Send**
- Hasil yang diharapkan: `200 OK` dengan data profil dalam format JSON.

Endpoint pemeriksaan server:
- Method: `GET`
- URL: `http://localhost:3000/api/health`

## Upload ke GitHub

1. Buat repository baru di GitHub.
2. Upload seluruh isi folder `persona-main` ke repository (bukan hanya ZIP).
3. Commit perubahan.
4. Untuk menerbitkan website statis: buka **Settings → Pages**.
5. Pilih **Deploy from a branch**, branch `main`, folder `/ (root)`, lalu Save.

**Penting:** GitHub Pages hanya meng-host file statis HTML, CSS, JavaScript, gambar, dan JSON. GitHub Pages tidak menjalankan Node.js/Express. Website bisa tampil di GitHub Pages, tetapi endpoint Express `/api/cv` harus diuji secara lokal atau di-deploy ke layanan hosting yang mendukung Node.js. Jika hanya perlu file JSON statis di GitHub Pages, data juga tersedia di `data/cv.json`.

## Mengubah data API

Edit `data/cv.json`, lalu simpan. Endpoint Express akan membaca data tersebut saat server dijalankan ulang.

## Catatan privasi

Situs memuat informasi kontak dan data pribadi dari file yang diberikan. Periksa kembali informasi yang memang ingin dipublikasikan sebelum membuat repository GitHub menjadi Public.
