<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Website Development & Security</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="canonical" href="https://www.kavari.example/">
  <style>
    /* Custom scrollbar for a modern look */
    /* Hero Section */
    /* Hero Section */
    .hero {
      position: relative;
      color: var(--white);
      min-height: 60vh;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      overflow: hidden;
    }

    .hero .bg-overlay {
      position: absolute;
      inset: 0;
      background-image: url('assets/Cara-Kerja-web-server.jpg');
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
      filter: grayscale(1) blur(2px);
      transform: scale(1.1);
    }

    .hero .color-overlay {
      position: absolute;
      inset: 0;
      background-color: var(--brand-blue-900);
      opacity: 0.7;
    }

    .hero .gradient-overlay {
      position: absolute;
      inset: 0;
      background-image: radial-gradient(circle, transparent, rgba(37, 76, 182, 0.8));
    }

    .hero .hero-content {
      position: relative;
      animation: fadeInUp 1s ease-out forwards;
    }

    .hero h1 {
      font-size: 2.25rem;
      font-weight: 800;
      line-height: 1.2;
      letter-spacing: -0.025em;
      margin-bottom: 1rem;
    }

    .hero p {
      font-size: 1.125rem;
      color: var(--brand-blue-200);
      max-width: 48rem;
      margin: auto;
    }

    @media (min-width: 768px) {
      .hero {
        min-height: 70vh;
      }

      .hero h1 {
        font-size: 3.75rem;
      }

      .hero p {
        font-size: 1.5rem;
      }
    }

    ::-webkit-scrollbar {
      width: 8px;
    }

    ::-webkit-scrollbar-track {
      background: #f1f5f9;
      /* slate-100 */
    }

    ::-webkit-scrollbar-thumb {
      background: #3b82f6;
      /* blue-500 */
      border-radius: 4px;
    }

    ::-webkit-scrollbar-thumb:hover {
      background: #2563eb;
      /* blue-600 */
    }

    html {
      scroll-behavior: smooth;
    }
  </style>
</head>

