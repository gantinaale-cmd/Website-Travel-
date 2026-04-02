
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalana katampi</title>
    <!-- FAV ICON -->
     <link rel="shortcut icon" href="asset/Logo remove.png" type="image/x-icon">

     <!-- style css -->
      <link rel="stylesheet" href="dist/css/hamburgers.css">
      <link rel="stylesheet" href="dist/css/style.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!--AOS-->
      <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

      <!--JS-->
      <script src="dist/css/dist/js/index.js"></script>
</head>
<body id="beranda">
   <video autoplay muted loop playsinline id="myVideo" class="video-bg">
        <source src="asset/pemandangan.mp4" type="video/mp4">
    </video>
    <audio id="bgMusic" loop preload="auto" style="display:none;">
        <source src="asset/audio/Rahasia Hati.mp3" type="audio/mpeg">
        Your browser does not support the audio element.
    </audio>
    <button id="playMusicBtn" type="button" style="position:fixed;right:16px;bottom:16px;z-index:2000;padding:10px 14px;border:none;border-radius:999px;background:#00f0ff;color:#000;font-weight:700;cursor:pointer;display:none;">
        Putar Musik
    </button>
    <!--navbar-->
    <div class="navbar-wrapper">
        <div class="container">
            <div class="navbar-box">
                <div class="logo">
                    <h1>Kalana Katampi</h1>
                    </div>
                <button class="btn-hamburger" onclick="document.getElementById('menu').hidden ^= 1">☰</button>
                    <ul class="menu" id="menu" hidden>
                    <li><a href="#beranda">Beranda</a></li>
                    <li><a href="#tentang">Tentang</a></li>
                    <li><a href="#gunung">Gunung</a></li>
                    <li><a href="#kontak">Kontak</a></li>
                    <li><a href="#crew">Crew</a></li>
                    <li><a href="formulir.php" class="btn-login">Login</a></li>
                </ul>
            </div>
        </div>
    </div>
    <!--navbar-->

    <!--hero-->
    <div class="hero">
        <div class="container">
            <div class="hero-box">
                <h1>Selamat datang di web Kalana Katampi</h1>
                <p>Kalana Katampi adalah sebuah Basecamp Peradaban bagi mereka yang gelisah pada garis cakrawala. 
                    Bukan sekadar wadah informasi, tapi kompas bagi setiap jiwa yang percaya bahwa puncak hanyalah bonus, 
                    sementara perjalanan adalah guru yang paling tulus</p>
                <a href="#tentang">Lihat tentang kami</a>
            </div>
        </div>
    </div>
    <!--hero-->

    <!--tentang kami-->
    <div class="tentang" id="tentang">
        <div class="container">
            <div class="tentang-box">
                <div class="box">
                    <img src="asset/a raihan.jpg" alt="tentang image" class="img-hover">
                </div>
                <div class="box">
                    <h1>Tentang Kami</h1><br>
                    <p>Menjadi anak gunung bukan tentang seberapa banyak puncak yang sudah ditaklukkan, 
                        melainkan seberapa dalam ego berhasil ditundukkan. 
                        Kami adalah pejalan yang menemukan bisingnya kota terlalu sunyi, 
                        dan memilih mencari ketenangan di antara riuhnya angin lembah, 
                        dinginnya kabut, dan hangatnya api unggun. Bagi kami, puncak hanyalah bonus, 
                        sementara perjalanan pulang ke rumah dengan selamat adalah tujuan utama.</p>
                </div>
            </div>
        </div>
    </div>    
    <!--gunung-->
    <div class="gunung" id="gunung">
        <div class="container">
            <div class="gunung-box">
                <div class="box">
                    <img src="asset/bromo.jpg" alt="gunung image" class="img-hover">
                    <div class="desc">
                        <h2>Gunung Bromo</h2>
                    </div>
                </div>
                <div class="box">
                    <img src="asset/rinjani.jpeg" alt="gunung image" class="img-hover">
                    <div class="desc">
                        <h2>Gunung Rinjani</h2>
                    </div>
                </div>
                <div class="box">
                    <img src="asset/gunung lawu.jpg" alt="gunung image" class="img-hover">
                    <div class="desc">
                        <h2>Gunung Lawu</h2>
                    </div>
                </div>
                <div class="box">
                    <img src="asset/gunung ciremai.jpg" alt="gunung image" class="img-hover">
                    <div class="desc">
                        <h2>Gunung Ciremai</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>  
    <!--gunung-->
    
    <!--crew-->
    <div class="crew" id="crew">
        <div class="container">
            <div class="crew-box">
                <div class="box">
                    <img src="asset/pp kosong.jpg" alt="crew image" class="img-hover">
                    <div class="desc">
                        <h2>Katampi Raihan</h2>
                    </div>
                </div>
                <div class="box">
                    <img src="asset/pp kosong.jpg" alt="crew image" class="img-hover">
                    <div class="desc">
                        <h2>Katampi Rizky</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--footer-->
    <footer id="kontak">
        <div class="container">
            <div class="footer-box">
                <div class="box">
                    <h2>Social Media</h2>
                    <p>Ikuti update perjalanan dan kegiatan Kalana Katampi melalui kanal media sosial kami.</p>
                    <div class="social">
                            <a href="https://www.instagram.com/kalana_journey?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==">
                           <i class="fa-brands fa-instagram"></i>
                        </a>
                        <a href="#">
                           <i class="fa-brands fa-facebook"></i>
                        </a>
                        <a href="#">
                             <i class="fa-brands fa-tiktok"></i>
                        </a>
                    </div>
                </div>
                <div class="box">
                    <h2>Menu</h2>
                    <a href="#beranda">Beranda</a>
                    <a href="#tentang">Tentang Kami</a>
                    <a href="#gunung">Gunung</a>
                    <a href="#crew">Crew</a>
                    <a href="#kontak">Kontak</a>
                </div>
                <div class="box">
                    <h2>Kontak</h2>
                    <p>
                        <i class="fa-solid fa-envelope"></i> 
                        kalana.katampi@gmail.com
                    </p>
                    <p>
                        <i class="fa-solid fa-phone"></i> 
                        081-234-567-890 (Rizky Katampi)
                    </p>
                    <p>
                        <i class="fa-solid fa-location-pin"></i> 
                        Jl. Gatot Subroto No. 123, Kota Bandung, Indonesia
                    </p>
                </div>
            </div>
        </div>

        <div class="copyright">
            <p>&copy; 2026 Web Kalana Katampi. All rights reserved.</p>
        </div>
    </footer>

    <!--scroll up-->
    <a href="#beranda" class="scroll-up">
        <i class="fa-solid fa-arrow-up"></i>
    </a>
    <!--scroll up-->
    <script>
        const bgMusic = document.getElementById('bgMusic');
        const playMusicBtn = document.getElementById('playMusicBtn');
        let musicStarted = false;

        const tryPlayMusic = async () => {
            if (!bgMusic || musicStarted) return;

            try {
                bgMusic.volume = 0.6;
                await bgMusic.play();
                musicStarted = true;
                if (playMusicBtn) playMusicBtn.style.display = 'none';
            } catch (error) {
                if (playMusicBtn) playMusicBtn.style.display = 'inline-flex';
            }
        };

        document.addEventListener('DOMContentLoaded', tryPlayMusic);

        ['click', 'touchstart', 'keydown'].forEach((eventName) => {
            document.addEventListener(eventName, tryPlayMusic, { once: true });
        });

        if (playMusicBtn) {
            playMusicBtn.addEventListener('click', tryPlayMusic);
        }
    </script>
</body>
</html>




