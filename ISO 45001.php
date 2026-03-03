<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Kavari - Panduan Profesional ISO 45001</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
    rel="stylesheet">

  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['"Plus Jakarta Sans"', 'sans-serif'],
            display: ['"Outfit"', 'sans-serif'],
          },
          colors: {
            // Mapping 'brand' to Indigo to match the new Header/Footer
            brand: {
              50: '#eef2ff',
              100: '#e0e7ff',
              500: '#6366f1',
              600: '#4f46e5', // Indigo-600
              700: '#4338ca',
              900: '#312e81',
            },
            // Cyan/Teal accent to compliment Indigo
            accent: {
              500: '#06b6d4',
              900: '#164e63',
            }
          },
          animation: {
            'float': 'float 6s ease-in-out infinite',
            'blob': 'blob 7s infinite',
            'fade-up': 'fadeUp 0.8s ease-out forwards',
          },
          keyframes: {
            float: {
              '0%, 100%': { transform: 'translateY(0)' },
              '50%': { transform: 'translateY(-20px)' },
            },
            blob: {
              '0%': { transform: 'translate(0px, 0px) scale(1)' },
              '33%': { transform: 'translate(30px, -50px) scale(1.1)' },
              '66%': { transform: 'translate(-20px, 20px) scale(0.9)' },
              '100%': { transform: 'translate(0px, 0px) scale(1)' },
            },
            fadeUp: {
              '0%': { opacity: '0', transform: 'translateY(20px)' },
              '100%': { opacity: '1', transform: 'translateY(0)' },
            }
          }
        },
      },
    }
  </script>
  <style>
    /* Custom Scrollbar */
    ::-webkit-scrollbar {
      width: 10px;
    }

    ::-webkit-scrollbar-track {
      background: #f1f1f1;
    }

    ::-webkit-scrollbar-thumb {
      background: #cbd5e1;
      border-radius: 5px;
    }

    ::-webkit-scrollbar-thumb:hover {
      background: #94a3b8;
    }

    /* Animation Classes controlled by JS */
    .reveal {
      opacity: 0;
      transition: all 1s cubic-bezier(0.5, 0, 0, 1);
    }

    .reveal-up {
      transform: translateY(50px);
    }

    .reveal-left {
      transform: translateX(-50px);
    }

    .reveal-right {
      transform: translateX(50px);
    }

    .reveal-scale {
      transform: scale(0.9);
    }

    .reveal.active {
      opacity: 1;
      transform: translate(0, 0) scale(1);
    }

    /* Glass Effect */
    .glass {
      background: rgba(255, 255, 255, 0.7);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.3);
    }
  </style>
</head>

<body class="font-sans text-slate-600 bg-slate-50 overflow-x-hidden">

  <!-- Background Ambient Blobs -->
  <div class="fixed inset-0 pointer-events-none -z-10 overflow-hidden">
    <div
      class="absolute top-0 left-1/4 w-96 h-96 bg-brand-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob">
    </div>
    <div
      class="absolute top-0 right-1/4 w-96 h-96 bg-purple-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob"
      style="animation-delay: 2s"></div>
    <div
      class="absolute -bottom-32 left-1/3 w-96 h-96 bg-pink-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob"
      style="animation-delay: 4s"></div>
  </div>

  <!-- header bagian -->
   <header class="main_menu">
     <?php include 'header.php'; ?>
    </header>
