<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Governance & Compliance</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="canonical" href="https://www.kavari.example/">
    <link rel="stylesheet" href="style/style.css">
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
    <link rel="stylesheet" href="index.css">

    <style>
        :root {
            --primary-blue: #007BFF;
            --dark-blue: #0056b3;
            --light-gray: #f8f9fa;
            --dark-text: #343a40;
            --body-bg: #f4f7f6;
            --white: #ffffff;
            --shadow: 0 10px 30px rgba(0, 0, 0, 0.07);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            line-height: 1.8;
            color: var(--dark-text);
            background-color: var(--body-bg);
        }

        .hero {
            background: linear-gradient(rgba(0, 123, 255, 0.7), rgba(0, 86, 179, 0.8)), url('https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?q=80&w=2070&auto=format&fit=crop') no-repeat center center/cover;
            height: 60vh;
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
            margin: -80px auto 0;
            padding: 0 20px;
            position: relative;
            z-index: 2;
        }

        .content-card {
            background: var(--white);
            border-radius: 12px;
            padding: 40px 50px;
            box-shadow: var(--shadow);
        }

        .content-card section {
            margin-bottom: 2.5rem;
        }

        .content-card section:last-child {
            margin-bottom: 0;
        }

        .content-card h2 {
            font-size: 1.75rem;
            font-weight: 600;
            color: var(--dark-blue);
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid var(--primary-blue);
            display: inline-block;
        }

        .content-card p {
            font-size: 1rem;
            font-weight: 400;
            text-align: justify;
        }

        .content-card ul {
            list-style: none;
            padding-left: 10px;
            margin: 1.5rem 0;
        }

        .content-card ul li {
            position: relative;
            padding-left: 25px;
            margin-bottom: 0.75rem;
            font-size: 1rem;
        }

        .content-card ul li::before {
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

        .animated-section {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.8s ease-out, transform 0.8s ease-out;
        }

        .animated-section.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Responsive Design */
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

            .content-card {
                padding: 30px 25px;
            }

            .content-card h2 {
                font-size: 1.5rem;
            }

            .container {
                margin-top: -60px;
                padding: 0 10px;
            }
        }
    </style>
</head>

<body class="font-sans text-gray-800">
   <!-- header bagian -->
   <header class="main_menu">
     <?php include 'header.php'; ?>
    </header>
<!-- header finish -->

    <main class="hero">
        <div class="hero-content">
            <h1>Governance & Compliance</h1>
            <p class="subtitle">Compliance mapping and audits aligned to ISO 27001, NIST, and regional standards.</p>
        </div>
    </main>

    <main class="container">
        <article class="content-card">
            <section class="animated-section">
                <h2>Fondasi Keamanan Melalui Tata Kelola</h2>
                <p>
                    Governance & Compliance adalah fondasi yang memastikan keamanan informasi di organisasi tidak hanya
                    bergantung pada teknologi, tetapi juga didukung oleh tata kelola, kebijakan, dan kontrol yang jelas
                    serta dapat diaudit. Melalui layanan ini, organisasi dibantu untuk menata ulang kerangka kerja
                    keamanan informasi sehingga selaras dengan standar internasional seperti ISO/IEC 27001 dan NIST,
                    sekaligus mematuhi regulasi regional dan sektoral yang berlaku.
                </p>
            </section>

            <section class="animated-section">
                <h2>Compliance Mapping dan Analisis Kesenjangan</h2>
                <p>
                    Salah satu komponen utama layanan ini adalah compliance mapping. Pada tahap ini, kontrol yang sudah
                    berjalan di organisasi dipetakan terhadap persyaratan ISO 27001, NIST, dan regulasi lokal yang
                    relevan. Dari hasil pemetaan tersebut, terlihat dengan jelas area mana yang sudah sesuai, mana yang
                    belum memenuhi persyaratan, serta bagian yang sama sekali belum memiliki kontrol. Hasilnya disajikan
                    dalam bentuk gap analysis yang dilengkapi dengan rencana perbaikan (remediation plan) yang
                    terstruktur dan realistis, sehingga manajemen dapat memprioritaskan investasi dan inisiatif
                    perbaikan.
                </p>
            </section>

            <section class="animated-section">
                <h2>Audit dan Penilaian Kesiapan</h2>
                <p>
                    Di samping itu, kami juga melakukan audit dan readiness assessment untuk menilai tingkat kesiapan
                    organisasi sebelum memasuki audit sertifikasi ataupun pemeriksaan regulator. Proses ini tidak
                    sekadar memeriksa dokumen, tetapi juga menilai bagaimana kebijakan dan prosedur diimplementasikan di
                    lapangan melalui wawancara, observasi, dan sampling bukti. Tujuannya adalah memberikan gambaran yang
                    jujur dan komprehensif mengenai tingkat kepatuhan, termasuk risiko yang mungkin timbul jika celah
                    tersebut tidak segera ditangani.
                </p>
            </section>

            <section class="animated-section">
                <h2>Penguatan Kerangka Tata Kelola Berkelanjutan</h2>
                <p>
                    Untuk mendukung hal ini, Governance & Compliance juga membantu penguatan kerangka tata kelola
                    melalui penyusunan dan penyelarasan:
                </p>
                <ul>
                    <li>Kebijakan keamanan informasi dan tata kelola TI</li>
                    <li>Prosedur operasional standar (SOP) yang mudah dipahami dan diterapkan</li>
                    <li>Mekanisme pemantauan dan pelaporan kepatuhan yang terukur</li>
                </ul>
                <p>
                    Pendekatan ini memastikan bahwa organisasi tidak hanya “siap audit” pada satu titik waktu, tetapi
                    juga memiliki mekanisme yang berkelanjutan untuk menjaga kepatuhan dari tahun ke tahun.
                </p>
            </section>

            <section class="animated-section">
                <h2>Meningkatkan Kepercayaan dan Resiliensi Digital</h2>
                <p>
                    Bagi manajemen, layanan ini memberikan visibilitas yang lebih baik terhadap risiko dan kontrol yang
                    dimiliki organisasi. Bagi tim operasional, layanan ini menyediakan panduan yang jelas dalam
                    menjalankan aktivitas sehari-hari agar tetap sejalan dengan standar global dan regulasi lokal. Pada
                    akhirnya, tata kelola dan kepatuhan yang kuat akan meningkatkan kepercayaan pelanggan, mitra, dan
                    regulator, sekaligus memperkuat posisi organisasi dalam menghadapi tantangan keamanan di era
                    digital.
                </p>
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
                threshold: 0.1
            });

            sections.forEach(section => {
                observer.observe(section);
            });
        });
    </script>
</body>

</html>