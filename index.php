<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Private Website | Aprian Rifaldi</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header>
        <div class="logo">Ian<span>Pages</span></div>
        <nav>
            <ul>
                <li><a href="#about">Tentang</a></li>
                <li><a href="#project">Proyek</a></li>
                <li><a href="#skills">Keahlian</a></li>
                <li><a href="#contact">Kontak</a></li>
            </ul>
        </nav>
    </header>

    <section class="hero">
        <div class="hero-text">
            <h1 class="slide-up">Hi, I'm <span>Ian Rifal S.Gpt</span></h1>
            <h2 class="typing-text">IAN RAJIN NGAJI</h2>
            <p class="fade-in">Saya seorang mahasiswa sistem informasi di Universitas Bung Karno.<br>
                Saya percaya teknologi dan otomotif punya satu kesamaan keduanya butuh ketelitian, inovasi, dan
                semangat untuk terus berkembang.
            </p>
            <a href="#contact" class="btn fade-in">Hubungi Saya</a>

            <div class="socials fade-in">
                <a href="https://www.tiktok.com/@ianrfld" target="_blank" class="social tiktok">
                    <img src="https://cdn-icons-png.flaticon.com/512/3046/3046121.png" alt="TikTok">
                </a>

                <a href="https://www.instagram.com/ianripal" target="_blank" class="social instagram">
                    <img src="https://cdn-icons-png.flaticon.com/512/733/733558.png" alt="Instagram">
                </a>

                <a href="https://www.facebook.com/aprianrifaldi" target="_blank" class="social facebook">
                    <img src="https://cdn-icons-png.flaticon.com/512/733/733547.png" alt="Facebook">
                </a>
            </div>
        </div>

        <div class="hero-img fade-in">
            <div class="hexagon">
                <img src="WhatsApp Image 2025-07-29 at 21.13.51.png" alt="Profil">
            </div>
        </div>
    </section>

    <section id="about" class="section">
        <h2>Tentang Saya</h2>
        <p>Saya adalah orang yang suka dengan otomotif terutama dibidang modifikasi, Untuk jaman sekarang modifikasi
            sudah menjadi
            makanan atau hiburan untuk saya, Rasanya ada kepuasan tersendiri saat
            kita melakukan hal apa yang kita sukai. Oleh sebab itu saya suka di dunia ini dan rasanya sulit untuk keluar
            dari zona ternyaman saya saat ini. MODIFIKASI ITU BUTUH DANA BUKAN MEMAKSAKAN DANA APALAGI SAMPE PINJOL</p>
    </section>

    <section id="project" class="section">
        <h2>Proyek Saya</h2>
        <div class="projects">
            <div class="card">
                <h3>CRUD Mahasiswa</h3>
                <p>Aplikasi manajemen data mahasiswa berbasis PHP & MySQL dengan SweetAlert dan desain modern.</p>
            </div>
            <div class="card">
                <h3>Website Toko Online</h3>
                <p>Sistem katalog produk dengan upload gambar dan fitur pencarian dinamis.</p>
            </div>
            <div class="card">
                <h3>Portofolio Pribadi</h3>
                <p>Website personal seperti ini untuk menampilkan karya dan pengalaman.</p>
            </div>
        </div>
    </section>

    <section id="skills" class="section">
        <h2>Keahlian</h2>
        <ul class="skills">
            <li>MENGHABISKAN UANG</li>
            <li>MEMODIFIKASI KENDARAAN</li>
            <li>MENGEDIT VIDEO</li>
            <li>MENGODING</li>
        </ul>
    </section>

    <section id="contact" class="section">
        <h2>HUBUNGI SAYA</h2>
        <form method="post" action="">
            <input type="text" name="nama" placeholder="Nama Anda" required>
            <input type="email" name="email" placeholder="Email Anda" required>
            <textarea name="pesan" placeholder="Tulis pesan..." required></textarea>
            <button type="submit" name="kirim">KIRIM</button>
        </form>

        <?php
        if (isset($_POST['kirim'])) {
            $nama = htmlspecialchars($_POST['nama']);
            echo "<p class='success fade-in'>MAKASIH BWANGG, $nama! PESANMU SUDAH SAMPAI DC CAKUNG😊</p>";
        }
        ?>
    </section>

    <footer>
        <p>© <?php echo date('Y'); ?> Aprian Rifaldi | @Ianripal.</p>
    </footer>
</body>

</html>