<!-- header finish -->

  <main>
    <!-- HERO SECTION -->
    <section class="relative pt-20 pb-20 lg:pt-25 lg:pb-32 overflow-hidden">
      <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-20 items-center">

        <!-- Text Content -->
        <div class="relative z-10 order-2 lg:order-1">
          <div class="reveal reveal-up">
            <span
              class="inline-block py-1 px-3 rounded-full bg-brand-100 text-brand-700 text-xs font-bold uppercase tracking-wider mb-6 border border-brand-200">
              Occupational Health & Safety
            </span>
            <h1 class="font-display text-5xl lg:text-7xl font-extrabold text-slate-900 leading-[1.1] mb-6">
              Safety First,<br>
              <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-600 to-accent-500">Business
                Lasts.</span>
            </h1>
            <p class="text-lg text-slate-600 leading-relaxed mb-8 max-w-lg">
              Implementasi standar <strong>ISO 45001</strong> untuk menciptakan lingkungan kerja bebas risiko, mematuhi
              regulasi, dan meningkatkan produktivitas tim Anda.
            </p>
            <div class="flex flex-col sm:flex-row gap-4">
              <a href="#benefits"
                class="px-8 py-4 bg-gradient-to-r from-brand-600 to-accent-500 text-white rounded-xl font-bold hover:shadow-xl hover:shadow-brand-500/40 transition-all duration-300 transform hover:-translate-y-1 text-center">
                Mulai Implementasi
              </a>
            </div>
          </div>
        </div>

        <!-- Hero Image -->
        <div class="relative z-10 order-1 lg:order-2 reveal reveal-scale delay-200">
          <div class="relative animate-float">
            <!-- Main Image -->
            <div
              class="relative rounded-3xl overflow-hidden shadow-2xl shadow-brand-900/20 border-8 border-white/50 bg-white">
              <img src="https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?auto=format&fit=crop&w=800&q=80"
                alt="Industrial Safety" class="w-full h-auto object-cover" />

              <!-- Overlay Gradient -->
              <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-60">
              </div>

              <!-- Floating Badge 1 -->
              <div class="absolute bottom-6 left-6 right-6 glass p-4 rounded-xl flex items-center gap-4">
                <div
                  class="w-12 h-12 rounded-full bg-green-500 flex items-center justify-center text-white shadow-lg shadow-green-500/30">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                      d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                </div>
                <div>
                  <p class="text-xs text-slate-200 font-medium">Compliance Status</p>
                  <p class="text-white font-bold text-lg">100% Verified</p>
                </div>
              </div>
            </div>

            <!-- Floating Badge 2 (Decor) -->
            <div
              class="absolute -top-10 -right-10 w-24 h-24 bg-accent-500 rounded-2xl flex items-center justify-center shadow-xl shadow-accent-500/30 rotate-12 animate-float"
              style="animation-delay: 1s;">
              <span class="font-display font-bold text-white text-3xl">ISO</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ABOUT SECTION -->
    <section class="py-24 bg-white relative">
      <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-2 gap-16 items-center">
        <div class="relative reveal reveal-left">
          <div
            class="absolute -inset-4 bg-gradient-to-r from-brand-500 to-accent-500 rounded-[2rem] opacity-30 blur-lg">
          </div>
          <img src="https://images.unsplash.com/photo-1581094794329-c8112a89af12?auto=format&fit=crop&w=800&q=80"
            alt="Safety Discussion"
            class="relative rounded-[2rem] shadow-2xl w-full h-full object-cover transform transition duration-500 hover:scale-[1.02]" />
          <div class="absolute top-8 right-8 bg-white/90 backdrop-blur rounded-2xl p-6 shadow-xl max-w-xs">
            <h4 class="font-display font-bold text-slate-900 text-lg mb-2">Zero Accident Goal</h4>
            <p class="text-sm text-slate-500">Mencegah insiden sebelum terjadi dengan manajemen risiko proaktif.</p>
          </div>
        </div>

        <div class="reveal reveal-right">
          <h2 class="font-display text-4xl lg:text-5xl font-bold text-slate-900 mb-6">Mengenal Lebih Dalam <span
              class="text-brand-600">ISO 45001</span></h2>
          <div class="space-y-6 text-lg text-slate-600">
            <p>
              ISO 45001 adalah standar global pertama untuk <strong>Sistem Manajemen Kesehatan dan Keselamatan Kerja
                (OHSMS)</strong>. Ini bukan sekadar aturan, melainkan kerangka kerja strategis.
            </p>
            <p>
              Fokus utamanya adalah menggeser pendekatan dari "reaktif" (menangani kecelakaan) menjadi "proaktif"
              (mencegah risiko), melibatkan seluruh level organisasi dari manajemen puncak hingga pekerja lapangan.
            </p>
          </div>

          <div class="mt-10 grid grid-cols-2 gap-6">
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
              <h3 class="font-bold text-3xl text-brand-600 mb-1">45k+</h3>
              <p class="text-sm font-medium text-slate-500">Organisasi Tersertifikasi</p>
            </div>
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
              <h3 class="font-bold text-3xl text-accent-500 mb-1">100%</h3>
              <p class="text-sm font-medium text-slate-500">Global Standard</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- BENEFITS SECTION -->
    <section id="benefits" class="py-24 bg-slate-50 relative overflow-hidden">
      <!-- Decorative BG -->
      <div class="absolute top-0 left-0 w-full h-px bg-gradient-to-r from-transparent via-slate-300 to-transparent">
      </div>

      <div class="max-w-7xl mx-auto px-6 relative z-10">
        <div class="text-center max-w-3xl mx-auto mb-20 reveal reveal-up">
          <h2 class="font-display text-4xl font-bold text-slate-900 mb-4">Mengapa Investasi di K3?</h2>
          <p class="text-slate-600 text-lg">Manfaat ISO 45001 melampaui kepatuhan hukum—ini adalah investasi pada aset
            terpenting Anda: Manusia.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
          <!-- Benefit Card 1 -->
          <div
            class="group bg-white rounded-3xl p-8 shadow-lg shadow-slate-200/50 hover:shadow-2xl hover:shadow-brand-500/10 transition-all duration-500 hover:-translate-y-2 border border-slate-100 reveal reveal-up delay-100">
            <div
              class="w-14 h-14 rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center mb-6 group-hover:bg-brand-600 group-hover:text-white transition-colors duration-300">
              <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                <path d="m9 12 2 2 4-4" />
              </svg>
            </div>
            <h3 class="font-display font-bold text-xl text-slate-900 mb-3 group-hover:text-brand-600 transition-colors">
              Risk Reduction</h3>
            <p class="text-slate-500 leading-relaxed">Identifikasi bahaya secara dini dan mitigasi risiko kecelakaan
              kerja secara sistematis.</p>
          </div>

          <!-- Benefit Card 2 -->
          <div
            class="group bg-white rounded-3xl p-8 shadow-lg shadow-slate-200/50 hover:shadow-2xl hover:shadow-brand-500/10 transition-all duration-500 hover:-translate-y-2 border border-slate-100 reveal reveal-up delay-200">
            <div
              class="w-14 h-14 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center mb-6 group-hover:bg-purple-600 group-hover:text-white transition-colors duration-300">
              <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m16 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z" />
                <path d="m2 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z" />
                <path d="M7 21h10" />
                <path d="M12 3v18" />
                <path d="M3 7h2c2 0 5-1 7-2 2 1 5 2 7 2h2" />
              </svg>
            </div>
            <h3
              class="font-display font-bold text-xl text-slate-900 mb-3 group-hover:text-purple-600 transition-colors">
              Legal Compliance</h3>
            <p class="text-slate-500 leading-relaxed">Hindari sanksi dan denda dengan memastikan operasional sesuai
              regulasi pemerintah.</p>
          </div>

          <!-- Benefit Card 3 -->
          <div
            class="group bg-white rounded-3xl p-8 shadow-lg shadow-slate-200/50 hover:shadow-2xl hover:shadow-brand-500/10 transition-all duration-500 hover:-translate-y-2 border border-slate-100 reveal reveal-up delay-300">
            <div
              class="w-14 h-14 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center mb-6 group-hover:bg-amber-600 group-hover:text-white transition-colors duration-300">
              <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="22 7 13.5 15.5 8.5 10.5 2 17" />
                <polyline points="16 7 22 7 22 13" />
              </svg>
            </div>
            <h3 class="font-display font-bold text-xl text-slate-900 mb-3 group-hover:text-amber-600 transition-colors">
              Productivity</h3>
            <p class="text-slate-500 leading-relaxed">Lingkungan aman mengurangi *downtime* akibat insiden, meningkatkan
              fokus kerja.</p>
          </div>

          <!-- Benefit Card 4 -->
          <div
            class="group bg-white rounded-3xl p-8 shadow-lg shadow-slate-200/50 hover:shadow-2xl hover:shadow-brand-500/10 transition-all duration-500 hover:-translate-y-2 border border-slate-100 reveal reveal-up delay-400">
            <div
              class="w-14 h-14 rounded-2xl bg-teal-50 text-teal-600 flex items-center justify-center mb-6 group-hover:bg-teal-600 group-hover:text-white transition-colors duration-300">
              <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path
                  d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-5.82 3.25L7.38 14.14 2 9.27l6.91-1.01L12 2z" />
              </svg>
            </div>
            <h3 class="font-display font-bold text-xl text-slate-900 mb-3 group-hover:text-teal-600 transition-colors">
              Trust & Image</h3>
            <p class="text-slate-500 leading-relaxed">Bangun reputasi positif di mata klien dan investor sebagai
              perusahaan yang bertanggung jawab.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- STEPS SECTION (TIMELINE) -->
    <section id="steps" class="py-24 bg-white">
      <div class="max-w-5xl mx-auto px-6">
        <div class="text-center mb-16 reveal reveal-scale">
          <span class="text-brand-600 font-bold tracking-widest text-sm uppercase">Roadmap</span>
          <h2 class="font-display text-4xl font-bold text-slate-900 mt-2">Tahapan Implementasi</h2>
        </div>

        <div class="relative space-y-12">
          <!-- Vertical Line -->
          <div class="absolute left-4 md:left-1/2 top-0 bottom-0 w-1 bg-slate-100 transform md:-translate-x-1/2"></div>

          <!-- Step 1 -->
          <div class="relative flex flex-col md:flex-row items-center gap-8 reveal reveal-up">
            <div class="w-full md:w-1/2 md:text-right order-2 md:order-1 pl-12 md:pl-0 md:pr-12">
              <h3 class="font-display font-bold text-xl text-slate-900 mb-2">1. Identifikasi & Gap Analysis</h3>
              <p class="text-slate-500">Audit awal untuk mengetahui kondisi K3 saat ini dibandingkan persyaratan ISO
                45001.</p>
            </div>
            <div
              class="absolute left-0 md:left-1/2 transform md:-translate-x-1/2 flex items-center justify-center w-9 h-9 bg-brand-600 text-white rounded-full border-4 border-white shadow-lg z-10 font-bold text-sm">
              1</div>
            <div class="w-full md:w-1/2 order-3 md:order-2 pl-12 md:pl-12"></div>
          </div>

          <!-- Step 2 -->
          <div class="relative flex flex-col md:flex-row items-center gap-8 reveal reveal-up delay-100">
            <div class="w-full md:w-1/2 md:text-right order-2 md:order-1 pl-12 md:pl-0 md:pr-12"></div>
            <div
              class="absolute left-0 md:left-1/2 transform md:-translate-x-1/2 flex items-center justify-center w-9 h-9 bg-white text-brand-600 rounded-full border-4 border-brand-100 shadow-lg z-10 font-bold text-sm">
              2</div>
            <div class="w-full md:w-1/2 order-3 md:order-2 pl-12 md:pl-12">
              <h3 class="font-display font-bold text-xl text-slate-900 mb-2">2. Desain Sistem & Dokumentasi</h3>
              <p class="text-slate-500">Menyusun kebijakan, manual K3, prosedur wajib, dan instruksi kerja yang relevan.
              </p>
            </div>
          </div>

          <!-- Step 3 -->
          <div class="relative flex flex-col md:flex-row items-center gap-8 reveal reveal-up delay-200">
            <div class="w-full md:w-1/2 md:text-right order-2 md:order-1 pl-12 md:pl-0 md:pr-12">
              <h3 class="font-display font-bold text-xl text-slate-900 mb-2">3. Sosialisasi & Implementasi</h3>
              <p class="text-slate-500">Pelatihan karyawan dan penerapan prosedur di lapangan secara konsisten.</p>
            </div>
            <div
              class="absolute left-0 md:left-1/2 transform md:-translate-x-1/2 flex items-center justify-center w-9 h-9 bg-white text-brand-600 rounded-full border-4 border-brand-100 shadow-lg z-10 font-bold text-sm">
              3</div>
            <div class="w-full md:w-1/2 order-3 md:order-2 pl-12 md:pl-12"></div>
          </div>

          <!-- Step 4 -->
          <div class="relative flex flex-col md:flex-row items-center gap-8 reveal reveal-up delay-300">
            <div class="w-full md:w-1/2 md:text-right order-2 md:order-1 pl-12 md:pl-0 md:pr-12"></div>
            <div
              class="absolute left-0 md:left-1/2 transform md:-translate-x-1/2 flex items-center justify-center w-9 h-9 bg-accent-500 text-white rounded-full border-4 border-white shadow-lg z-10 font-bold text-sm">
              4</div>
            <div class="w-full md:w-1/2 order-3 md:order-2 pl-12 md:pl-12">
              <h3 class="font-display font-bold text-xl text-slate-900 mb-2">4. Audit Internal & Sertifikasi</h3>
              <p class="text-slate-500">Evaluasi efektivitas sistem sebelum audit eksternal oleh badan sertifikasi.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- CTA / CERTIFICATION SECTION -->
    <section id="certification" class="py-24 px-6">
      <div class="max-w-6xl mx-auto relative rounded-[3rem] overflow-hidden reveal reveal-scale">
        <!-- Background Image -->
        <div class="absolute inset-0">
          <img src="https://images.unsplash.com/photo-1557804506-669a67965ba0?auto=format&fit=crop&w=1600&q=80"
            alt="Office" class="w-full h-full object-cover" />
          <div class="absolute inset-0 bg-slate-900/90 mix-blend-multiply"></div>
          <div class="absolute inset-0 bg-gradient-to-r from-brand-900/90 to-accent-900/80"></div>
        </div>

        <div class="relative z-10 p-12 lg:p-24 text-center">
          <h2 class="font-display text-4xl lg:text-5xl font-bold text-white mb-6">Siap untuk Sertifikasi?</h2>
          <p class="text-brand-100 text-lg lg:text-xl max-w-2xl mx-auto mb-10 leading-relaxed">
            Dapatkan pendampingan profesional dari Kavari. Kami memandu Anda dari nol hingga sertifikat ISO 45001
            terbit.
          </p>
          <div class="flex flex-col sm:flex-row justify-center gap-4">
            <a href="#"
              class="px-8 py-4 bg-white text-brand-700 rounded-full font-bold hover:bg-brand-50 transition shadow-lg transform hover:-translate-y-1">
              Hubungi Konsultan
            </a>
          </div>
        </div>

        <!-- Abstract Shapes -->
        <div class="absolute top-0 right-0 p-12 opacity-10">
          <svg width="200" height="200" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="100" cy="100" r="90" stroke="white" stroke-width="20" />
          </svg>
        </div>
        <div class="absolute bottom-0 left-0 p-12 opacity-10 rotate-180">
          <svg width="150" height="150" viewBox="0 0 100 100" fill="none">
            <rect x="0" y="0" width="100" height="100" stroke="white" stroke-width="10" />
          </svg>
        </div>
      </div>
    </section>
  </main>

    <!-- footer part start-->
      <footer class="footer-area">
      <?php include 'footer.php'; ?>
      </footer>
      <!-- footer part end-->
       
  <!-- INTERACTIVITY SCRIPT -->
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      // Directional Scroll Reveal
      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('active');
          }
        });
      }, { threshold: 0.15, rootMargin: "0px 0px -50px 0px" });

      document.querySelectorAll('.reveal').forEach((el) => {
        observer.observe(el);
      });

      // Mobile Menu Toggle (Updated for new ID 'menuButton' and 'mobileMenu')
      const menuBtn = document.getElementById('menuButton');
      const mobileMenu = document.getElementById('mobileMenu');

      if (menuBtn && mobileMenu) {
        menuBtn.addEventListener('click', () => {
          mobileMenu.classList.toggle('hidden');
        });
      }

      // Company Dropdown Toggle (Updated for new ID 'companyToggle')
      const companyToggle = document.getElementById('companyToggle');
      const companyMenu = document.getElementById('companyMenu');
      const companyArrow = document.getElementById('companyArrow');

      if (companyToggle && companyMenu && companyArrow) {
        companyToggle.addEventListener('click', () => {
          const isHidden = companyMenu.classList.contains('hidden');
          if (isHidden) {
            companyMenu.classList.remove('hidden');
            companyMenu.classList.add('flex');
            companyArrow.classList.add('rotate-180');
          } else {
            companyMenu.classList.add('hidden');
            companyMenu.classList.remove('flex');
            companyArrow.classList.remove('rotate-180');
          }
        });
      }
    });
  </script>
</body>

</html>