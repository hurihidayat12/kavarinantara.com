<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Panduan PCI DSS - Standar Keamanan Data</title>
  <meta name="description"
    content="Panduan lengkap mengenai standar keamanan data industri kartu pembayaran (PCI DSS).">

  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
    rel="stylesheet">

  <!-- Lucide Icons -->
  <!-- Lucide Icons -->
  <script src="https://unpkg.com/lucide@latest"></script>

  <style>
    body {
      font-family: 'Inter', sans-serif;
    }

    .no-scrollbar::-webkit-scrollbar {
      display: none;
    }

    .no-scrollbar {
      -ms-overflow-style: none;
      scrollbar-width: none;
    }

    /* Animation Utility Classes */
    .reveal {
      opacity: 0;
      transform: translateY(30px);
      transition: all 0.8s cubic-bezier(0.5, 0, 0, 1);
    }

    .reveal.active {
      opacity: 1;
      transform: translateY(0);
    }

    .delay-100 {
      transition-delay: 100ms;
    }

    .delay-200 {
      transition-delay: 200ms;
    }

    .delay-300 {
      transition-delay: 300ms;
    }
  </style>
  </script>

  <script>
    // Reveal on scroll
    document.addEventListener('DOMContentLoaded', function () {
      const reveals = document.querySelectorAll('.reveal');

      function revealOnScroll() {
        const windowHeight = window.innerHeight;
        reveals.forEach(reveal => {
          const elementTop = reveal.getBoundingClientRect().top;
          if (elementTop < windowHeight - 100) {
            reveal.classList.add('active');
          }
        });
      }

      window.addEventListener('scroll', revealOnScroll);
      revealOnScroll(); // Initial check
    });

    // Mobile menu toggle
    document.addEventListener('DOMContentLoaded', function () {
      const menuButton = document.getElementById('menuButton');
      const mobileMenu = document.getElementById('mobileMenu');
      const companyToggle = document.getElementById('companyToggle');
      const companyMenu = document.getElementById('companyMenu');
      const companyArrow = document.getElementById('companyArrow');

      menuButton.addEventListener('click', function () {
        mobileMenu.classList.toggle('hidden');
      });

      companyToggle.addEventListener('click', function () {
        companyMenu.classList.toggle('hidden');
        companyArrow.classList.toggle('rotate-180');
      });
    });
  </script>
  <script type="importmap">
{
  "imports": {
    "lucide-react": "https://esm.sh/lucide-react@^0.561.0",
    "react": "https://esm.sh/react@^19.2.3",
    "react/": "https://esm.sh/react@^19.2.3/",
    "framer-motion": "https://esm.sh/framer-motion@^12.23.26"
  }
}
</script>
</head>

