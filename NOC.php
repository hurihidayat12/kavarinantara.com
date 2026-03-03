<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Network Operations Center (NOC) | Layanan Monitoring Jaringan 24/7</title>

    <!-- SEO Meta -->
    <meta name="description"
        content="Layanan Network Operations Center (NOC) 24/7 untuk monitoring jaringan, manajemen performa, dan respon insiden secara profesional dan real-time.">
    <meta name="keywords"
        content="NOC, Network Operations Center, Monitoring Jaringan, IT Monitoring, Manajemen Jaringan, Incident Response">
    <meta name="author" content="Kavari Kreasi Nusantara">
    <meta name="robots" content="index, follow">

    <!-- Open Graph -->
    <meta property="og:title" content="Network Operations Center (NOC)">
    <meta property="og:description" content="Monitoring dan manajemen jaringan 24/7 dengan tim profesional.">
    <meta property="og:type" content="website">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            line-height: 1.7;
            color: #333;
            background: #f8f9fa;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: auto;
        }

        /* HERO */
        .hero {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)),
                url('images/noc-hero.jpg') center/cover no-repeat;
            color: white;
            padding: 120px 0;
            text-align: center;
        }

        .hero h1 {
            font-size: 42px;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 18px;
            max-width: 700px;
            margin: auto;
        }

        /* SECTION */
        section {
            padding: 70px 0;
        }

        h2 {
            text-align: center;
            margin-bottom: 40px;
            font-weight: 700;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card h3 {
            margin-bottom: 15px;
        }

        /* IMAGE SECTION */
        .image-section {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 40px;
        }

        .image-section img {
            width: 100%;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .image-section div {
            flex: 1;
            min-width: 300px;
        }

        /* CTA */
        .cta {
            background: #0d3b66;
            color: white;
            text-align: center;
            padding: 80px 20px;
        }

        .cta h2 {
            margin-bottom: 20px;
        }

        .cta a {
            display: inline-block;
            margin-top: 20px;
            padding: 15px 30px;
            background: white;
            color: #0d3b66;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 600;
            transition: 0.3s;
        }

        .cta a:hover {
            background: #f1f1f1;
        }

        @media (max-width: 768px) {
            .hero h1 {
                font-size: 30px;
            }
        }
    </style>
</head>

<body>

    <!-- header bagian -->
   <header class="main_menu">
     <?php include 'header.php'; ?>
    </header>
    <!-- header finish -->

    <!-- HERO SECTION -->
    <section class="hero">
        <div class="container">
            <h1>Network Operations Center (NOC)</h1>
            <p>Solusi monitoring dan manajemen jaringan 24/7 untuk memastikan infrastruktur IT Anda berjalan optimal,
                aman, dan stabil setiap saat.</p>
        </div>
    </section>


    <!-- ABOUT NOC -->
    <section>
        <div class="container image-section">
            <div>
                <h2>Apa Itu NOC?</h2>
                <p>
                    Network Operations Center (NOC) adalah pusat kendali operasional jaringan yang bertanggung jawab
                    atas pemantauan,
                    pengelolaan, dan pemeliharaan infrastruktur jaringan secara real-time.
                </p>
                <p>
                    Tim NOC memastikan performa jaringan tetap optimal, meminimalkan downtime, dan merespon insiden
                    secara cepat dan efisien.
                </p>
            </div>
            <div>
                <img src="images/noc-room.jpg" alt="Tim Network Operations Center sedang monitoring jaringan">
            </div>
        </div>
    </section>


    <!-- LAYANAN -->
    <section style="background:#ffffff;">
        <div class="container">
            <h2>Layanan NOC Kami</h2>
            <div class="grid">
                <div class="card">
                    <h3>24/7 Network Monitoring</h3>
                    <p>Pemantauan jaringan sepanjang waktu untuk memastikan stabilitas dan ketersediaan sistem.</p>
                </div>
                <div class="card">
                    <h3>Performance Management</h3>
                    <p>Optimasi performa jaringan dan pemantauan SLA untuk memastikan kualitas layanan terbaik.</p>
                </div>
                <div class="card">
                    <h3>Incident & Fault Response</h3>
                    <p>Deteksi dan penanganan gangguan jaringan secara cepat dan terstruktur.</p>
                </div>
                <div class="card">
                    <h3>Reporting & Analysis</h3>
                    <p>Laporan rutin performa jaringan dan analisis tren untuk perencanaan strategis.</p>
                </div>
            </div>
        </div>
    </section>


    <!-- KEUNGGULAN -->
    <section>
        <div class="container">
            <h2>Mengapa Memilih Layanan NOC Kami?</h2>
            <div class="grid">
                <div class="card">
                    <h3>Tim Profesional</h3>
                    <p>Engineer berpengalaman dalam pengelolaan jaringan enterprise.</p>
                </div>
                <div class="card">
                    <h3>Teknologi Monitoring Modern</h3>
                    <p>Menggunakan tools monitoring canggih dengan sistem notifikasi real-time.</p>
                </div>
                <div class="card">
                    <h3>Response Cepat</h3>
                    <p>Proses eskalasi dan penyelesaian insiden yang cepat dan terdokumentasi.</p>
                </div>
            </div>
        </div>
    </section>


    <!-- CTA -->
    <section class="cta">
        <div class="container">
            <h2>Pastikan Jaringan Anda Selalu Optimal</h2>
            <p>Hubungi kami sekarang untuk konsultasi layanan Network Operations Center.</p>
            <a href="contact.html">Hubungi Kami</a>
        </div>
    </section>


   <!-- footer part start-->
    <footer class="footer-area">
     <?php include 'footer.php'; ?>
    </footer>
    <!-- footer part end-->

</body>

</html>