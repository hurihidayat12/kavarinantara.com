<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>ISO 27001 Roadmap | Kavari</title>
  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Lucide Icons -->
  <script src="https://unpkg.com/lucide@latest"></script>
  <!-- Google Fonts: Plus Jakarta Sans for headings, Inter for body, JetBrains Mono for accents -->
  <link
    href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap"
    rel="stylesheet">

  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Inter', 'sans-serif'],
            display: ['Plus Jakarta Sans', 'sans-serif'],
            mono: ['JetBrains Mono', 'monospace'],
          },
          colors: {
            brand: {
              50: '#f0f9ff',
              100: '#e0f2fe',
              500: '#0ea5e9', // Sky blue
              600: '#0284c7',
              700: '#0369a1',
              900: '#0c4a6e',
              accent: '#00f0ff', // Electric Cyan
            }
          },
          backgroundImage: {
            'grid-pattern': "linear-gradient(to right, #f1f5f9 1px, transparent 1px), linear-gradient(to bottom, #f1f5f9 1px, transparent 1px)",
          }
        }
      }
    }
  </script>
  <style>
    body {
      background-color: #ffffff;
      background-image: radial-gradient(#e0f2fe 1px, transparent 1px);
      background-size: 32px 32px;
    }

    /* Tech Borders */
    .tech-border {
      position: relative;
      background: white;
      border: 1px solid #e2e8f0;
    }

    .tech-border::before {
      content: '';
      position: absolute;
      top: -1px;
      left: -1px;
      width: 10px;
      height: 10px;
      border-top: 2px solid #0ea5e9;
      border-left: 2px solid #0ea5e9;
      transition: all 0.3s ease;
    }

    .tech-border::after {
      content: '';
      position: absolute;
      bottom: -1px;
      right: -1px;
      width: 10px;
      height: 10px;
      border-bottom: 2px solid #0ea5e9;
      border-right: 2px solid #0ea5e9;
      transition: all 0.3s ease;
    }

    .tech-border:hover::before,
    .tech-border:hover::after {
      width: 100%;
      height: 100%;
      border-color: #0ea5e9;
      opacity: 0.2;
    }

    /* Circuit Line Animation */
    .circuit-line {
      position: absolute;
      width: 2px;
      background: #e2e8f0;
      top: 0;
      bottom: 0;
      left: 50%;
      transform: translateX(-50%);
      z-index: 0;
    }

    .circuit-line::after {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 50vh;
      background: linear-gradient(to bottom, transparent, #0ea5e9, transparent);
      animation: flow 3s linear infinite;
    }

    @keyframes flow {
      0% {
        top: -50%;
        opacity: 0;
      }

      50% {
        opacity: 1;
      }

      100% {
        top: 100%;
        opacity: 0;
      }
    }

    /* Reveal Animation */
    .reveal {
      opacity: 0;
      transform: translateY(30px);
      transition: all 0.8s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .reveal.active {
      opacity: 1;
      transform: translateY(0);
    }

    /* Container Fluid */
    .container-fluid {
      width: 100%;
      padding-left: 1.5rem;
      padding-right: 1.5rem;
      margin-left: auto;
      margin-right: auto;
      max-width: 1920px;
    }

    @media (min-width: 1024px) {
      .container-fluid {
        padding-left: 4rem;
        padding-right: 4rem;
      }
    }
  </style>
</head>

<body class="text-slate-800 antialiased overflow-x-hidden">

  <!-- header bagian -->
   <header class="main_menu">
     <?php include 'header.php'; ?>
    </header>
    <!-- header finish -->

  <!-- Hero Section (Content kept but style tweaked to match new header colors if needed, kept original structure for now) -->
  <header id="overview" class="relative pt-10 pb-10 lg:pt-10 lg:pb-10 overflow-hidden">
    <div class="container-fluid grid lg:grid-cols-12 gap-12 items-center relative z-10">
      <!-- Text Content -->
      <div class="lg:col-span-7 reveal active">
        <div
          class="inline-flex items-center gap-2 px-3 py-1 bg-indigo-50 border border-indigo-100 text-indigo-700 rounded-sm mb-6">
          <span class="relative flex h-2 w-2">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
            <span class="relative inline-flex rounded-full h-2 w-2 bg-indigo-500"></span>
          </span>
          <span class="font-mono text-xs font-medium uppercase tracking-wider">Guide v2.0 • ISO 27001:2022</span>
        </div>

        <h1 class="font-display font-extrabold text-5xl md:text-7xl lg:text-7xl leading-[1.1] text-slate-900 mb-8">
          Secure Your <br />
          <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-indigo-400">Digital
            Assets</span>
        </h1>

        <p
          class="font-sans text-lg md:text-xl text-slate-600 leading-relaxed max-w-2xl mb-10 border-l-4 border-indigo-500 pl-6">
          Panduan ringkas untuk membangun keamanan informasi yang terstruktur dan efektif. Fokus pada proses, kebijakan,
          dan manusia.
        </p>

        <div class="flex flex-wrap gap-4">
          <a href="#roadmap"
            class="group px-8 py-4 bg-indigo-600 text-white font-semibold text-sm uppercase tracking-wide hover:bg-indigo-700 transition-all flex items-center gap-3 rounded-sm shadow-lg shadow-indigo-200">
            Mulai Langkah 1
            <i data-lucide="chevron-down" class="w-4 h-4 group-hover:translate-y-1 transition-transform"></i>
          </a>
        </div>

        <!-- Stats / Trust -->
        <div class="mt-16 pt-8 border-t border-slate-200 grid grid-cols-3 gap-8 max-w-lg">
        </div>
      </div>

      <!-- Graphic -->
      <div class="lg:col-span-5 relative reveal delay-200">
        <div
          class="relative z-10 bg-white p-2 tech-border shadow-2xl transform rotate-1 hover:rotate-0 transition-transform duration-500">
          <div class="bg-slate-50 aspect-[4/3] overflow-hidden relative">
            <!-- Abstract Tech Visualization -->
            <div class="absolute inset-0 grid grid-cols-6 grid-rows-6 gap-1 p-4">
              <div class="col-span-4 row-span-2 bg-indigo-100 rounded-sm animate-pulse"></div>
              <div class="col-span-2 row-span-2 bg-slate-200 rounded-sm"></div>
              <div class="col-span-2 row-span-4 bg-slate-100 rounded-sm"></div>
              <div
                class="col-span-4 row-span-4 bg-indigo-500/10 border border-indigo-500/20 rounded-sm flex items-center justify-center">
                <i data-lucide="lock" class="w-16 h-16 text-indigo-500 opacity-50"></i>
              </div>
            </div>
          </div>
          <!-- Decorative code -->
          <div class="p-4 bg-slate-900 font-mono text-xs text-indigo-400">
            > initiating_isms_protocol...<br />
            > checking_assets... OK<br />
            > risk_assessment... PENDING
          </div>
        </div>

        <!-- Back patterns -->
        <div class="absolute -top-10 -right-10 w-full h-full border-2 border-slate-200 -z-10"></div>
        <div class="absolute -bottom-5 -left-5 w-24 h-24 bg-indigo-500/10 -z-10 rounded-full blur-xl"></div>
      </div>
    </div>
  </header>

  <!-- Roadmap Section -->
  <section id="roadmap" class="py-24 relative bg-slate-50">
    <div class="container-fluid max-w-7xl mx-auto px-4 md:px-8">
      <!-- Intro -->
      <div class="text-center max-w-4xl mx-auto mb-20 reveal">
        <div class="inline-flex items-center gap-2 px-3 py-1 bg-indigo-100 text-indigo-700 rounded-full mb-4">
          <span class="font-mono text-xs font-bold uppercase tracking-wider">Metodologi Implementasi</span>
        </div>
        <h2 class="font-display font-bold text-3xl md:text-5xl text-slate-900 mb-6">Langkah Menerapkan ISO 27001</h2>
        <p class="text-slate-600 text-lg leading-relaxed">
          Panduan ringkas untuk membangun keamanan informasi yang terstruktur dan efektif. ISO 27001 adalah standar
          internasional yang membantu organisasi mengelola keamanan informasi secara sistematis. Implementasinya tidak
          hanya fokus pada teknologi, tetapi juga proses, kebijakan, dan manusia.
        </p>
      </div>

      <div class="space-y-24 relative">
        <!-- Central Circuit Line (Desktop Only) -->
        <div class="hidden lg:block circuit-line"></div>

        <!-- Step 1: Lingkup -->
        <div class="grid lg:grid-cols-2 gap-12 items-center reveal relative group">
          <div class="order-2 lg:order-1 lg:text-right">
            <div
              class="bg-white p-8 tech-border shadow-sm hover:shadow-xl transition-shadow duration-300 relative z-10">
              <div
                class="absolute top-0 right-0 lg:left-auto lg:right-0 -mt-3 -mr-3 bg-indigo-50 text-indigo-600 font-mono text-xs px-2 py-1 border border-indigo-100">
                STEP_01</div>
              <h3 class="font-display font-bold text-2xl text-slate-900 mb-3">Lingkup & Kebutuhan</h3>
              <p class="text-slate-600 mb-4 font-medium">Mendefinisikan ruang lingkup ISMS agar implementasi lebih fokus
                dan relevan.</p>
              <div class="text-slate-600 text-sm space-y-2 leading-relaxed">
                <p class="flex items-start lg:justify-end gap-2"><span class="text-left">Mengidentifikasi aset penting
                    (data pelanggan, aplikasi, server).</span> <i data-lucide="check-circle-2"
                    class="w-4 h-4 text-indigo-500 shrink-0 mt-0.5"></i></p>
                <p class="flex items-start lg:justify-end gap-2"><span class="text-right">Menentukan lokasi, proses, dan
                    departemen yang termasuk dalam lingkup.</span> <i data-lucide="map-pin"
                    class="w-4 h-4 text-indigo-500 shrink-0 mt-0.5"></i></p>
                <p class="flex items-start lg:justify-end gap-2"><span class="text-left">Memahami kebutuhan bisnis,
                    regulasi, dan pihak berkepentingan.</span> <i data-lucide="briefcase"
                    class="w-4 h-4 text-indigo-500 shrink-0 mt-0.5"></i></p>
              </div>
              <div class="mt-4 pt-4 border-t border-slate-100">
                <span class="text-xs font-mono text-indigo-600">GOAL: ISMS memiliki cakupan yang jelas & sesuai
                  prioritas.</span>
              </div>
            </div>
          </div>
          <!-- Node -->
          <div
            class="hidden lg:flex absolute left-1/2 -translate-x-1/2 items-center justify-center w-8 h-8 bg-white rounded-full border-4 border-slate-100 z-10 group-hover:border-indigo-500 transition-colors">
            <div class="w-2 h-2 bg-indigo-500 rounded-full"></div>
          </div>
          <!-- Image -->
          <div class="order-1 lg:order-2">
            <div
              class="relative tech-border p-2 bg-white transform group-hover:translate-x-2 transition-transform duration-900">
              <img src="https://images.unsplash.com/photo-1531403009284-440f080d1e12?auto=format&fit=crop&w=800&q=80"
                alt="Meeting Planning"
                class="w-full h-64 lg:h-80 object-cover bg-slate-100 grayscale hover:grayscale-0 transition-all duration-900">
            </div>
          </div>
        </div>

        <!-- Step 2: Kebijakan -->
        <div class="grid lg:grid-cols-2 gap-12 items-center reveal relative group">
          <!-- Image -->
          <div class="order-1">
            <div
              class="relative tech-border p-2 bg-white transform group-hover:-translate-x-2 transition-transform duration-900">
              <img src="https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=800&q=80"
                alt="Policy Writing"
                class="w-full h-64 lg:h-80 object-cover bg-slate-100 grayscale hover:grayscale-0 transition-all duration-900">
            </div>
          </div>
          <!-- Node -->
          <div
            class="hidden lg:flex absolute left-1/2 -translate-x-1/2 items-center justify-center w-8 h-8 bg-white rounded-full border-4 border-slate-100 z-10 group-hover:border-indigo-500 transition-colors">
            <div class="w-2 h-2 bg-indigo-500 rounded-full"></div>
          </div>
          <!-- Text -->
          <div class="order-2">
            <div
              class="bg-white p-8 tech-border shadow-sm hover:shadow-xl transition-shadow duration-300 relative z-10">
              <div
                class="absolute top-0 left-0 -mt-3 -ml-3 bg-indigo-50 text-indigo-600 font-mono text-xs px-2 py-1 border border-indigo-100">
                STEP_02</div>
              <h3 class="font-display font-bold text-2xl text-slate-900 mb-3">Kebijakan & Struktur</h3>
              <p class="text-slate-600 mb-4 font-medium">Membentuk kerangka dasar tata kelola keamanan sebelum masuk ke
                teknis.</p>
              <div class="text-slate-600 text-sm space-y-2 leading-relaxed">
                <p class="flex items-start gap-2"><i data-lucide="file-text"
                    class="w-4 h-4 text-indigo-500 shrink-0 mt-0.5"></i> Menetapkan Kebijakan Keamanan Informasi.</p>
                <p class="flex items-start gap-2"><i data-lucide="users"
                    class="w-4 h-4 text-indigo-500 shrink-0 mt-0.5"></i> Menentukan roles & responsibilities terkait
                  keamanan.</p>
                <p class="flex items-start gap-2"><i data-lucide="settings"
                    class="w-4 h-4 text-indigo-500 shrink-0 mt-0.5"></i> Menetapkan prosedur dasar (manajemen aset,
                  akses).</p>
              </div>
              <div class="mt-4 pt-4 border-t border-slate-100">
                <span class="text-xs font-mono text-indigo-600">GOAL: Memastikan seluruh kegiatan mengikuti standar yang
                  sama.</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Step 3: Risk Assessment -->
        <div class="grid lg:grid-cols-2 gap-12 items-center reveal relative group">
          <div class="order-2 lg:order-1 lg:text-right">
            <div
              class="bg-white p-8 tech-border shadow-sm hover:shadow-xl transition-shadow duration-300 relative z-10">
              <div
                class="absolute top-0 right-0 lg:left-auto lg:right-0 -mt-3 -mr-3 bg-indigo-50 text-indigo-600 font-mono text-xs px-2 py-1 border border-indigo-100">
                STEP_03</div>
              <h3 class="font-display font-bold text-2xl text-slate-900 mb-3">Penilaian Risiko</h3>
              <p class="text-slate-600 mb-4 font-medium">Menentukan risiko utama yang harus dikelola dalam ISMS.</p>
              <div class="text-slate-600 text-sm space-y-2 leading-relaxed">
                <p class="flex items-start lg:justify-end gap-2"><span class="text-left">Mengidentifikasi ancaman &
                    kerentanan.</span> <i data-lucide="alert-triangle"
                    class="w-4 h-4 text-indigo-500 shrink-0 mt-0.5"></i></p>
                <p class="flex items-start lg:justify-end gap-2"><span class="text-left">Menilai dampak (Impact) dan
                    kemungkinan (Likelihood).</span> <i data-lucide="bar-chart-2"
                    class="w-4 h-4 text-indigo-500 shrink-0 mt-0.5"></i></p>
                <p class="flex items-start lg:justify-end gap-2"><span class="text-left">Mengategorikan risiko dan
                    menetapkan prioritas.</span> <i data-lucide="list"
                    class="w-4 h-4 text-indigo-500 shrink-0 mt-0.5"></i></p>
              </div>
              <div class="mt-4 pt-4 border-t border-slate-100">
                <span class="text-xs font-mono text-indigo-600">GOAL: Fokus pada risiko yang paling mengancam
                  organisasi.</span>
              </div>
            </div>
          </div>
          <!-- Node -->
          <div
            class="hidden lg:flex absolute left-1/2 -translate-x-1/2 items-center justify-center w-8 h-8 bg-white rounded-full border-4 border-slate-100 z-10 group-hover:border-indigo-500 transition-colors">
            <div class="w-2 h-2 bg-indigo-500 rounded-full"></div>
          </div>
          <!-- Image -->
          <div class="order-1 lg:order-2">
            <div
              class="relative tech-border p-2 bg-white transform group-hover:translate-x-2 transition-transform duration-900">
              <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=800&q=80"
                alt="Risk Analysis"
                class="w-full h-64 lg:h-80 object-cover bg-slate-100 grayscale hover:grayscale-0 transition-all duration-900">
            </div>
          </div>
        </div>

        <!-- Step 4: Controls -->
        <div class="grid lg:grid-cols-2 gap-12 items-center reveal relative group">
          <!-- Image -->
          <div class="order-1">
            <div
              class="relative tech-border p-2 bg-white transform group-hover:-translate-x-2 transition-transform duration-900">
              <img src="https://images.unsplash.com/photo-1555949963-ff9fe0c870eb?auto=format&fit=crop&w=800&q=80"
                alt="Security Controls"
                class="w-full h-64 lg:h-80 object-cover bg-slate-100 grayscale hover:grayscale-0 transition-all duration-900">
            </div>
          </div>
          <!-- Node -->
          <div
            class="hidden lg:flex absolute left-1/2 -translate-x-1/2 items-center justify-center w-8 h-8 bg-white rounded-full border-4 border-slate-100 z-10 group-hover:border-indigo-500 transition-colors">
            <div class="w-2 h-2 bg-indigo-500 rounded-full"></div>
          </div>
          <!-- Text -->
          <div class="order-2">
            <div
              class="bg-white p-8 tech-border shadow-sm hover:shadow-xl transition-shadow duration-300 relative z-10">
              <div
                class="absolute top-0 left-0 -mt-3 -ml-3 bg-indigo-50 text-indigo-600 font-mono text-xs px-2 py-1 border border-indigo-100">
                STEP_04</div>
              <h3 class="font-display font-bold text-2xl text-slate-900 mb-3">Kontrol Keamanan</h3>
              <p class="text-slate-600 mb-4 font-medium">Implementasi mitigasi teknis dan non-teknis berdasarkan hasil
                assessment.</p>
              <div class="text-slate-600 text-sm space-y-2 leading-relaxed">
                <p class="flex items-start gap-2"><i data-lucide="key"
                    class="w-4 h-4 text-indigo-500 shrink-0 mt-0.5"></i> Manajemen akses dan autentikasi.</p>
                <p class="flex items-start gap-2"><i data-lucide="wifi"
                    class="w-4 h-4 text-indigo-500 shrink-0 mt-0.5"></i> Keamanan jaringan, enkripsi, dan proteksi
                  endpoint.</p>
                <p class="flex items-start gap-2"><i data-lucide="database"
                    class="w-4 h-4 text-indigo-500 shrink-0 mt-0.5"></i> Backup, recovery, dan penanganan insiden.</p>
                <p class="flex items-start gap-2"><i data-lucide="user-check"
                    class="w-4 h-4 text-indigo-500 shrink-0 mt-0.5"></i> Pelatihan kesadaran keamanan untuk karyawan.
                </p>
              </div>
              <div class="mt-4 pt-4 border-t border-slate-100">
                <span class="text-xs font-mono text-indigo-600">GOAL: Mengurangi risiko hingga tingkat yang
                  diterima.</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Step 5: Documentation -->
        <div class="grid lg:grid-cols-2 gap-12 items-center reveal relative group">
          <div class="order-2 lg:order-1 lg:text-right">
            <div
              class="bg-white p-8 tech-border shadow-sm hover:shadow-xl transition-shadow duration-300 relative z-10">
              <div
                class="absolute top-0 right-0 lg:left-auto lg:right-0 -mt-3 -mr-3 bg-indigo-50 text-indigo-600 font-mono text-xs px-2 py-1 border border-indigo-100">
                STEP_05</div>
              <h3 class="font-display font-bold text-2xl text-slate-900 mb-3">Dokumentasi & Evidence</h3>
              <p class="text-slate-600 mb-4 font-medium">Dokumentasi formal sebagai bukti sistem berjalan (Evidence).
              </p>
              <div class="text-slate-600 text-sm space-y-2 leading-relaxed">
                <p class="flex items-start lg:justify-end gap-2"><span class="text-left">Statement of Applicability
                    (SoA)</span> <i data-lucide="file-check" class="w-4 h-4 text-indigo-500 shrink-0 mt-0.5"></i></p>
                <p class="flex items-start lg:justify-end gap-2"><span class="text-left">Risk Treatment Plan</span> <i
                    data-lucide="shield-alert" class="w-4 h-4 text-indigo-500 shrink-0 mt-0.5"></i></p>
                <p class="flex items-start lg:justify-end gap-2"><span class="text-left">SOP keamanan &
                    operasional</span> <i data-lucide="book" class="w-4 h-4 text-indigo-500 shrink-0 mt-0.5"></i></p>
                <p class="flex items-start lg:justify-end gap-2"><span class="text-left">Rekaman audit, monitoring, log,
                    & bukti implementasi</span> <i data-lucide="history"
                    class="w-4 h-4 text-indigo-500 shrink-0 mt-0.5"></i></p>
              </div>
              <div class="mt-4 pt-4 border-t border-slate-100">
                <span class="text-xs font-mono text-indigo-600">GOAL: Dokumen rapi & siap untuk audit.</span>
              </div>
            </div>
          </div>
          <!-- Node -->
          <div
            class="hidden lg:flex absolute left-1/2 -translate-x-1/2 items-center justify-center w-8 h-8 bg-white rounded-full border-4 border-slate-100 z-10 group-hover:border-indigo-300 transition-colors">
            <div class="w-2 h-2 bg-indigo-500 rounded-full"></div>
          </div>
          <!-- Image -->
          <div class="order-1 lg:order-2">
            <div
              class="relative tech-border p-2 bg-white transform group-hover:translate-x-2 transition-transform duration-900">
              <img src="https://images.unsplash.com/photo-1618044733300-9472054094ee?auto=format&fit=crop&w=800&q=80"
                alt="Documentation Audit"
                class="w-full h-64 lg:h-80 object-cover bg-slate-100 grayscale hover:grayscale-0 transition-all duration-900">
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
    <!-- footer part end-->

  <!-- Scripts -->
  <script>
    lucide.createIcons();

    // Mobile Menu Logic
    const menuButton = document.getElementById('menuButton');
    const mobileMenu = document.getElementById('mobileMenu');

    if (menuButton && mobileMenu) {
      menuButton.addEventListener('click', () => {
        mobileMenu.classList.toggle('hidden');
      });
    }

    // Mobile Company Dropdown Logic
    const companyToggle = document.getElementById('companyToggle');
    const companyMenu = document.getElementById('companyMenu');
    const companyArrow = document.getElementById('companyArrow');

    if (companyToggle && companyMenu && companyArrow) {
      companyToggle.addEventListener('click', () => {
        // Toggle visibility
        companyMenu.classList.toggle('hidden');
        companyMenu.classList.toggle('flex');
        // Rotate arrow
        companyArrow.classList.toggle('rotate-180');
      });
    }

    // Reveal on Scroll
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('active');
        }
      });
    }, { threshold: 0.1 });

    document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
  </script>
</body>

</html>