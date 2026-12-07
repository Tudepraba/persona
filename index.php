<?php
// Mengambil data CV dari file JSON agar data dapat digunakan kembali oleh API.
$dataFile = __DIR__ . '/data/cv.json';
$cv = [];

if (is_file($dataFile)) {
    $json = file_get_contents($dataFile);
    $decoded = json_decode($json, true);
    if (is_array($decoded)) {
        $cv = $decoded;
    }
}

// Fungsi untuk mengamankan teks sebelum ditampilkan ke halaman HTML.
function e($value): string {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

$namaPanggilan = $cv['nama_panggilan'] ?? 'Tude Praba';
$nama = $cv['nama'] ?? 'I Putu Gwasty Praba Narsa';
$tentang = $cv['tentang'] ?? [];
$pendidikan = $cv['pendidikan'] ?? [];
$keahlian = $cv['keahlian'] ?? [];
$kontak = $cv['kontak'] ?? [];
$foto = $cv['foto'] ?? 'assets/img/foto-profil.jpg';
$email = $cv['email'] ?? '';
$telepon = $cv['telepon'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($namaPanggilan) ?> - Portofolio</title>
    <meta name="description" content="Portofolio <?= e($namaPanggilan) ?>, mahasiswa Sistem Komputer ITB STIKOM Bali.">
    <meta name="color-scheme" content="light dark">
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' fill='%232b3f9e'/%3E%3Ctext x='32' y='43' font-family='Arial,sans-serif' font-size='30' font-weight='700' fill='white' text-anchor='middle'%3ETP%3C/text%3E%3C/svg%3E">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <a class="skip-link" href="#konten">Langsung ke konten</a>

    <header class="site-header">
        <div class="container header-inner">
            <a class="logo" href="#hero"><?= e($namaPanggilan) ?></a>
            <nav aria-label="Navigasi utama">
                <ul>
                    <li><a href="#about">Tentang</a></li>
                    <li><a href="#pendidikan">Pendidikan</a></li>
                    <li><a href="#skills">Keahlian</a></li>
                    <li><a href="#contact">Kontak</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main id="konten">
        <section id="hero">
            <div class="container hero-grid">
                <figure class="photo">
                    <img src="<?= e($foto) ?>" alt="Foto <?= e($namaPanggilan) ?>" width="700" height="700">
                </figure>
                <div class="hero-text">
                    <h1>Data Diri</h1>
                    <ul class="rows data-diri">
                        <li><h3>Nama</h3><p><?= e($nama) ?></p></li>
                        <li><h3>Tempat/Tanggal Lahir</h3><p><?= e($cv['tempat_tanggal_lahir'] ?? '') ?></p></li>
                        <li><h3>Alamat</h3><p><?= e($cv['alamat'] ?? '') ?></p></li>
                        <li><h3>No. Telepon</h3><p><?= e($telepon) ?></p></li>
                        <li><h3>Email</h3><p><?= e($email) ?></p></li>
                    </ul>
                    <div class="actions">
                        <a href="#contact" class="btn btn-primary">Hubungi saya</a>
                        <a href="#skills" class="btn btn-ghost">Lihat keahlian</a>
                    </div>
                </div>
            </div>
        </section>

        <section id="about">
            <div class="container split">
                <h2>Tentang Saya</h2>
                <div class="prose">
                    <?php foreach ($tentang as $paragraf): ?>
                        <p><?= e($paragraf) ?></p>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section id="pendidikan">
            <div class="container split">
                <h2>Riwayat Pendidikan</h2>
                <ul class="rows">
                    <?php foreach ($pendidikan as $item): ?>
                        <li>
                            <h3><?= e($item['jenjang'] ?? '') ?></h3>
                            <p><?= e($item['institusi'] ?? '') ?>.</p>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </section>

        <section id="skills">
            <div class="container split">
                <h2>Keahlian</h2>
                <ul class="rows">
                    <?php foreach ($keahlian as $item): ?>
                        <li>
                            <h3><?= e($item['nama'] ?? '') ?></h3>
                            <p><?= e($item['deskripsi'] ?? '') ?></p>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </section>

        <section id="contact">
            <div class="container split">
                <h2>Kontak Saya</h2>
                <div>
                    <p class="prose-intro">Hubungi saya lewat salah satu kontak di bawah.</p>
                    <ul class="rows">
                        <li><h3>Email</h3><p><a href="mailto:<?= e($email) ?>"><?= e($email) ?></a></p></li>
                        <li><h3>LinkedIn</h3><p><a href="<?= e($kontak['linkedin'] ?? '#') ?>" target="_blank" rel="noopener">linkedin.com/in/tude-praba-6b4656257</a></p></li>
                        <li><h3>GitHub</h3><p><a href="<?= e($kontak['github'] ?? '#') ?>" target="_blank" rel="noopener">github.com/tudepraba</a></p></li>
                        <li><h3>Telepon</h3><p><a href="tel:+<?= e(preg_replace('/\D+/', '', $telepon)) ?>"><?= e($telepon) ?></a></p></li>
                    </ul>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container">
            <p>&copy; <?= date('Y') ?> <?= e($namaPanggilan) ?>.</p>
        </div>
    </footer>

    <script src="assets/js/script.js"></script>
</body>
</html>
