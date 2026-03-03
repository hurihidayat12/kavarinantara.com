<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <link rel="icon" type="image/svg+xml" href="/vite.svg" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Panduan IT Audit</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
    rel="stylesheet">
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Inter', 'sans-serif'],
          },
          colors: {
            primary: {
              50: '#eff6ff',
              100: '#dbeafe',
              500: '#3b82f6',
              600: '#2563eb',
              700: '#1d4ed8',
              900: '#1e3a8a',
            }
          },
          animation: {
            'fade-in-down': 'fadeInDown 0.3s ease-out',
            'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
          },
          keyframes: {
            fadeInDown: {
              '0%': { opacity: '0', transform: 'translateY(-10px)' },
              '100%': { opacity: '1', transform: 'translateY(0)' },
            }
          }
        }
      }
    }
  </script>
  <style>
    html {
      scroll-behavior: smooth;
    }

    body {
      background-color: #f8fafc;
      color: #1e293b;
    }

    /* Animation Classes */
    .reveal {
      opacity: 0;
      transition: all 1s ease-out;
    }

    .reveal-up {
      transform: translateY(40px);
    }

    .reveal-left {
      transform: translateX(-40px);
    }

    .reveal-right {
      transform: translateX(40px);
    }

    .reveal.active {
      opacity: 1;
      transform: translate(0, 0);
    }

    /* Specific adjustments */
    .glass-effect {
      background: rgba(255, 255, 255, 0.9);
      backdrop-filter: blur(10px);
    }
  </style>
  <script type="importmap">
{
  "imports": {
    "react": "https://esm.sh/react@^19.2.3",
    "react/": "https://esm.sh/react@^19.2.3/"
  }
}
</script>
</head>

