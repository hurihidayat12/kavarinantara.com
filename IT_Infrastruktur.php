<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IT Infrastructure Services</title>
    <link rel="canonical" href="https://www.kavari.example/">
    <link rel="stylesheet" href="style/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
    <link rel="stylesheet" href="index.css">
</head>

<body>
    <style>
        :root {
            --primary-blue: #007BFF;
            --dark-blue: #0056b3;
            --light-gray: #f8f9fa;
            --dark-text: #343a40;
            --body-bg: #f4f7f6;
            --white: #ffffff;
            --shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            line-height: 1.7;
            color: var(--dark-text);
            background-color: var(--body-bg);
            overflow-x: hidden;
            /* Prevent horizontal scrollbar from animations */
        }

        .hero {
            background: linear-gradient(rgba(0, 123, 255, 0.75), rgba(0, 86, 179, 0.85)), url('/FOLDER KERJAAN/CODINGAN/Kavari Kreativ Nusantara/kavarikreasinusantara1.0/assets/teknologi.png') no-repeat center center/cover;
            height: 55vh;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: var(--white);
            padding: 0 20px;
        }

        .hero-content {
            max-width: 800px;
            animation: fadeIn 1.5s ease-in-out;
        }

        .hero h1 {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .hero .subtitle {
            font-size: 1.25rem;
            font-weight: 300;
            opacity: 0.9;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        .intro-section {
            text-align: center;
            max-width: 900px;
            margin: -80px auto 60px;
            padding: 30px 40px;
            background: var(--white);
            border-radius: 12px;
            box-shadow: var(--shadow);
            position: relative;
            z-index: 2;
            font-size: 1.1rem;
            line-height: 1.8;
        }

        .features-grid {
            display: grid;
            gap: 50px;
        }

        .feature-card {
            display: flex;
            align-items: center;
            gap: 50px;
            background: var(--white);
            padding: 40px;
            border-radius: 12px;
            box-shadow: var(--shadow);
        }

        .feature-card.reverse {
            flex-direction: row-reverse;
        }

        .feature-text,
        .feature-image {
            flex: 1;
        }

        .feature-image img {
            width: 100%;
            height: 350px;
            /* Enforce uniform height */
            border-radius: 10px;
            object-fit: cover;
        }

        .feature-text h2 {
            font-size: 1.75rem;
            font-weight: 600;
            color: var(--dark-blue);
            margin-bottom: 1rem;
        }

        .feature-text p {
            font-size: 1rem;
            margin-bottom: 1.5rem;
        }

        .feature-text ul {
            list-style: none;
            padding-left: 0;
        }

        .feature-text ul li {
            position: relative;
            padding-left: 25px;
            margin-bottom: 0.75rem;
        }

        .feature-text ul li::before {
            content: '✔';
            position: absolute;
            left: 0;
            top: 2px;
            color: var(--primary-blue);
            font-weight: bold;
        }

        footer {
            text-align: center;
            padding: 2rem 0;
            margin-top: 2rem;
            background-color: var(--white);
            color: #6c757d;
            font-size: 0.9rem;
        }

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .animated-section .feature-text {
            opacity: 0;
            transform: translateX(-50px);
            transition: opacity 0.8s ease-out, transform 0.8s ease-out;
        }

        .animated-section .feature-image {
            opacity: 0;
            transform: translateX(50px);
            transition: opacity 0.8s ease-out, transform 0.8s ease-out;
            transition-delay: 0.2s;
        }

        .animated-section.reverse .feature-text {
            transform: translateX(50px);
        }

        .animated-section.reverse .feature-image {
            transform: translateX(-50px);
        }

        .animated-section.is-visible .feature-text,
        .animated-section.is-visible .feature-image {
            opacity: 1;
            transform: translateX(0);
        }


        /* Responsive Design */
        @media (max-width: 992px) {
            .feature-card {
                flex-direction: column !important;
                /* Stack on smaller screens */
                gap: 30px;
                padding: 30px;
            }
        }

        @media (max-width: 768px) {
            .hero {
                height: 50vh;
            }

            .hero h1 {
                font-size: 2.5rem;
            }

            .hero .subtitle {
                font-size: 1rem;
            }

            .intro-section {
                margin: -60px auto 40px;
                padding: 25px;
                font-size: 1rem;
            }

            .container {
                padding: 20px 10px;
            }

            .feature-text h2 {
                font-size: 1.5rem;
            }
        }
    </style>

   <!-- header bagian -->
   <header class="main_menu">
     <?php include 'header.php'; ?>
    </header>
    <!-- header finish -->

    <main class="hero">
        <div class="hero-content">
            <h1>IT Infrastructure Services</h1>
            <p class="subtitle">Pengelolaan end-to-end fondasi teknologi agar sistem bisnis berjalan aman, stabil, dan
                efisien.</p>
        </div>
    </main>

    <main class="container">
        <section class="intro-section">
            <p>IT Infrastructure Services adalah layanan yang fokus pada pengelolaan menyeluruh (end-to-end) terhadap
                fondasi teknologi sebuah organisasi—mulai dari jaringan, server, penyimpanan, hingga integrasi dengan
                cloud—agar sistem bisnis bisa berjalan aman, stabil, dan efisien.</p>
        </section>

        <article class="features-grid">
            <!-- Feature 1: Secure Networking -->
            <section class="feature-card animated-section">
                <div class="feature-image">
                    <img src="/FOLDER KERJAAN/CODINGAN/Kavari Kreativ Nusantara/kavarikreasinusantara1.0/assets/keamanan_.jpeg"
                        alt="Secure Networking">
                </div>
                <div class="feature-text">
                    <h2>1. Secure Networking (Jaringan yang Aman)</h2>
                    <p>Bagian ini mencakup perancangan, implementasi, dan pemeliharaan jaringan yang terlindungi dari
                        serangan dan akses tidak sah. Tujuannya adalah memastikan data dan layanan tetap terlindungi,
                        sekaligus menjaga konektivitas tetap lancar.</p>
                    <ul>
                        <li>Segmentasi jaringan antara internal, server, dan guest/Wi-Fi.</li>
                        <li>Penggunaan firewall, VPN, IDS/IPS, dan network access control.</li>
                        <li>Penerapan enkripsi untuk komunikasi data antar cabang.</li>
                    </ul>
                </div>
            </section>

            <!-- Feature 2: Cloud Migration -->
            <section class="feature-card animated-section reverse">
                <div class="feature-image">
                    <img src="https://images.unsplash.com/photo-1549692520-acc6669e2f0c?q=80&w=1935&auto=format&fit=crop"
                        alt="Cloud Migration">
                </div>
                <div class="feature-text">
                    <h2>2. Cloud Migration (Migrasi ke Cloud)</h2>
                    <p>Proses memindahkan sistem, aplikasi, dan data dari infrastruktur on-premise ke platform cloud.
                        Hasilnya, organisasi bisa lebih fleksibel, mudah scale up/down, dan memanfaatkan layanan cloud
                        modern.</p>
                    <ul>
                        <li>Assessment kesiapan sistem dan pemilihan arsitektur cloud.</li>
                        <li>Perencanaan langkah migrasi agar minim downtime.</li>
                        <li>Optimasi biaya (cost optimization) dan keamanan pasca-migrasi.</li>
                    </ul>
                </div>
            </section>

            <!-- Feature 3: Server Optimization -->
            <section class="feature-card animated-section">
                <div class="feature-image">
                    <img src="/FOLDER KERJAAN/CODINGAN/Kavari Kreativ Nusantara/kavarikreasinusantara1.0/assets/Cara-Kerja-web-server.jpg"
                        alt="Server Optimization">
                </div>
                <div class="feature-text">
                    <h2>3. Server Optimization (Optimasi Server & Data Center)</h2>
                    <p>Berfokus pada peningkatan performa, ketersediaan, dan efisiensi resource untuk memastikan
                        aplikasi bisnis berjalan cepat, stabil, dan tidak boros biaya.</p>
                    <ul>
                        <li>Konsolidasi server (virtualization, containerization).</li>
                        <li>Tuning performa aplikasi dan database.</li>
                        <li>Penerapan monitoring, backup, dan high availability/failover.</li>
                    </ul>
                </div>
            </section>
        </article>
    </main>

    <!-- footer part start-->
    <footer class="footer-area">
     <?php include 'footer.php'; ?>
    </footer>
    <!-- footer part end-->

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const sections = document.querySelectorAll('.animated-section');

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.15
            });

            sections.forEach(section => {
                observer.observe(section);
            });
        });
    </script>
</body>

</html>