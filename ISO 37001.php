<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>ISO 37001 - Kavari Kreasi Nusantara</title>

  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <!-- Lucide Icons -->
  <script src="https://unpkg.com/lucide@latest"></script>

  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Inter', 'sans-serif'],
            display: ['Inter', 'sans-serif'], // Mapping font-display to Inter
          },
          colors: {
            brand: {
              50: '#eef2ff',
              100: '#e0e7ff',
              500: '#6366f1',
              600: '#4F46E5', // Accent color requested
              700: '#4338ca',
              900: '#312e81',
            }
          },
          animation: {
            'float': 'float 6s ease-in-out infinite',
            'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
            'fade-in-up': 'fadeInUp 0.3s ease-out forwards',
          },
          keyframes: {
            float: {
              '0%, 100%': { transform: 'translateY(0)' },
              '50%': { transform: 'translateY(-20px)' },
            },
            fadeInUp: {
              '0%': { opacity: '0', transform: 'translateY(-10px)' },
              '100%': { opacity: '1', transform: 'translateY(0)' },
            }
          }
        }
      }
    }
  </script>

  <style>
    /* Custom Styles for Animations */
    body {
      font-family: 'Inter', sans-serif;
      background-color: #ffffff;
      color: #475569;
      overflow-x: hidden;
    }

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

    /* Abstract Background Pattern */
    .bg-grid {
      background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%234F46E5' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    }
  </style>
  <script type="importmap">
{
  "imports": {
    "react": "https://esm.sh/react@^19.2.3",
    "lucide-react": "https://esm.sh/lucide-react@^0.561.0",
    "react/": "https://esm.sh/react@^19.2.3/",
    "framer-motion": "https://esm.sh/framer-motion@^12.23.26"
  }
}
</script>
</head>

<body class="antialiased">

  <!-- header bagian -->
   <header class="main_menu">
     <?php include 'header.php'; ?>
    </header>
  <!-- header finish -->

  <!-- Hero Section -->
  <section
    class="relative min-h-screen flex items-center justify-center overflow-hidden bg-slate-50 pt-15 pb-20 lg:pt-23 lg:pb-30">
    <!-- Background Shapes -->
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden z-0">
      <div class="absolute -top-[20%] -left-[10%] w-[60%] h-[60%] rounded-full bg-blue-200/30 blur-3xl animate-pulse">
      </div>
      <div
        class="absolute top-[40%] -right-[10%] w-[50%] h-[50%] rounded-full bg-indigo-200/30 blur-3xl animate-pulse-slow">
      </div>
    </div>

    <div class="container mx-auto px-6 z-10 grid md:grid-cols-2 gap-12 items-center">
      <div class="text-left space-y-3">
        <div class="reveal reveal-up">
          <span
            class="inline-block py-1 px-3 rounded-full bg-blue-100 text-blue-700 text-xs font-bold tracking-wider uppercase mb-4 ">
            <span class="text-sm font-semibold text-brand-700">Standar Internasional ABMS</span>
          </span>
          <h1 class="text-5xl md:text-7xl lg:text-5xl font-extrabold text-slate-900 leading-tight">
            Wujudkan bisnis, <br />
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-500">
              Bebas Penyuapan
            </span>
          </h1>
        </div>

        <div class="reveal reveal-up" style="transition-delay: 200ms;">
          <p class="text-lg text-slate-600 max-w-lg leading-relaxed">
            Jaminan keamanan, efisiensi, dan kepatuhan dalam era digital.
            Pelajari bagaimana <strong>ISO 37001</strong> melindungi aset berharga di dalam organisasi Anda.
          </p>
        </div>


      </div>

      <div class="reveal reveal-left relative hidden md:block" style="transition-delay: 300ms;">
        <div
          class="relative z-10 rounded-3xl overflow-hidden shadow-2xl border-4 border-white transform rotate-2 hover:rotate-0 transition-all duration-500">
          <img src="assets/korup.jpg" alt="Data Center Technology" class="w-full h-auto object-cover" />
          <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent flex items-end p-8">
            <div class="bg-white/10 backdrop-blur-md p-4 rounded-xl border border-white/20 text-white">
              <p class="font-bold text-sm">Status Sistem</p>
              <div class="flex items-center gap-2 mt-2">
                <span class="w-2 h-2 rounded-full bg-red-400 animate-pulse"></span>
                <span class="text-xs">Warning</span>
              </div>
            </div>
          </div>
        </div>
        <div class="absolute -bottom-10 -left-10 w-24 h-24 bg-blue-600 rounded-2xl z-0 opacity-20"></div>
        <div class="absolute -top-10 -right-10 w-32 h-32 bg-indigo-500 rounded-full z-0 opacity-10"></div>
      </div>
    </div>
  </section>

  <!-- Definition Section -->
  <section id="definition" class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
        <div class="reveal">
          <h2 class="text-3xl lg:text-4xl font-bold text-slate-900 mb-6 leading-tight">
            Apa itu <span class="text-brand-600">ISO 37001</span>?
          </h2>
          <div class="prose prose-lg text-slate-600">
            <p class="mb-6">
              <strong>ISO 37001</strong> adalah standar internasional yang menetapkan persyaratan Sistem Manajemen Anti
              Penyuapan (Anti-Bribery Management System / ABMS).
            </p>
            <p class="mb-6">
              Standar ini diterbitkan oleh <em>International Organization for Standardization (ISO)</em> untuk membantu
              organisasi mencegah, mendeteksi, dan menangani risiko penyuapan secara sistematis.
            </p>
            <div class="bg-slate-50 p-6 rounded-2xl border-l-4 border-brand-600 mt-8">
              <p class="text-sm font-medium text-slate-800 m-0 flex gap-3">
                <i data-lucide="check-circle" class="text-brand-600 shrink-0"></i>
                Fleksibel untuk BUMN, Swasta, Pemerintah, hingga UMKM.
              </p>
            </div>
          </div>
        </div>
        <div class="relative reveal delay-200">
          <div
            class="absolute -inset-4 bg-gradient-to-r from-brand-100 to-indigo-100 rounded-2xl transform -rotate-2 opacity-50">
          </div>
          <img src="assets/37001.png" alt="Meeting"
            class="relative rounded-2xl shadow-lg w-full object-cover h-[400px] grayscale hover:grayscale-0 transition-all duration-700" />
        </div>
      </div>
    </div>
  </section>

  <!-- Objectives & Scope -->
  <section id="objectives" class="py-24 bg-slate-50 relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center max-w-3xl mx-auto mb-16 reveal">
        <span class="text-brand-600 font-semibold tracking-wider uppercase text-sm">Target & Lingkup</span>
        <h2 class="text-3xl font-bold text-slate-900 mt-2 mb-4">Mengapa ISO 37001 Penting?</h2>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-16">
        <!-- Objectives Card -->
        <div
          class="bg-white p-8 rounded-3xl shadow-sm hover:shadow-xl transition-all duration-300 border border-slate-100 reveal">
          <div class="w-12 h-12 bg-brand-100 rounded-xl flex items-center justify-center text-brand-600 mb-6">
            <i data-lucide="target" class="w-6 h-6"></i>
          </div>
          <h3 class="text-xl font-bold text-slate-900 mb-6">Tujuan Penerapan</h3>
          <ul class="space-y-4">
            <li class="flex items-start">
              <i data-lucide="shield-alert" class="w-5 h-5 text-brand-500 mr-3 mt-1 shrink-0"></i>
              <span>Mencegah praktik penyuapan dalam bisnis.</span>
            </li>
            <li class="flex items-start">
              <i data-lucide="building-2" class="w-5 h-5 text-brand-500 mr-3 mt-1 shrink-0"></i>
              <span>Meningkatkan integritas dan transparansi.</span>
            </li>
            <li class="flex items-start">
              <i data-lucide="gavel" class="w-5 h-5 text-brand-500 mr-3 mt-1 shrink-0"></i>
              <span>Meminimalkan risiko hukum dan reputasi.</span>
            </li>
            <li class="flex items-start">
              <i data-lucide="globe" class="w-5 h-5 text-brand-500 mr-3 mt-1 shrink-0"></i>
              <span>Membangun budaya anti korupsi.</span>
            </li>
          </ul>
        </div>

        <!-- Scope Card -->
        <div
          class="bg-white p-8 rounded-3xl shadow-sm hover:shadow-xl transition-all duration-300 border border-slate-100 reveal delay-100">
          <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center text-indigo-600 mb-6">
            <i data-lucide="scan-search" class="w-6 h-6"></i>
          </div>
          <h3 class="text-xl font-bold text-slate-900 mb-6">Ruang Lingkup</h3>
          <ul class="space-y-4">
            <li class="flex items-center text-slate-700 bg-slate-50 p-3 rounded-lg">
              <i data-lucide="check" class="w-4 h-4 text-green-500 mr-3"></i>
              Penyuapan oleh organisasi
            </li>
            <li class="flex items-center text-slate-700 bg-slate-50 p-3 rounded-lg">
              <i data-lucide="check" class="w-4 h-4 text-green-500 mr-3"></i>
              Penyuapan terhadap organisasi
            </li>
            <li class="flex items-center text-slate-700 bg-slate-50 p-3 rounded-lg">
              <i data-lucide="check" class="w-4 h-4 text-green-500 mr-3"></i>
              Penyuapan oleh personel
            </li>
            <li class="flex items-center text-slate-700 bg-slate-50 p-3 rounded-lg">
              <i data-lucide="check" class="w-4 h-4 text-green-500 mr-3"></i>
              Penyuapan via pihak ketiga
            </li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- Principles Grid -->
  <section id="principles" class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-16 reveal">
        <h2 class="text-3xl font-bold text-slate-900">Prinsip Utama ISO 37001</h2>
        <p class="text-slate-500 mt-4 max-w-2xl mx-auto">Elemen penting yang harus ada dalam penerapan sistem manajemen.
        </p>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Item 1 -->
        <div
          class="group p-6 rounded-2xl border border-slate-200 hover:border-brand-500 hover:shadow-lg transition-all duration-300 reveal delay-100 cursor-default">
          <div
            class="w-10 h-10 bg-slate-100 text-slate-600 rounded-lg flex items-center justify-center mb-4 group-hover:bg-brand-600 group-hover:text-white transition-colors">
            <i data-lucide="award" class="w-5 h-5"></i>
          </div>
          <h3 class="font-bold text-slate-900 mb-2">Komitmen Manajemen</h3>
          <p class="text-sm text-slate-500">Manajemen puncak wajib menunjukkan kepemimpinan kuat.</p>
        </div>

        <!-- Item 2 -->
        <div
          class="group p-6 rounded-2xl border border-slate-200 hover:border-brand-500 hover:shadow-lg transition-all duration-300 reveal delay-100 cursor-default">
          <div
            class="w-10 h-10 bg-slate-100 text-slate-600 rounded-lg flex items-center justify-center mb-4 group-hover:bg-brand-600 group-hover:text-white transition-colors">
            <i data-lucide="file-text" class="w-5 h-5"></i>
          </div>
          <h3 class="font-bold text-slate-900 mb-2">Kebijakan Tertulis</h3>
          <p class="text-sm text-slate-500">Menetapkan dan mengomunikasikan kebijakan anti penyuapan.</p>
        </div>

        <!-- Item 3 -->
        <div
          class="group p-6 rounded-2xl border border-slate-200 hover:border-brand-500 hover:shadow-lg transition-all duration-300 reveal delay-200 cursor-default">
          <div
            class="w-10 h-10 bg-slate-100 text-slate-600 rounded-lg flex items-center justify-center mb-4 group-hover:bg-brand-600 group-hover:text-white transition-colors">
            <i data-lucide="alert-triangle" class="w-5 h-5"></i>
          </div>
          <h3 class="font-bold text-slate-900 mb-2">Penilaian Risiko</h3>
          <p class="text-sm text-slate-500">Identifikasi dan evaluasi risiko penyuapan secara berkala.</p>
        </div>

        <!-- Item 4 -->
        <div
          class="group p-6 rounded-2xl border border-slate-200 hover:border-brand-500 hover:shadow-lg transition-all duration-300 reveal delay-200 cursor-default">
          <div
            class="w-10 h-10 bg-slate-100 text-slate-600 rounded-lg flex items-center justify-center mb-4 group-hover:bg-brand-600 group-hover:text-white transition-colors">
            <i data-lucide="dollar-sign" class="w-5 h-5"></i>
          </div>
          <h3 class="font-bold text-slate-900 mb-2">Kontrol Keuangan</h3>
          <p class="text-sm text-slate-500">Pengaturan transaksi, hadiah, dan donasi.</p>
        </div>

        <!-- Item 5 -->
        <div
          class="group p-6 rounded-2xl border border-slate-200 hover:border-brand-500 hover:shadow-lg transition-all duration-300 reveal delay-300 cursor-default">
          <div
            class="w-10 h-10 bg-slate-100 text-slate-600 rounded-lg flex items-center justify-center mb-4 group-hover:bg-brand-600 group-hover:text-white transition-colors">
            <i data-lucide="search" class="w-5 h-5"></i>
          </div>
          <h3 class="font-bold text-slate-900 mb-2">Due Diligence</h3>
          <p class="text-sm text-slate-500">Uji kelayakan terhadap pihak ketiga dan mitra.</p>
        </div>

        <!-- Item 6 -->
        <div
          class="group p-6 rounded-2xl border border-slate-200 hover:border-brand-500 hover:shadow-lg transition-all duration-300 reveal delay-300 cursor-default">
          <div
            class="w-10 h-10 bg-slate-100 text-slate-600 rounded-lg flex items-center justify-center mb-4 group-hover:bg-brand-600 group-hover:text-white transition-colors">
            <i data-lucide="megaphone" class="w-5 h-5"></i>
          </div>
          <h3 class="font-bold text-slate-900 mb-2">Edukasi</h3>
          <p class="text-sm text-slate-500">Pelatihan rutin untuk meningkatkan kesadaran.</p>
        </div>
        <!-- Item 7 -->
        <div
          class="group p-6 rounded-2xl border border-slate-200 hover:border-brand-500 hover:shadow-lg transition-all duration-300 reveal delay-300 cursor-default">
          <div
            class="w-10 h-10 bg-slate-100 text-slate-600 rounded-lg flex items-center justify-center mb-4 group-hover:bg-brand-600 group-hover:text-white transition-colors">
            <i data-lucide="shield-alert" class="w-5 h-5"></i>
          </div>
          <h3 class="font-bold text-slate-900 mb-2">Whistleblowing</h3>
          <p class="text-sm text-slate-500">Sistem pelaporan pelanggaran yang aman dan rahasia.</p>
        </div>
        <!-- Item 8 -->
        <div
          class="group p-6 rounded-2xl border border-slate-200 hover:border-brand-500 hover:shadow-lg transition-all duration-300 reveal delay-300 cursor-default">
          <div
            class="w-10 h-10 bg-slate-100 text-slate-600 rounded-lg flex items-center justify-center mb-4 group-hover:bg-brand-600 group-hover:text-white transition-colors">
            <i data-lucide="eye" class="w-5 h-5"></i>
          </div>
          <h3 class="font-bold text-slate-900 mb-2">Monitoring</h3>
          <p class="text-sm text-slate-500">Audit internal untuk evaluasi efektivitas sistem.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Benefits Section -->
  <section id="benefits" class="py-24 bg-slate-900 text-white relative overflow-hidden">
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-brand-600 rounded-full blur-[128px] opacity-20"></div>
    <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-indigo-500 rounded-full blur-[128px] opacity-20"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
      <div class="mb-16 text-center lg:text-left reveal">
        <h2 class="text-3xl lg:text-4xl font-bold mb-4">Manfaat Sertifikasi</h2>
        <p class="text-slate-400 text-lg max-w-2xl">Langkah strategis menuju tata kelola perusahaan berkelas dunia.</p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
        <div
          class="bg-white/5 backdrop-blur-sm border border-white/10 p-8 rounded-3xl hover:bg-white/10 transition-colors reveal delay-100">
          <i data-lucide="trending-up" class="w-10 h-10 text-brand-500 mb-6"></i>
          <h3 class="text-xl font-bold mb-3">Reputasi</h3>
          <p class="text-slate-400 text-sm leading-relaxed">Meningkatkan kredibilitas organisasi di mata publik.</p>
        </div>
        <div
          class="bg-white/5 backdrop-blur-sm border border-white/10 p-8 rounded-3xl hover:bg-white/10 transition-colors reveal delay-200">
          <i data-lucide="building-2" class="w-10 h-10 text-brand-500 mb-6"></i>
          <h3 class="text-xl font-bold mb-3">Governance</h3>
          <p class="text-slate-400 text-sm leading-relaxed">Bukti nyata komitmen GCG (Good Corporate Governance).</p>
        </div>
        <div
          class="bg-white/5 backdrop-blur-sm border border-white/10 p-8 rounded-3xl hover:bg-white/10 transition-colors reveal delay-300">
          <i data-lucide="shield" class="w-10 h-10 text-brand-500 mb-6"></i>
          <h3 class="text-xl font-bold mb-3">Mitigasi</h3>
          <p class="text-slate-400 text-sm leading-relaxed">Mengurangi risiko sanksi hukum dan kerugian finansial.</p>
        </div>
        <div
          class="bg-white/5 backdrop-blur-sm border border-white/10 p-8 rounded-3xl hover:bg-white/10 transition-colors reveal delay-300">
          <i data-lucide="briefcase" class="w-10 h-10 text-brand-500 mb-6"></i>
          <h3 class="text-xl font-bold mb-3">Daya Saing</h3>
          <p class="text-slate-400 text-sm leading-relaxed">Nilai tambah dalam tender dan kemitraan bisnis.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- footer part start-->
    <footer class="footer-area">
     <?php include 'footer.php'; ?>
    </footer>
    <!-- footer part end-->

  <!-- Interactive Scripts -->
  <script>
    // 1. Initialize Icons
    lucide.createIcons();

    // 2. Intersection Observer for Scroll Animations
    const observerOptions = {
      threshold: 0.15,
      rootMargin: "0px 0px -50px 0px"
    };

    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('active');
        }
      });
    }, observerOptions);

    document.querySelectorAll('.reveal').forEach((el) => observer.observe(el));

    // 3. Mobile Menu Logic (Updated for new Header)
    const mobileBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');

    if (mobileBtn && mobileMenu) {
      mobileBtn.addEventListener('click', () => {
        mobileMenu.classList.toggle('hidden');
      });
    }

    // 4. Mobile Sub-menu Logic (Company)
    const mobileCompanyBtn = document.getElementById('mobile-company-btn');
    const mobileCompanyList = document.getElementById('mobile-company-list');
    const mobileCompanyArrow = document.getElementById('mobile-company-arrow');

    if (mobileCompanyBtn && mobileCompanyList) {
      mobileCompanyBtn.addEventListener('click', () => {
        mobileCompanyList.classList.toggle('hidden');
        mobileCompanyList.classList.toggle('flex');
        if (mobileCompanyArrow) {
          mobileCompanyArrow.classList.toggle('rotate-180');
        }
      });
    }

    // Close mobile menu on link click
    document.querySelectorAll('#mobile-menu a').forEach(link => {
      link.addEventListener('click', () => {
        if (mobileMenu) mobileMenu.classList.add('hidden');
      });
    });
  </script>
</body>

</html>