<body class="font-sans antialiased selection:bg-blue-200 selection:text-blue-900">

    <!-- header bagian -->
      <header class="main_menu">
        <?php include 'header.php'; ?>
      </header>
      <!-- header finish -->
  
 <main>
  <!-- Hero Section -->
  <section class="relative min-h-screen flex items-center justify-center overflow-hidden bg-slate-50 pt-15">
    <!-- Background Shapes -->
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden z-0">
      <div class="absolute -top-[20%] -left-[10%] w-[60%] h-[60%] rounded-full bg-blue-200/30 blur-3xl animate-pulse">
      </div>
      <div
        class="absolute top-[40%] -right-[10%] w-[50%] h-[50%] rounded-full bg-indigo-200/30 blur-3xl animate-pulse-slow">
      </div>
    </div>

    <div class="container mx-auto px-6 z-10 grid md:grid-cols-2 gap-12 items-center">
      <div class="text-left space-y-6">
        <div class="reveal reveal-up">
          <span
            class="inline-block py-1 px-3 rounded-full bg-blue-100 text-blue-700 text-xs font-bold tracking-wider uppercase mb-4">
            Panduan Lengkap
          </span>
          <h1 class="text-5xl md:text-6xl lg:text-7xl font-extrabold text-slate-900 leading-tight">
            Optimalkan <br />
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-500">
              Sistem TI
            </span> Anda
          </h1>
        </div>

        <div class="reveal reveal-up" style="transition-delay: 200ms;">
          <p class="text-lg text-slate-600 max-w-lg leading-relaxed">
            Jaminan keamanan, efisiensi, dan kepatuhan dalam era digital.
            Pelajari bagaimana IT Audit melindungi aset digital organisasi Anda.
          </p>
        </div>


      </div>

      <div class="reveal reveal-left relative hidden md:block" style="transition-delay: 300ms;">
        <div
          class="relative z-10 rounded-3xl overflow-hidden shadow-2xl border-4 border-white transform rotate-2 hover:rotate-0 transition-all duration-500">
          <img src="assets/Audit-Requirements.jpg" alt="Data Center Technology" class="w-full h-auto object-cover" />
          <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent flex items-end p-8">
            <div class="bg-white/10 backdrop-blur-md p-4 rounded-xl border border-white/20 text-white">
              <p class="font-bold text-sm">Status Sistem</p>
              <div class="flex items-center gap-2 mt-2">
                <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
                <span class="text-xs">Aman & Terkendali</span>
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
    <div class="container mx-auto px-6">
      <div class="grid md:grid-cols-2 gap-16 items-center">
        <div class="reveal reveal-right order-2 md:order-1 relative">
          <div class="grid grid-cols-2 gap-4">
            <img src="assets/lnz2.jpg" alt="Code Analysis"
              class="rounded-2xl shadow-lg w-full h-64 object-cover transform translate-y-8" />
            <img src="assets/lnz.jpeg" alt="Audit Meeting" class="rounded-2xl shadow-lg w-full h-64 object-cover" />
          </div>
          <!-- Floating Badge -->
          <div
            class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-white p-6 rounded-2xl shadow-xl max-w-xs text-center border border-slate-100">
            <p class="text-4xl font-bold text-primary-600 mb-1">100%</p>
            <p class="text-sm text-slate-500 font-medium">Evaluasi Independen</p>
          </div>
        </div>

        <div class="reveal reveal-up order-1 md:order-2">
          <h2 class="text-4xl font-bold text-slate-900 mb-6">
            Apa itu <span class="text-primary-600">IT Audit</span>?
          </h2>
          <div class="h-1 w-20 bg-primary-500 mb-8 rounded-full"></div>

          <p class="text-lg text-slate-600 mb-6 leading-relaxed">
            IT Audit merujuk pada proses <strong>evaluasi independen</strong> terhadap sistem teknologi informasi (TI)
            dalam sebuah organisasi.
          </p>
          <p class="text-slate-600 mb-8 leading-relaxed">
            Tujuan utama dari audit ini adalah untuk menilai efektivitas, efisiensi, dan kepatuhan sistem TI terhadap
            kebijakan internal, standar industri, dan peraturan yang relevan. IT audit memastikan bahwa infrastruktur TI
            beroperasi secara optimal, aman, dan sesuai dengan regulasi yang berlaku.
          </p>

          <div class="flex flex-col gap-4">
            <div class="flex items-center gap-3">
              <div class="w-6 h-6 rounded-full bg-green-100 flex items-center justify-center text-green-600">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                  stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                  <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
              </div>
              <span class="font-medium text-slate-800">Evaluasi Efektivitas</span>
            </div>
            <div class="flex items-center gap-3">
              <div class="w-6 h-6 rounded-full bg-green-100 flex items-center justify-center text-green-600">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                  stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                  <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
              </div>
              <span class="font-medium text-slate-800">Efisiensi Sistem</span>
            </div>
            <div class="flex items-center gap-3">
              <div class="w-6 h-6 rounded-full bg-green-100 flex items-center justify-center text-green-600">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                  stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                  <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
              </div>
              <span class="font-medium text-slate-800">Kepatuhan Regulasi</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Importance Section -->
  <section id="importance" class="py-24 bg-slate-50">
    <div class="container mx-auto px-6">
      <div class="text-center mb-16 max-w-3xl mx-auto">
        <div class="reveal reveal-up">
          <h2 class="text-3xl md:text-4xl font-bold text-slate-900 mb-4">Mengapa IT Audit Penting?</h2>
          <p class="text-slate-600 text-lg">
            Peran krusial dalam memastikan teknologi informasi mendukung operasional organisasi secara aman dan efisien.
          </p>
        </div>
      </div>

      <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
        <!-- Item 1 -->
        <div class="reveal reveal-up h-full" style="transition-delay: 0ms;">
          <div
            class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 h-full border border-slate-100 flex flex-col">
            <div
              class="bg-slate-50 w-16 h-16 rounded-2xl flex items-center justify-center mb-6 shadow-inner text-blue-600">
              <!-- ShieldCheckIcon -->
              <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10" />
                <path d="m9 12 2 2 4-4" />
              </svg>
            </div>
            <h3 class="text-xl font-bold text-slate-800 mb-3">Identifikasi Risiko Keamanan</h3>
            <p class="text-slate-600 text-sm leading-relaxed flex-grow">
              Membantu mengidentifikasi kerentanannya dalam sistem TI, mengurangi risiko yang dapat merugikan
              organisasi.
            </p>
          </div>
        </div>
        <!-- Item 2 -->
        <div class="reveal reveal-up h-full" style="transition-delay: 100ms;">
          <div
            class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 h-full border border-slate-100 flex flex-col">
            <div
              class="bg-slate-50 w-16 h-16 rounded-2xl flex items-center justify-center mb-6 shadow-inner text-indigo-600">
              <!-- ScaleIcon -->
              <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m16 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z" />
                <path d="m2 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z" />
                <path d="M7 21h10" />
                <path d="M12 3v18" />
                <path d="M3 7h2c2 0 5-1 7-2 2 1 5 2 7 2h2" />
              </svg>
            </div>
            <h3 class="text-xl font-bold text-slate-800 mb-3">Penilaian Kepatuhan</h3>
            <p class="text-slate-600 text-sm leading-relaxed flex-grow">
              Memastikan organisasi mematuhi peraturan seperti GDPR, HIPAA, dan standar industri lainnya.
            </p>
          </div>
        </div>
        <!-- Item 3 -->
        <div class="reveal reveal-up h-full" style="transition-delay: 200ms;">
          <div
            class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 h-full border border-slate-100 flex flex-col">
            <div
              class="bg-slate-50 w-16 h-16 rounded-2xl flex items-center justify-center mb-6 shadow-inner text-yellow-500">
              <!-- ZapIcon -->
              <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path
                  d="M4 14a1 1 0 0 1-.78-1.63l9.9-10.2a.5.5 0 0 1 .86.46l-1.92 6.02A1 1 0 0 0 13 10h7a1 1 0 0 1 .78 1.63l-9.9 10.2a.5.5 0 0 1-.86-.46l1.92-6.02A1 1 0 0 0 11 14H4Z" />
              </svg>
            </div>
            <h3 class="text-xl font-bold text-slate-800 mb-3">Efisiensi Operasional</h3>
            <p class="text-slate-600 text-sm leading-relaxed flex-grow">
              Menilai kinerja infrastruktur TI untuk mengidentifikasi potensi peningkatan dan mengurangi biaya
              operasional.
            </p>
          </div>
        </div>
        <!-- Item 4 -->
        <div class="reveal reveal-up h-full" style="transition-delay: 300ms;">
          <div
            class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 h-full border border-slate-100 flex flex-col">
            <div
              class="bg-slate-50 w-16 h-16 rounded-2xl flex items-center justify-center mb-6 shadow-inner text-emerald-500">
              <!-- LockIcon -->
              <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect width="18" height="11" x="3" y="11" rx="2" ry="2" />
                <path d="M7 11V7a5 5 0 0 1 10 0v4" />
              </svg>
            </div>
            <h3 class="text-xl font-bold text-slate-800 mb-3">Perlindungan Aset Digital</h3>
            <p class="text-slate-600 text-sm leading-relaxed flex-grow">
              Melindungi aset digital organisasi (data dan aplikasi) dari ancaman internal maupun eksternal.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Process Section -->
  <section id="process" class="py-24 bg-white overflow-hidden">
    <div class="container mx-auto px-6">
      <div class="reveal reveal-up mb-16">
        <h2 class="text-4xl font-bold text-slate-900 mb-4">Proses IT Audit</h2>
        <div class="h-1 w-20 bg-primary-500 rounded-full"></div>
      </div>

      <div class="relative">
        <!-- Connecting Line (Desktop) -->
        <div class="absolute left-1/2 transform -translate-x-1/2 h-full w-1 bg-slate-100 hidden md:block"></div>

        <div class="space-y-12 md:space-y-0">
          <!-- Step 1 -->
          <div class="flex flex-col md:flex-row items-center justify-between md:gap-16">
            <div class="w-full md:w-5/12 reveal reveal-right">
              <div
                class="p-8 rounded-2xl border border-slate-100 shadow-lg bg-white relative group hover:border-blue-300 transition-colors md:text-right">
                <div
                  class="md:hidden absolute -top-5 left-8 bg-blue-600 text-white w-10 h-10 rounded-full flex items-center justify-center font-bold shadow-lg">
                  01</div>
                <h3 class="text-xl font-bold text-slate-900 mb-2 mt-2 md:mt-0">Perencanaan dan Persiapan</h3>
                <p class="text-slate-600 text-sm leading-relaxed">Penentuan ruang lingkup audit, penetapan tujuan,
                  pemilihan standar, serta identifikasi area kritis (keamanan, kebijakan data).</p>
              </div>
            </div>
            <div class="hidden md:flex w-2/12 justify-center z-10">
              <div
                class="w-14 h-14 bg-white border-4 border-blue-50 text-blue-600 rounded-full flex items-center justify-center font-bold text-lg shadow-md">
                01</div>
            </div>
            <div class="hidden md:block w-5/12"></div>
          </div>

          <!-- Step 2 -->
          <div class="flex flex-col md:flex-row-reverse items-center justify-between md:gap-16">
            <div class="w-full md:w-5/12 reveal reveal-left">
              <div
                class="p-8 rounded-2xl border border-slate-100 shadow-lg bg-white relative group hover:border-blue-300 transition-colors md:text-left">
                <div
                  class="md:hidden absolute -top-5 left-8 bg-blue-600 text-white w-10 h-10 rounded-full flex items-center justify-center font-bold shadow-lg">
                  02</div>
                <h3 class="text-xl font-bold text-slate-900 mb-2 mt-2 md:mt-0">Pengumpulan Data</h3>
                <p class="text-slate-600 text-sm leading-relaxed">Mengumpulkan info infrastruktur (hardware, software,
                  kebijakan) melalui wawancara, observasi, atau pengujian sistem.</p>
              </div>
            </div>
            <div class="hidden md:flex w-2/12 justify-center z-10">
              <div
                class="w-14 h-14 bg-white border-4 border-blue-50 text-blue-600 rounded-full flex items-center justify-center font-bold text-lg shadow-md">
                02</div>
            </div>
            <div class="hidden md:block w-5/12"></div>
          </div>

          <!-- Step 3 -->
          <div class="flex flex-col md:flex-row items-center justify-between md:gap-16">
            <div class="w-full md:w-5/12 reveal reveal-right">
              <div
                class="p-8 rounded-2xl border border-slate-100 shadow-lg bg-white relative group hover:border-blue-300 transition-colors md:text-right">
                <div
                  class="md:hidden absolute -top-5 left-8 bg-blue-600 text-white w-10 h-10 rounded-full flex items-center justify-center font-bold shadow-lg">
                  03</div>
                <h3 class="text-xl font-bold text-slate-900 mb-2 mt-2 md:mt-0">Evaluasi Sistem dan Kontrol</h3>
                <p class="text-slate-600 text-sm leading-relaxed">Analisis efektivitas kontrol keamanan, integritas,
                  ketersediaan, akses kontrol, cadangan data, dan pengelolaan risiko.</p>
              </div>
            </div>
            <div class="hidden md:flex w-2/12 justify-center z-10">
              <div
                class="w-14 h-14 bg-white border-4 border-blue-50 text-blue-600 rounded-full flex items-center justify-center font-bold text-lg shadow-md">
                03</div>
            </div>
            <div class="hidden md:block w-5/12"></div>
          </div>

          <!-- Step 4 -->
          <div class="flex flex-col md:flex-row-reverse items-center justify-between md:gap-16">
            <div class="w-full md:w-5/12 reveal reveal-left">
              <div
                class="p-8 rounded-2xl border border-slate-100 shadow-lg bg-white relative group hover:border-blue-300 transition-colors md:text-left">
                <div
                  class="md:hidden absolute -top-5 left-8 bg-blue-600 text-white w-10 h-10 rounded-full flex items-center justify-center font-bold shadow-lg">
                  04</div>
                <h3 class="text-xl font-bold text-slate-900 mb-2 mt-2 md:mt-0">Pengujian Keamanan</h3>
                <p class="text-slate-600 text-sm leading-relaxed">Uji penetrasi dan penilaian kerentanan untuk
                  mengidentifikasi celah keamanan yang dapat mengekspos data.</p>
              </div>
            </div>
            <div class="hidden md:flex w-2/12 justify-center z-10">
              <div
                class="w-14 h-14 bg-white border-4 border-blue-50 text-blue-600 rounded-full flex items-center justify-center font-bold text-lg shadow-md">
                04</div>
            </div>
            <div class="hidden md:block w-5/12"></div>
          </div>

          <!-- Step 5 -->
          <div class="flex flex-col md:flex-row items-center justify-between md:gap-16">
            <div class="w-full md:w-5/12 reveal reveal-right">
              <div
                class="p-8 rounded-2xl border border-slate-100 shadow-lg bg-white relative group hover:border-blue-300 transition-colors md:text-right">
                <div
                  class="md:hidden absolute -top-5 left-8 bg-blue-600 text-white w-10 h-10 rounded-full flex items-center justify-center font-bold shadow-lg">
                  05</div>
                <h3 class="text-xl font-bold text-slate-900 mb-2 mt-2 md:mt-0">Penyusunan Laporan</h3>
                <p class="text-slate-600 text-sm leading-relaxed">Merinci temuan utama, dampak, dan langkah mitigasi
                  yang direkomendasikan secara jelas.</p>
              </div>
            </div>
            <div class="hidden md:flex w-2/12 justify-center z-10">
              <div
                class="w-14 h-14 bg-white border-4 border-blue-50 text-blue-600 rounded-full flex items-center justify-center font-bold text-lg shadow-md">
                05</div>
            </div>
            <div class="hidden md:block w-5/12"></div>
          </div>

          <!-- Step 6 -->
          <div class="flex flex-col md:flex-row-reverse items-center justify-between md:gap-16">
            <div class="w-full md:w-5/12 reveal reveal-left">
              <div
                class="p-8 rounded-2xl border border-slate-100 shadow-lg bg-white relative group hover:border-blue-300 transition-colors md:text-left">
                <div
                  class="md:hidden absolute -top-5 left-8 bg-blue-600 text-white w-10 h-10 rounded-full flex items-center justify-center font-bold shadow-lg">
                  06</div>
                <h3 class="text-xl font-bold text-slate-900 mb-2 mt-2 md:mt-0">Tindak Lanjut</h3>
                <p class="text-slate-600 text-sm leading-relaxed">Memastikan rekomendasi perbaikan diimplementasikan
                  dengan benar untuk keberlanjutan.</p>
              </div>
            </div>
            <div class="hidden md:flex w-2/12 justify-center z-10">
              <div
                class="w-14 h-14 bg-white border-4 border-blue-50 text-blue-600 rounded-full flex items-center justify-center font-bold text-lg shadow-md">
                06</div>
            </div>
            <div class="hidden md:block w-5/12"></div>
          </div>

        </div>
      </div>
    </div>
  </section>

  <!-- Types Section -->
  <section id="types" class="py-24 bg-slate-900 text-white relative overflow-hidden">
    <!-- Background decoration -->
    <div class="absolute top-0 right-0 w-96 h-96 bg-blue-500/10 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 left-0 w-96 h-96 bg-indigo-500/10 rounded-full blur-3xl"></div>

    <div class="container mx-auto px-6 relative z-10">
      <div class="reveal reveal-up text-center mb-16">
        <h2 class="text-4xl font-bold mb-4">Jenis - Jenis IT Audit</h2>
        <p class="text-slate-300 max-w-2xl mx-auto">
          Berbagai pendekatan audit untuk memastikan cakupan menyeluruh terhadap teknologi organisasi Anda.
        </p>
      </div>

      <div class="grid md:grid-cols-2 gap-8">
        <!-- Type 1 -->
        <div class="reveal reveal-up h-full" style="transition-delay: 0ms;">
          <div
            class="group relative overflow-hidden rounded-2xl bg-slate-800 border border-slate-700 hover:border-slate-500 transition-all duration-300 h-full">
            <div class="absolute inset-0 h-full w-full opacity-20 group-hover:opacity-10 transition-opacity">
              <img src="https://picsum.photos/seed/security/600/400" alt="Audit Keamanan TI"
                class="w-full h-full object-cover" />
            </div>
            <div class="relative p-8 flex flex-col h-full">
              <div
                class="w-16 h-16 rounded-2xl bg-gradient-to-br from-blue-500 to-blue-700 flex items-center justify-center mb-6 shadow-lg transform group-hover:scale-110 transition-transform duration-300">
                <!-- ShieldCheckIcon (white) -->
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none"
                  stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10" />
                  <path d="m9 12 2 2 4-4" />
                </svg>
              </div>
              <h3 class="text-2xl font-bold mb-3">Audit Keamanan TI</h3>
              <p class="text-slate-400 leading-relaxed mb-6 flex-grow">Fokus pada keamanan jaringan dan perangkat keras.
                Memastikan data terlindungi dari ancaman internal & eksternal.</p>
            </div>
          </div>
        </div>

        <!-- Type 2 -->
        <div class="reveal reveal-up h-full" style="transition-delay: 100ms;">
          <div
            class="group relative overflow-hidden rounded-2xl bg-slate-800 border border-slate-700 hover:border-slate-500 transition-all duration-300 h-full">
            <div class="absolute inset-0 h-full w-full opacity-20 group-hover:opacity-10 transition-opacity">
              <img src="https://picsum.photos/seed/legal/600/400" alt="Audit Kepatuhan TI"
                class="w-full h-full object-cover" />
            </div>
            <div class="relative p-8 flex flex-col h-full">
              <div
                class="w-16 h-16 rounded-2xl bg-gradient-to-br from-indigo-500 to-indigo-700 flex items-center justify-center mb-6 shadow-lg transform group-hover:scale-110 transition-transform duration-300">
                <!-- FileTextIcon -->
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none"
                  stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z" />
                  <path d="M14 2v4a2 2 0 0 0 2 2h4" />
                  <path d="M10 9H8" />
                  <path d="M16 13H8" />
                  <path d="M16 17H8" />
                </svg>
              </div>
              <h3 class="text-2xl font-bold mb-3">Audit Kepatuhan TI</h3>
              <p class="text-slate-400 leading-relaxed mb-6 flex-grow">Memastikan organisasi mematuhi regulasi (GDPR,
                standar industri) dalam pengelolaan teknologi informasi.</p>
            </div>
          </div>
        </div>

        <!-- Type 3 -->
        <div class="reveal reveal-up h-full" style="transition-delay: 200ms;">
          <div
            class="group relative overflow-hidden rounded-2xl bg-slate-800 border border-slate-700 hover:border-slate-500 transition-all duration-300 h-full">
            <div class="absolute inset-0 h-full w-full opacity-20 group-hover:opacity-10 transition-opacity">
              <img src="https://picsum.photos/seed/serverroom/600/400" alt="Audit Infrastruktur TI"
                class="w-full h-full object-cover" />
            </div>
            <div class="relative p-8 flex flex-col h-full">
              <div
                class="w-16 h-16 rounded-2xl bg-gradient-to-br from-slate-600 to-slate-800 flex items-center justify-center mb-6 shadow-lg transform group-hover:scale-110 transition-transform duration-300">
                <!-- ServerIcon -->
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none"
                  stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <rect width="20" height="8" x="2" y="2" rx="2" ry="2" />
                  <rect width="20" height="8" x="2" y="14" rx="2" ry="2" />
                  <line x1="6" x2="6.01" y1="6" y2="6" />
                  <line x1="6" x2="6.01" y1="18" y2="18" />
                </svg>
              </div>
              <h3 class="text-2xl font-bold mb-3">Audit Infrastruktur TI</h3>
              <p class="text-slate-400 leading-relaxed mb-6 flex-grow">Evaluasi kinerja, ketersediaan, dan keandalan
                sistem. Cek sistem cadangan dan integritas aplikasi.</p>
            </div>
          </div>
        </div>

        <!-- Type 4 -->
        <div class="reveal reveal-up h-full" style="transition-delay: 300ms;">
          <div
            class="group relative overflow-hidden rounded-2xl bg-slate-800 border border-slate-700 hover:border-slate-500 transition-all duration-300 h-full">
            <div class="absolute inset-0 h-full w-full opacity-20 group-hover:opacity-10 transition-opacity">
              <img src="https://picsum.photos/seed/analysis/600/400" alt="Audit Pengelolaan Risiko"
                class="w-full h-full object-cover" />
            </div>
            <div class="relative p-8 flex flex-col h-full">
              <div
                class="w-16 h-16 rounded-2xl bg-gradient-to-br from-teal-500 to-teal-700 flex items-center justify-center mb-6 shadow-lg transform group-hover:scale-110 transition-transform duration-300">
                <!-- ActivityIcon -->
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none"
                  stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M22 12h-4l-3 9L9 3l-3 9H2" />
                </svg>
              </div>
              <h3 class="text-2xl font-bold mb-3">Audit Pengelolaan Risiko</h3>
              <p class="text-slate-400 leading-relaxed mb-6 flex-grow">Identifikasi dan pengelolaan risiko TI.
                Memastikan prosedur memadai untuk mengurangi risiko terkait.</p>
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

  <!-- Interactivity Script -->
  <script>
    // Scroll Animation Logic
    document.addEventListener("DOMContentLoaded", function () {
      const reveals = document.querySelectorAll(".reveal");

      const revealOnScroll = () => {
        const windowHeight = window.innerHeight;
        const elementVisible = 150;

        reveals.forEach((reveal) => {
          const elementTop = reveal.getBoundingClientRect().top;
          if (elementTop < windowHeight - elementVisible) {
            reveal.classList.add("active");
          }
        });
      };

      window.addEventListener("scroll", revealOnScroll);
      // Trigger once on load
      revealOnScroll();

      // Navbar Scroll Effect
      const navbar = document.getElementById("navbar");
      const logoText = navbar.querySelector("span.text-slate-800");

      window.addEventListener("scroll", () => {
        if (window.scrollY > 20) {
          navbar.classList.add("bg-white/90", "backdrop-blur-md", "shadow-md", "py-4");
          navbar.classList.remove("bg-transparent", "py-6");
        } else {
          navbar.classList.remove("bg-white/90", "backdrop-blur-md", "shadow-md", "py-4");
          navbar.classList.add("bg-transparent", "py-6");
        }
      });

      // Mobile Menu Toggle
      const btn = document.getElementById("mobile-menu-btn");
      const menu = document.getElementById("mobile-menu");
      const links = document.querySelectorAll(".mobile-link");

      btn.addEventListener("click", () => {
        menu.classList.toggle("hidden");
        menu.classList.toggle("flex");
      });

      links.forEach(link => {
        link.addEventListener("click", () => {
          menu.classList.add("hidden");
          menu.classList.remove("flex");
        });
      });

    });
  </script>
</body>

</html>