<body class="bg-slate-50 text-slate-800 font-sans antialiased">

   <!-- header bagian -->
   <header class="main_menu">
     <?php include 'header.php'; ?>
    </header>
    <!-- header finish -->

  <!-- MAIN CONTENT -->
  <main>

    <section class="hero">
      <div class="bg-overlay"></div>
      <div class="color-overlay"></div>
      <div class="gradient-overlay"></div>
      <div class="container hero-content text-center text-white px-4">
        <h1> Website Development & Security</h1>
        <p> Modern, Secure, and SEO-Optimized Websites Built with Cybersecurity Best Practices.</p>
      </div>
    </section>

    <!-- Why Important Section -->
    <section id="why" class="py-16 sm:py-20 bg-slate-50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
          <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">Mengapa Website
            Development & Security Penting?</h2>
          <p class="mt-4 max-w-3xl mx-auto text-lg text-slate-600 justify-center ">Di era digital saat ini, website
            bukan
            hanya elemen identitas bisnis—tetapi juga aset kritis yang harus aman, cepat, dan mudah
            ditemukan oleh pelanggan. Website Development & Security berfokus pada pembangunan situs modern
            yang tidak hanya menarik secara visual, tetapi juga dirancang dengan standar keamanan tinggi
            serta dioptimalkan untuk performa dan SEO.</p>
        </div>
        <div class="grid md:grid-cols-3 gap-10">
          <div
            class="bg-white rounded-xl shadow-lg p-6 flex flex-col items-start space-y-4 hover:shadow-blue-400 hover:-translate-y-2 transition-all duration-300 border border-gray-100 h-full hover:border-blue-300">
            <div class="bg-blue-100 text-blue-600 rounded-xl w-14 h-14 flex items-center justify-center mb-6">
              <svg xmlns="http://www.w.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor" class="w-8 h-8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 22s8-4 8-10V6l-8-3-8 3v6c0 6 8 10 8 10" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4" />
              </svg>
            </div>
            <h3 class="text-xl font-bold text-slate-900 mb-3">Keamanan Adalah Prioritas</h3>
            <p class="text-slate-600">Melindungi data pengguna, menjaga reputasi perusahaan, dan memenuhi
              standar regulasi dari ancaman seperti SQL injection dan ransomware.</p>
          </div>
          <div
            class="bg-white rounded-xl shadow-lg p-6 flex flex-col items-start space-y-4 hover:shadow-blue-400 hover:-translate-y-2 transition-all duration-300 border border-gray-100 h-full hover:border-blue-300">
            <div class="bg-blue-100 text-blue-600 rounded-xl w-14 h-14 flex items-center justify-center mb-6">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor" class="w-8 h-8">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
              </svg>
            </div>
            <h3 class="text-xl font-bold text-slate-900 mb-3">Performa Meningkatkan Kepercayaan</h3>
            <p class="text-slate-600">Website yang cepat, stabil, dan responsif di berbagai perangkat akan
              meningkatkan kredibilitas dan kenyamanan pengguna.</p>
          </div>
          <div
            class="bg-white rounded-xl shadow-lg p-6 flex flex-col items-start space-y-4 hover:shadow-blue-400 hover:-translate-y-2 transition-all duration-300 border border-gray-100 h-full hover:border-blue-300">
            <div class="bg-blue-100 text-blue-600 rounded-xl w-14 h-14 flex items-center justify-center mb-6">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor" class="w-8 h-8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l2 4 4 2-4 2-2 4-2-4-4-2 4-2 2-4z" />
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M18 16l1 2 2 1-2 1-1 2-1-2-2-1 2-1 1-2zM6 16l.8 1.6L8.5 19l-1.7.4L6 21l-.8-1.6L3.5 19l1.7-.4L6 16z" />
              </svg>
            </div>
            <h3 class="text-xl font-bold text-slate-900 mb-3">SEO Menentukan Visibilitas</h3>
            <p class="text-slate-600">Dengan optimasi SEO on-page dan teknis, website Anda akan lebih mudah
              ditemukan di mesin pencari dan mendapatkan trafik organik.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="py-16 sm:py-20 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
          <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">Layanan Utama Kami
          </h2>
          <p class="mt-4 max-w-2xl mx-auto text-lg text-slate-600">Solusi terintegrasi untuk website yang
            andal, aman, dan berkinerja tinggi.</p>
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
          <!-- Service Card 1 -->
          <div
            class="bg-slate-50 p-8 rounded-2xl border border-slate-200 shadow-md hover:shadow-blue-400 transition-all duration-300">
            <h3 class="text-xl font-bold text-slate-900 mb-3">Custom Website Development</h3>
            <p class="text-slate-600">Desain UI/UX modern dan responsif menggunakan framework terbaru
              (React, Next.js, Laravel) sesuai kebutuhan bisnis.</p>
          </div>
          <!-- Service Card 2 -->
          <div
            class="bg-slate-50 p-8 rounded-2xl border border-slate-200 shadow-md hover:shadow-blue-400 transition-all duration-300">
            <h3 class="text-xl font-bold text-slate-900 mb-3">Secure Website Architecture</h3>
            <p class="text-slate-600">Penerapan standar keamanan seperti input validation, HTTPS, dan
              perlindungan terhadap XSS & SQL injection.</p>
          </div>
          <!-- Service Card 3 -->
          <div
            class="bg-slate-50 p-8 rounded-2xl border border-slate-200 shadow-md hover:shadow-blue-400 transition-all duration-300">
            <h3 class="text-xl font-bold text-slate-900 mb-3">Performance Optimization</h3>
            <p class="text-slate-600">Optimasi kecepatan melalui CDN, caching, minifikasi aset, dan
              perbaikan Core Web Vitals untuk pengalaman pengguna terbaik.</p>
          </div>
          <!-- Service Card 4 -->
          <div
            class="bg-slate-50 p-8 rounded-2xl border border-slate-200 shadow-md hover:shadow-blue-400 transition-all duration-300">
            <h3 class="text-xl font-bold text-slate-900 mb-3">SEO Optimization</h3>
            <p class="text-slate-600">Implementasi SEO teknis dan on-page, termasuk keyword, sitemap, schema
              markup, dan struktur metadata.</p>
          </div>
          <!-- Service Card 5 -->
          <div
            class="bg-slate-50 p-8 rounded-2xl border border-slate-200 shadow-md hover:shadow-blue-400 transition-all duration-300">
            <h3 class="text-xl font-bold text-slate-900 mb-3">Monitoring & Prevention</h3>
            <p class="text-slate-600">Layanan monitoring uptime 24/7, pemindaian kerentanan otomatis, serta
              manajemen backup & restore.</p>
          </div>
          <!-- Service Card 6 (Placeholder) -->
          <div
            class="bg-slate-50 p-8 rounded-2xl border border-slate-200 shadow-md hover:shadow-blue-400 transition-all duration-300">
            <h3 class="text-xl font-bold text-blue-800 mb-3">Dan Lainnya...</h3>
            <p class="text-blue-700">Kami menyediakan solusi yang dapat disesuaikan untuk tantangan unik
              Anda.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Benefits Section -->
    <section id="benefits" class="py-16 sm:py-20 bg-slate-50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
          <div>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">Keuntungan bagi
              Bisnis Anda</h2>
            <p class="mt-4 text-lg text-slate-600">Investasi pada website yang aman dan modern adalah
              investasi untuk masa depan bisnis Anda.</p>
            <ul class="mt-8 space-y-4">
              <li class="flex items-start">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                  class="h-6 w-6 text-blue-500 mr-3 mt-1 flex-shrink-0" fill="none" stroke="currentColor"
                  stroke-width="1.5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
                <span class="text-slate-600">Website modern dan profesional yang meningkatkan
                  kepercayaan pengguna.</span>
              </li>
              <li class="flex items-start">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                  class="h-6 w-6 text-blue-500 mr-3 mt-1 flex-shrink-0" fill="none" stroke="currentColor"
                  stroke-width="1.5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
                <span class="text-slate-600">Perlindungan berlapis dari ancaman siber yang
                  berkembang.</span>
              </li>
              <li class="flex items-start">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                  class="h-6 w-6 text-blue-500 mr-3 mt-1 flex-shrink-0" fill="none" stroke="currentColor"
                  stroke-width="1.5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
                <span class="text-slate-600">Optimasi SEO untuk menjangkau lebih banyak pelanggan
                  potensial.</span>
              </li>
              <li class="flex items-start">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                  class="h-6 w-6 text-blue-500 mr-3 mt-1 flex-shrink-0" fill="none" stroke="currentColor"
                  stroke-width="1.5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
                <span class="text-slate-600">Skalabilitas tinggi, siap untuk berkembang bersama bisnis
                  Anda.</span>
              </li>
              <li class="flex items-start">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                  class="h-6 w-6 text-blue-500 mr-3 mt-1 flex-shrink-0" fill="none" stroke="currentColor"
                  stroke-width="1.5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
                <span class="text-slate-600">Kinerja cepat dan stabil untuk pengalaman pengguna
                  terbaik.</span>
              </li>
            </ul>
          </div>
          <div class="hidden lg:block">
            <img src="assets/Cara-Kerja-web-server.jpg" alt="Professional business website"
              class="rounded-2xl shadow-xl w-full h-full object-cover" />
          </div>
        </div>
      </div>
    </section>
  </main>

  <!-- footer part start-->
    <footer class="footer-area">
     <?php include 'footer.php'; ?>
    </footer>
    <!-- footer part end-->

  <script>
    // JavaScript for header scroll effect
    const header = document.getElementById('page-header');
    const logoText = header.querySelector('span');
    const logoIcon = header.querySelector('svg');
    const navLinks = header.querySelectorAll('nav a');

    const handleScroll = () => {
      const isScrolled = window.scrollY > 10;

      header.classList.toggle('bg-white/80', isScrolled);
      header.classList.toggle('backdrop-blur-sm', isScrolled);
      header.classList.toggle('shadow-md', isScrolled);
      header.classList.toggle('bg-transparent', !isScrolled);

      logoText.classList.toggle('text-white', !isScrolled);
      logoText.classList.toggle('text-slate-800', isScrolled);

      logoIcon.classList.toggle('text-white', !isScrolled);
      logoIcon.classList.toggle('text-blue-600', isScrolled);

      navLinks.forEach(link => {
        link.classList.toggle('text-slate-300', !isScrolled);
        link.classList.toggle('hover:text-white', !isScrolled);
        link.classList.toggle('text-slate-600', isScrolled);
        link.classList.toggle('hover:text-blue-600', isScrolled);
      });
    };
    window.addEventListener('scroll', handleScroll);

    // Set current year in footer
    document.querySelector('footer p').innerHTML = `&copy; ${new Date().getFullYear()} DevSec. All rights reserved.`;
  </script>
</body>

</html>