<body class="bg-gray-50 text-slate-800 antialiased selection:bg-blue-100 selection:text-blue-900 overflow-x-hidden">
 
   <!-- header bagian -->
   <header class="main_menu">
     <?php include 'header.php'; ?>
    </header>
    <!-- header finish -->

  <!-- Hero Section -->
  <section id="intro" class="relative pt-20 pb-19 lg:pt-30 lg:pb-32 overflow-hidden">
    <!-- Background Shapes -->
    <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 bg-blue-100 rounded-full blur-3xl opacity-50 z-0"></div>
    <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-72 h-72 bg-indigo-100 rounded-full blur-3xl opacity-50 z-0">
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
      <div class="grid lg:grid-cols-2 gap-12 lg:gap-8 items-center">

        <!-- Text Content -->
        <div class="reveal">
          <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-blue-50 border border-blue-100 mb-6">
            <span class="flex h-2 w-2 rounded-full bg-blue-600 animate-pulse"></span>
            <span class="text-xs font-semibold text-blue-600 uppercase tracking-wide">Keamanan Data</span>
          </div>

          <h1 class="text-4xl lg:text-6xl font-extrabold text-slate-900 leading-tight mb-6">
            Standar Keamanan <br />
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-600">
              Transaksi Digital
            </span>
          </h1>

          <p class="text-lg text-slate-600 mb-8 leading-relaxed max-w-lg">
            PCI DSS (Payment Card Industry Data Security Standard) adalah standar keamanan global yang wajib dipatuhi
            untuk melindungi data kartu pembayaran dan mencegah pencurian identitas.
          </p>

          <div class="flex flex-col sm:flex-row gap-4">
            <a href="#requirements"
              class="group inline-flex justify-center items-center px-8 py-3.5 text-base font-semibold text-white bg-blue-600 rounded-full hover:bg-blue-700 transition-all shadow-lg shadow-blue-600/30">
              Lihat 12 Persyaratan
              <i data-lucide="chevron-right" class="ml-2 h-4 w-4 group-hover:translate-x-1 transition-transform"></i>
            </a>
            <a href="#steps"
              class="inline-flex justify-center items-center px-8 py-3.5 text-base font-semibold text-slate-700 bg-white border border-slate-200 rounded-full hover:bg-gray-50 hover:border-slate-300 transition-all">
              Cara Kepatuhan
            </a>
          </div>
        </div>

        <!-- Image Content -->
        <div class="reveal delay-200 relative">
          <div
            class="relative rounded-2xl overflow-hidden shadow-2xl border-4 border-white transform hover:scale-[1.02] transition-transform duration-700">
            <img src="assets/PCI2.png" alt="Technology Security" class="w-full h-auto object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>

            <!-- Floating Card 1 -->
            <div
              class="absolute bottom-6 left-6 right-6 bg-white/95 backdrop-blur-sm p-4 rounded-xl shadow-lg border border-white/20 animate-[bounce_3s_infinite]">
              <div class="flex items-center space-x-4">
                <div class="bg-green-100 p-3 rounded-full">
                  <i data-lucide="lock" class="h-6 w-6 text-green-600"></i>
                </div>
                <div>
                  <h3 class="font-bold text-slate-900">Enkripsi Tingkat Lanjut</h3>
                  <p class="text-xs text-slate-500">Melindungi setiap transaksi</p>
                </div>
              </div>
            </div>

            <!-- Floating Card 2 -->
            <div class="absolute top-6 right-6 bg-blue-600 text-white p-3 rounded-xl shadow-lg transform rotate-3">
              <i data-lucide="credit-card" class="h-6 w-6"></i>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- Protected Data Section -->
  <section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-16 reveal">
        <h2 class="text-3xl font-bold text-slate-900 mb-4">Apa yang Dilindungi?</h2>
        <p class="text-slate-600 max-w-2xl mx-auto">
          Fokus utama PCI DSS adalah mengamankan data pemegang kartu dari segala bentuk pencurian dan eksploitasi.
        </p>
      </div>

      <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Item 1 -->
        <div
          class="reveal delay-100 bg-slate-50 p-6 rounded-xl border border-slate-100 hover:shadow-lg hover:border-blue-200 transition-all group cursor-default">
          <div
            class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4 group-hover:bg-blue-600 transition-colors">
            <i data-lucide="database" class="h-6 w-6 text-blue-600 group-hover:text-white transition-colors"></i>
          </div>
          <h3 class="font-semibold text-slate-800">Nomor Kartu (PAN)</h3>
        </div>
        <!-- Item 2 -->
        <div
          class="reveal delay-200 bg-slate-50 p-6 rounded-xl border border-slate-100 hover:shadow-lg hover:border-blue-200 transition-all group cursor-default">
          <div
            class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4 group-hover:bg-blue-600 transition-colors">
            <i data-lucide="user" class="h-6 w-6 text-blue-600 group-hover:text-white transition-colors"></i>
          </div>
          <h3 class="font-semibold text-slate-800">Nama Pemegang</h3>
        </div>
        <!-- Item 3 -->
        <div
          class="reveal delay-300 bg-slate-50 p-6 rounded-xl border border-slate-100 hover:shadow-lg hover:border-blue-200 transition-all group cursor-default">
          <div
            class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4 group-hover:bg-blue-600 transition-colors">
            <i data-lucide="calendar" class="h-6 w-6 text-blue-600 group-hover:text-white transition-colors"></i>
          </div>
          <h3 class="font-semibold text-slate-800">Tanggal Kedaluwarsa</h3>
        </div>
        <!-- Item 4 -->
        <div
          class="reveal bg-slate-50 p-6 rounded-xl border border-slate-100 hover:shadow-lg hover:border-blue-200 transition-all group cursor-default">
          <div
            class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4 group-hover:bg-blue-600 transition-colors">
            <i data-lucide="key" class="h-6 w-6 text-blue-600 group-hover:text-white transition-colors"></i>
          </div>
          <h3 class="font-semibold text-slate-800">Kode CVV / Otentikasi</h3>
        </div>
      </div>
    </div>
  </section>

  <!-- Requirements Section -->
  <section id="requirements" class="py-24 bg-slate-50 relative overflow-hidden">
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-[0.03] pointer-events-none"
      style="background-image: radial-gradient(#4f46e5 1px, transparent 1px); background-size: 24px 24px;">
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
      <div class="max-w-3xl mb-16 reveal">
        <h2 class="text-3xl lg:text-4xl font-bold text-slate-900 mb-6">
          12 Persyaratan Utama
        </h2>
        <p class="text-lg text-slate-600">
          Standar ini dikelompokkan ke dalam enam tujuan besar untuk memastikan keamanan menyeluruh dari jaringan hingga
          kebijakan.
        </p>
      </div>

      <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
        <!-- Requirement 1 -->
        <div
          class="reveal delay-100 bg-white rounded-2xl p-8 hover:shadow-xl hover:shadow-blue-900/5 border border-transparent hover:border-blue-100 transition-all duration-300">
          <div class="flex items-center space-x-4 mb-6">
            <div class="p-3 bg-blue-100 rounded-xl text-blue-600">
              <i data-lucide="shield-check" class="w-8 h-8"></i>
            </div>
            <h3 class="text-xl font-bold text-slate-900">Membangun Jaringan Aman</h3>
          </div>
          <ul class="space-y-4">
            <li class="flex items-start text-slate-600">
              <i data-lucide="check-circle-2" class="w-5 h-5 text-green-500 mr-3 mt-0.5 flex-shrink-0"></i>
              <span class="text-sm leading-relaxed">Pasang dan pertahankan firewall.</span>
            </li>
            <li class="flex items-start text-slate-600">
              <i data-lucide="check-circle-2" class="w-5 h-5 text-green-500 mr-3 mt-0.5 flex-shrink-0"></i>
              <span class="text-sm leading-relaxed">Jangan gunakan password default.</span>
            </li>
          </ul>
        </div>

        <!-- Requirement 2 -->
        <div
          class="reveal delay-200 bg-white rounded-2xl p-8 hover:shadow-xl hover:shadow-blue-900/5 border border-transparent hover:border-blue-100 transition-all duration-300">
          <div class="flex items-center space-x-4 mb-6">
            <div class="p-3 bg-blue-100 rounded-xl text-blue-600">
              <i data-lucide="lock" class="w-8 h-8"></i>
            </div>
            <h3 class="text-xl font-bold text-slate-900">Lindungi Data Kartu</h3>
          </div>
          <ul class="space-y-4">
            <li class="flex items-start text-slate-600">
              <i data-lucide="check-circle-2" class="w-5 h-5 text-green-500 mr-3 mt-0.5 flex-shrink-0"></i>
              <span class="text-sm leading-relaxed">Enkripsi data yang disimpan.</span>
            </li>
            <li class="flex items-start text-slate-600">
              <i data-lucide="check-circle-2" class="w-5 h-5 text-green-500 mr-3 mt-0.5 flex-shrink-0"></i>
              <span class="text-sm leading-relaxed">Enkripsi transmisi data di publik.</span>
            </li>
          </ul>
        </div>

        <!-- Requirement 3 -->
        <div
          class="reveal delay-300 bg-white rounded-2xl p-8 hover:shadow-xl hover:shadow-blue-900/5 border border-transparent hover:border-blue-100 transition-all duration-300">
          <div class="flex items-center space-x-4 mb-6">
            <div class="p-3 bg-blue-100 rounded-xl text-blue-600">
              <i data-lucide="cpu" class="w-8 h-8"></i>
            </div>
            <h3 class="text-xl font-bold text-slate-900">Manajemen Kerentanan</h3>
          </div>
          <ul class="space-y-4">
            <li class="flex items-start text-slate-600">
              <i data-lucide="check-circle-2" class="w-5 h-5 text-green-500 mr-3 mt-0.5 flex-shrink-0"></i>
              <span class="text-sm leading-relaxed">Update antivirus secara rutin.</span>
            </li>
            <li class="flex items-start text-slate-600">
              <i data-lucide="check-circle-2" class="w-5 h-5 text-green-500 mr-3 mt-0.5 flex-shrink-0"></i>
              <span class="text-sm leading-relaxed">Kembangkan sistem yang aman.</span>
            </li>
          </ul>
        </div>

        <!-- Requirement 4 -->
        <div
          class="reveal bg-white rounded-2xl p-8 hover:shadow-xl hover:shadow-blue-900/5 border border-transparent hover:border-blue-100 transition-all duration-300">
          <div class="flex items-center space-x-4 mb-6">
            <div class="p-3 bg-blue-100 rounded-xl text-blue-600">
              <i data-lucide="users" class="w-8 h-8"></i>
            </div>
            <h3 class="text-xl font-bold text-slate-900">Kontrol Akses Ketat</h3>
          </div>
          <ul class="space-y-4">
            <li class="flex items-start text-slate-600">
              <i data-lucide="check-circle-2" class="w-5 h-5 text-green-500 mr-3 mt-0.5 flex-shrink-0"></i>
              <span class="text-sm leading-relaxed">Batasi akses sesuai kebutuhan.</span>
            </li>
            <li class="flex items-start text-slate-600">
              <i data-lucide="check-circle-2" class="w-5 h-5 text-green-500 mr-3 mt-0.5 flex-shrink-0"></i>
              <span class="text-sm leading-relaxed">Identifikasi setiap pengguna.</span>
            </li>
          </ul>
        </div>

        <!-- Requirement 5 -->
        <div
          class="reveal delay-100 bg-white rounded-2xl p-8 hover:shadow-xl hover:shadow-blue-900/5 border border-transparent hover:border-blue-100 transition-all duration-300">
          <div class="flex items-center space-x-4 mb-6">
            <div class="p-3 bg-blue-100 rounded-xl text-blue-600">
              <i data-lucide="activity" class="w-8 h-8"></i>
            </div>
            <h3 class="text-xl font-bold text-slate-900">Pemantauan Jaringan</h3>
          </div>
          <ul class="space-y-4">
            <li class="flex items-start text-slate-600">
              <i data-lucide="check-circle-2" class="w-5 h-5 text-green-500 mr-3 mt-0.5 flex-shrink-0"></i>
              <span class="text-sm leading-relaxed">Pantau semua akses jaringan.</span>
            </li>
            <li class="flex items-start text-slate-600">
              <i data-lucide="check-circle-2" class="w-5 h-5 text-green-500 mr-3 mt-0.5 flex-shrink-0"></i>
              <span class="text-sm leading-relaxed">Uji keamanan secara berkala.</span>
            </li>
          </ul>
        </div>

        <!-- Requirement 6 -->
        <div
          class="reveal delay-200 bg-white rounded-2xl p-8 hover:shadow-xl hover:shadow-blue-900/5 border border-transparent hover:border-blue-100 transition-all duration-300">
          <div class="flex items-center space-x-4 mb-6">
            <div class="p-3 bg-blue-100 rounded-xl text-blue-600">
              <i data-lucide="file-text" class="w-8 h-8"></i>
            </div>
            <h3 class="text-xl font-bold text-slate-900">Kebijakan Keamanan</h3>
          </div>
          <ul class="space-y-4">
            <li class="flex items-start text-slate-600">
              <i data-lucide="check-circle-2" class="w-5 h-5 text-green-500 mr-3 mt-0.5 flex-shrink-0"></i>
              <span class="text-sm leading-relaxed">Tetapkan kebijakan keamanan.</span>
            </li>
            <li class="flex items-start text-slate-600">
              <i data-lucide="check-circle-2" class="w-5 h-5 text-green-500 mr-3 mt-0.5 flex-shrink-0"></i>
              <span class="text-sm leading-relaxed">Manajemen risiko berkelanjutan.</span>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- Benefits Section -->
  <section id="benefits" class="py-24 bg-blue-900 text-white overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid lg:grid-cols-2 gap-16 items-stretch">
        <div class="reveal h-full flex flex-col">
          <h2 class="text-3xl lg:text-4xl font-bold mb-6">
            Mengapa PCI DSS Penting?
          </h2>
          <p class="text-blue-100 text-lg mb-8 leading-relaxed">
            Penerapan standar ini bukan hanya sekadar kepatuhan, tetapi investasi vital untuk keberlangsungan bisnis dan
            kepercayaan jangka panjang.
          </p>
          <div class="rounded-2xl overflow-hidden shadow-2xl border-4 border-blue-800">
            <img src="assets/DSS.jpg" alt="Cyber Security"
              class="w-full h-auto object-cover opacity-90 transform hover:scale-105 transition-transform duration-700">
          </div>
        </div>

        <div class="grid gap-6">
          <!-- Benefit 1 -->
          <div
            class="reveal delay-100 bg-blue-800/50 backdrop-blur-sm p-6 rounded-xl border border-blue-700 hover:bg-blue-800 transition-colors">
            <div class="flex items-start">
              <div class="flex-shrink-0">
                <i data-lucide="shield-check" class="h-8 w-8 text-blue-300"></i>
              </div>
              <div class="ml-5">
                <h3 class="text-xl font-semibold text-white mb-2">Melindungi Data</h3>
                <p class="text-blue-200">Melindungi Cardholder Data dan sensitive authentication data melalui
                  encryption, access control, dan monitoring yang terstandar.</p>
              </div>
            </div>
          </div>
          <!-- Benefit 2 -->
          <div
            class="reveal delay-200 bg-blue-800/50 backdrop-blur-sm p-6 rounded-xl border border-blue-700 hover:bg-blue-800 transition-colors">
            <div class="flex items-start">
              <div class="flex-shrink-0">
                <i data-lucide="alert-triangle" class="h-8 w-8 text-blue-300"></i>
              </div>
              <div class="ml-5">
                <h3 class="text-xl font-semibold text-white mb-2">Mengurangi Penipuan</h3>
                <p class="text-blue-200">Memperkuat kontrol transaksi dan keamanan sistem untuk menekan risiko fraud,
                  account takeover, dan penyalahgunaan data kartu.</p>
              </div>
            </div>
          </div>
          <!-- Benefit 3 -->
          <div
            class="reveal delay-300 bg-blue-800/50 backdrop-blur-sm p-6 rounded-xl border border-blue-700 hover:bg-blue-800 transition-colors">
            <div class="flex items-start">
              <div class="flex-shrink-0">
                <i data-lucide="trending-up" class="h-8 w-8 text-blue-300"></i>
              </div>
              <div class="ml-5">
                <h3 class="text-xl font-semibold text-white mb-2">Kepercayaan</h3>
                <p class="text-blue-200">Meningkatkan trust dari pelanggan dan mitra payment dengan menunjukkan komitmen
                  compliance dan audit readiness yang konsisten.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Steps Section -->
  <section id="steps" class="py-24 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-16 reveal">
        <span class="text-blue-600 font-semibold tracking-wider uppercase text-sm">Roadmap</span>
        <h2 class="text-3xl lg:text-4xl font-bold text-slate-900 mt-2">
          Tahapan Menuju Kepatuhan
        </h2>
      </div>

      <div class="relative">
        <!-- Connecting Line (Desktop) -->
        <div class="hidden md:block absolute top-1/2 left-0 w-full h-0.5 bg-gray-200 -translate-y-1/2 z-0"></div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 relative z-10">
          <!-- Step 1 -->
          <div class="reveal delay-100 group relative">
            <div
              class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 h-full flex flex-col items-center text-center transition-all duration-300 hover:-translate-y-2 hover:shadow-lg hover:border-blue-200">
              <div
                class="w-12 h-12 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-xl mb-6 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                1</div>
              <h3 class="text-lg font-bold text-slate-900 mb-3">Menilai Lingkungan</h3>
              <p class="text-sm text-slate-600 leading-relaxed">Identifikasi sistem yang menyimpan dan memproses data.
              </p>
            </div>
          </div>
          <!-- Step 2 -->
          <div class="reveal delay-200 group relative">
            <div
              class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 h-full flex flex-col items-center text-center transition-all duration-300 hover:-translate-y-2 hover:shadow-lg hover:border-blue-200">
              <div
                class="w-12 h-12 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-xl mb-6 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                2</div>
              <h3 class="text-lg font-bold text-slate-900 mb-3">Implementasi Kontrol</h3>
              <p class="text-sm text-slate-600 leading-relaxed">Terapkan enkripsi dan kebijakan sesuai persyaratan.</p>
            </div>
          </div>
          <!-- Step 3 -->
          <div class="reveal delay-300 group relative">
            <div
              class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 h-full flex flex-col items-center text-center transition-all duration-300 hover:-translate-y-2 hover:shadow-lg hover:border-blue-200">
              <div
                class="w-12 h-12 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-xl mb-6 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                3</div>
              <h3 class="text-lg font-bold text-slate-900 mb-3">Uji Kepatuhan</h3>
              <p class="text-sm text-slate-600 leading-relaxed">Lakukan audit untuk memverifikasi standar terpenuhi.</p>
            </div>
          </div>
          <!-- Step 4 -->
          <div class="reveal group relative">
            <div
              class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 h-full flex flex-col items-center text-center transition-all duration-300 hover:-translate-y-2 hover:shadow-lg hover:border-blue-200">
              <div
                class="w-12 h-12 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-xl mb-6 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                4</div>
              <h3 class="text-lg font-bold text-slate-900 mb-3">Pelaporan</h3>
              <p class="text-sm text-slate-600 leading-relaxed">Ajukan laporan (SAQ/ROC) ke lembaga terkait.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>


