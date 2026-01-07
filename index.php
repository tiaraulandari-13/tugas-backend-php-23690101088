<html>
    <head>
        <litle>Tekpen C</litle>
        <link rel="stylesheet" href="style.css" />
        <meta charset="UTF-8">
        <Meta name="viewport" content="width=device-width, initial-scale=1.0">
    </head>
    <body>
        <!-- welcome im tiara -->
        <header>
            <h1>Tiara Ulandari</h1>
            <p>Mahasiswa Universitas Muhammadiyah Bone | Prodi Teknologi Pendidikan Semester 5</p>
        </header>
        <nav>
            <ul>
                <li><a href="#">Tentang Saya</a></li>
                <li><a href="#">Artikel</a></li>
                <li><a href="#">Kontak</a></li>
            </ul>
        </nav>

        <div class="interaksi">
            <button id="themeBtn">Ubah Warna Tema</button>
            <button id="greetBtn">Sapa Saya</button>
            <p id="greeting"></p>
        </div>

        <main>
            <article>
                <header>
                    <h2>Tentang Saya</h2>
                    <p>Oleh Tiara Ulandari - 24 oktober 2025</p>
                </header>

                <p>Halo! Saya TIARA ULANDARI, mahasiswa Universitas Muhammadiyah Bone 
                dari Program Studi Teknologi Pendidikan semester 5.
                Saya memiliki ketertarikan pada dunia desain pembelajaran, fotografi, serta pengembangan media digital yang interaktif dan edukatif.</p>

                <figure>
                    <img src="tiara.jpeg" alt="Ilustrasi Web semantik" width="150" >
                    <figcaption>Tiara Ulandari | Nim :23690101088</figcaption>
                </figure>
                <footer>
                    <p>Tags: <a href="#">HTML</a>, <a href="#">Tutorial</a></p>
                </footer>
            </article>

            <article>
                <header>
                    <h2>Fakta Singkat</h2>
                    <p>Oleh Tiara Ulandari - 14 November 2025</p>
                </header>
                <p><ul>
                    <li>Suka mendesain menggunakan Canva </li>
                    <li>Gemar fotografi dan dokumentasi kegiatan 📸</li>
                </ul></p>
                <section id="keahlian">
            <h2>Keahlian</h2>

            <article>
                <h3>Desain Grafis</h3>
                <p>
                    Mampu membuat desain visual yang menarik menggunakan Canva.
            
                </p>
            </article>

            <article>
                <h3>Pengembangan Media Pembelajaran</h3>
                <p>
                    Terampil merancang dan mengembangkan media pembelajaran berbasis digital,
                    seperti video edukasi, presentasi interaktif, dan modul pembelajaran berbasis proyek.
                </p>
            </article>

        </section>
            </article>

            <aside>
                <h3>Artikel Lain</h3>
                <ul>
                    <li><a href="#">Cara pakai flexbox</a></li>
                    <li><a href="#">Mengenal CSS Grid</a></li>
                    
                </ul>
                
            </aside>
        </main>
        <section>
            <h2>Galeri proyek</h2>
            <div class="Grid-container">
                <div class="item">Gambar 1</div>
                <div class="item">Gambar 2</div>
                <div class="item">Gambar 3</div>
                <div class="item">Gambar 4</div>
            </div>
        </section>

         <section id="kontak-form">
            <h2>Hubungi Saya</h2>

            <form action="process.php" method="POST">
                <label>Nama</label><br>
                <input type="text" name="name" required><br><br>

                <label>Pesan</label><br>
                <textarea name="message" required></textarea><br><br>

                <button type="submit">Kirim Pesan</button>
            </form>
        </section>

        <footer id="kontak">
            <p>2025 Tiara ulandari | Mahasiswa Universitas Muhammadiyah Bone</p>
            <p>Email: <a href="mailto:tiaraulandari655@gmail.com">tiaraulandari@gmail.com</a></p>
            <p>Media Sosial:
                <a href="https://www.instagram.com/_tiiaaaara?utm_source=qr&igsh=MWhid2gybzd5dmk3Zw==">Instagram</a> |
                <a href="https://www.tiktok.com/@13.novmbr?_t=ZS-90x2x957LXA&_r=1">TikTok</a>
            </p>
            <p>&copy; 2025 Belajar Web</p>
        </footer>
        <script src="script.js"></script>
    </body>
</html>