<!-- footer part start-->
    <footer class="footer-area">
     <?php include 'footer.php'; ?>
    </footer>
    <!-- footer part end-->>

  <!-- Interactive Scripts -->
  <script>
    // Initialize Lucide Icons
    lucide.createIcons();

    // Navbar Scroll Effect
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
      if (window.scrollY > 20) {
        navbar.classList.add('bg-white/90', 'backdrop-blur-md', 'shadow-sm', 'py-4');
        navbar.classList.remove('bg-transparent', 'py-6');
      } else {
        navbar.classList.remove('bg-white/90', 'backdrop-blur-md', 'shadow-sm', 'py-4');
        navbar.classList.add('bg-transparent', 'py-6');
      }
    });

    // Mobile Menu Toggle
    const mobileBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    const mobileLinks = document.querySelectorAll('.mobile-link');

    mobileBtn.addEventListener('click', () => {
      mobileMenu.classList.toggle('hidden');
      // Update icon based on state (optional simple toggle)
    });

    mobileLinks.forEach(link => {
      link.addEventListener('click', () => {
        mobileMenu.classList.add('hidden');
      });
    });

    // Scroll Animation (Intersection Observer)
    const observerOptions = {
      root: null,
      rootMargin: '0px',
      threshold: 0.1
    };

    const observer = new IntersectionObserver((entries, observer) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('active');
          observer.unobserve(entry.target);
        }
      });
    }, observerOptions);

    document.querySelectorAll('.reveal').forEach((el) => {
      observer.observe(el);
    });
  </script>
</body>

</html>