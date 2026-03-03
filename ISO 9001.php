<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Kavari | Panduan ISO 9001</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link
    href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Space+Grotesk:wght@500;700&display=swap"
    rel="stylesheet">
    
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Inter', 'sans-serif'],
            display: ['Space Grotesk', 'sans-serif'],
          },
          colors: {
            primary: {
              DEFAULT: '#4F46E5',
              50: '#eef2ff',
              100: '#e0e7ff',
              200: '#c7d2fe',
              300: '#a5b4fc',
              400: '#818cf8',
              500: '#6366f1',
              600: '#4F46E5',
              700: '#4338ca',
              900: '#312e81',
            }
          },
          animation: {
            'float-slow': 'float 6s ease-in-out infinite',
            'float-medium': 'float 5s ease-in-out infinite',
            'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
          },
          keyframes: {
            float: {
              '0%, 100%': { transform: 'translateY(0)' },
              '50%': { transform: 'translateY(-20px)' },
            }
          }
        }
      }
    }
  </script>
  <style>
    body {
      background-color: #ffffff;
      color: #0f172a;
      overflow-x: hidden;
    }

    /* Custom Scrollbar */
    ::-webkit-scrollbar {
      width: 8px;
    }

    ::-webkit-scrollbar-track {
      background: #f1f5f9;
    }

    ::-webkit-scrollbar-thumb {
      background: #cbd5e1;
      border-radius: 4px;
    }

    ::-webkit-scrollbar-thumb:hover {
      background: #94a3b8;
    }

    /* Scroll Reveal Classes */
    .reveal {
      opacity: 0;
      transform: translateY(30px);
      transition: all 0.8s cubic-bezier(0.5, 0, 0, 1);
    }

    .reveal.active {
      opacity: 1;
      transform: translateY(0);
    }

    /* Staggered delays */
    /* .delay-100 {
      transition-delay: 100ms;
    }

    .delay-200 {
      transition-delay: 200ms;
    }

    .delay-300 {
      transition-delay: 300ms; */
    /* } */
  </style>
  <script type="importmap">
{
  "imports": {
    "react": "https://esm.sh/react@^19.2.3",
    "lucide-react": "https://esm.sh/lucide-react@^0.561.0",
    "framer-motion": "https://esm.sh/framer-motion@^12.23.26",
    "react/": "https://esm.sh/react@^19.2.3/"
  }
}
</script>
</head>

<body class="antialiased flex flex-col min-h-screen">

   <!-- header bagian -->
   <header class="main_menu">
     <?php include 'header.php'; ?>
    </header>
<!-- header finish -->

  <!-- Main Content -->
  <main class="relative z-10 flex-grow">

    <!-- Hero Section -->
    <section class="relative overflow-hidden min-h-screen flex items-center justify-center pt-10 pb-20 bg-white">
      <!-- Background Elements -->
      <div class="absolute top-0 left-0 w-full h-full overflow-hidden -z-10 pointer-events-none">
        <div class="absolute -top-[10%] -left-[10%] w-[50%] h-[50%] bg-indigo-50/80 rounded-full blur-[120px]"></div>
        <div class="absolute top-[40%] -right-[10%] w-[40%] h-[60%] bg-blue-50/60 rounded-full blur-[100px]"></div>
        <div
          class="absolute inset-0 bg-[linear-gradient(to_right,#f1f5f9_1px,transparent_1px),linear-gradient(to_bottom,#f1f5f9_1px,transparent_1px)] bg-[size:24px_24px] opacity-40">
        </div>
      </div>

      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 grid lg:grid-cols-2 gap-12 items-center">
        <div class="reveal active">
          <div class="inline-flex items-center px-3 py-1 rounded-full bg-indigo-50 border border-indigo-100 mb-6">
            <span class="flex h-2 w-2 rounded-full bg-primary-600 mr-2 animate-pulse"></span>
            <span class="text-xs font-semibold uppercase tracking-wide text-indigo-700">Standar Internasional</span>
          </div>

          <h1 class="text-5xl md:text-7xl font-display font-bold leading-tight mb-6 text-slate-900">
            Panduan Lengkap <br />
            <span class="text-primary-600">ISO 9001</span>
          </h1>

          <p class="text-lg md:text-xl text-slate-600 mb-8 leading-relaxed max-w-lg">
            Menjamin kualitas dan efisiensi dalam organisasi Anda. Tingkatkan kepuasan pelanggan dan kepatuhan regulasi
            dengan standar kelas dunia.
          </p>

          <div class="flex flex-col sm:flex-row gap-4">
            <a href="#definition"
              class="inline-flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-lg text-white bg-primary-600 hover:bg-primary-700 transition-all shadow-lg hover:shadow-indigo-200">
              Mulai Pelajari
              <svg class="ml-2 w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
              </svg>
            </a>
            <a href="#benefits"
              class="inline-flex items-center justify-center px-8 py-3 border border-slate-300 text-base font-medium rounded-lg text-slate-700 hover:bg-slate-50 transition-all hover:border-slate-400 bg-white">
              Lihat Manfaat
            </a>
          </div>
        </div>

        <div class="relative hidden lg:block reveal delay-200">
          <div
            class="relative rounded-2xl overflow-hidden shadow-2xl border border-white/50 backdrop-blur-sm bg-white/30">
            <img
              src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
              alt="Technology Team" class="w-full h-full object-cover" />

            <!-- Floating Card 1 -->
            <div
              class="absolute bottom-10 left-10 z-20 bg-white/95 backdrop-blur border border-slate-200 p-4 rounded-xl shadow-xl max-w-xs animate-float-slow">
              <div class="flex items-start gap-3">
                <svg class="text-green-500 w-6 h-6 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none"
                  viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                  <h3 class="font-bold text-slate-900 text-sm">Efisiensi Terjamin</h3>
                  <p class="text-xs text-slate-500 mt-1">Mengurangi pemborosan operasional.</p>
                </div>
              </div>
            </div>

            <!-- Floating Card 2 -->
            <div
              class="absolute top-10 right-10 z-20 bg-white/95 backdrop-blur border border-slate-200 p-4 rounded-xl shadow-xl max-w-xs animate-float-medium">
              <div class="flex items-start gap-3">
                <div class="bg-indigo-50 p-1.5 rounded-lg">
                  <svg class="text-primary-600 w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                </div>
                <div>
                  <h3 class="font-bold text-slate-900 text-sm">Standar Global</h3>
                  <p class="text-xs text-slate-500 mt-1">Diakui di seluruh dunia.</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Definition Section -->
    <section id="definition" class="py-24 bg-slate-50 relative">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 gap-16 items-center">

          <div class="reveal">
            <h2 class="text-sm font-bold text-primary-600 uppercase tracking-widest mb-2">Pengenalan</h2>
            <h3 class="text-3xl md:text-4xl font-display font-bold text-slate-900 mb-6">Apa itu ISO 9001?</h3>
            <p class="text-slate-600 leading-relaxed mb-6 text-lg">
              ISO 9001 adalah standar internasional yang menetapkan persyaratan untuk sistem manajemen kualitas (QMS).
              Diterbitkan oleh ISO, standar ini berlaku untuk semua jenis organisasi, memastikan mereka secara konsisten
              memenuhi kebutuhan pelanggan dan regulasi yang relevan.
            </p>
            <div class="border-l-4 border-primary-600 pl-6 py-4 bg-white rounded-r-lg shadow-sm">
              <p class="text-slate-700 italic font-medium">
                "Fokus utama ISO 9001 adalah peningkatan berkelanjutan dan kepuasan pelanggan."
              </p>
            </div>
          </div>

          <div class="grid gap-6 reveal delay-200">
            <h3 class="text-2xl font-display font-bold text-slate-900 mb-2">Tujuan ISO 9001</h3>

            <!-- Item 1 -->
            <div
              class="flex items-start gap-4 bg-white p-6 rounded-xl border border-slate-200 shadow-sm hover:shadow-md hover:border-primary-200 transition-all group">
              <div class="bg-indigo-50 p-3 rounded-lg border border-indigo-100">
                <svg class="w-6 h-6 text-primary-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                  stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                </svg>
              </div>
              <div>
                <h4 class="text-lg font-bold text-slate-900 mb-1 group-hover:text-primary-600 transition-colors">
                  Efisiensi Operasional</h4>
                <p class="text-slate-500 text-sm">Meningkatkan proses internal, mengurangi pemborosan.</p>
              </div>
            </div>

            <!-- Item 2 -->
            <div
              class="flex items-start gap-4 bg-white p-6 rounded-xl border border-slate-200 shadow-sm hover:shadow-md hover:border-primary-200 transition-all group">
              <div class="bg-indigo-50 p-3 rounded-lg border border-indigo-100">
                <svg class="w-6 h-6 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                  stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
              </div>
              <div>
                <h4 class="text-lg font-bold text-slate-900 mb-1 group-hover:text-primary-600 transition-colors">
                  Kepatuhan Regulasi</h4>
                <p class="text-slate-500 text-sm">Sesuai dengan persyaratan hukum yang berlaku.</p>
              </div>
            </div>

            <!-- Item 3 -->
            <div
              class="flex items-start gap-4 bg-white p-6 rounded-xl border border-slate-200 shadow-sm hover:shadow-md hover:border-primary-200 transition-all group">
              <div class="bg-blue-50 p-3 rounded-lg border border-blue-100">
                <svg class="w-6 h-6 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                  stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
              </div>
              <div>
                <h4 class="text-lg font-bold text-slate-900 mb-1 group-hover:text-primary-600 transition-colors">
                  Peningkatan Berkelanjutan</h4>
                <p class="text-slate-500 text-sm">Evaluasi terus-menerus untuk hasil terbaik.</p>
              </div>
            </div>

          </div>
        </div>
      </div>
    </section>

    <!-- Benefits Section -->
    <section id="benefits" class="py-24 bg-white relative">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-16 reveal">
          <h2 class="text-sm font-bold text-primary-600 uppercase tracking-widest mb-2">Keuntungan</h2>
          <h3 class="text-3xl md:text-4xl font-display font-bold text-slate-900">Manfaat Implementasi</h3>
          <p class="mt-4 text-slate-500 max-w-2xl mx-auto">
            Transformasi organisasi Anda dengan standar kualitas yang diakui secara global.
          </p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
          <!-- Benefit 1 -->
          <div
            class="bg-white p-8 rounded-2xl border border-slate-200 shadow-lg shadow-slate-200/50 hover:border-primary-400 hover:shadow-xl transition-all group reveal delay-100">
            <div
              class="mb-6 bg-slate-50 w-16 h-16 rounded-xl flex items-center justify-center border border-slate-100 group-hover:bg-indigo-50 group-hover:border-indigo-100 transition-colors">
              <svg class="w-8 h-8 text-yellow-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138z" />
              </svg>
            </div>
            <h4 class="text-xl font-bold text-slate-900 mb-3 group-hover:text-primary-600 transition-colors">Kualitas
              Produk</h4>
            <p class="text-slate-600 leading-relaxed">Identifikasi dan kendalikan proses untuk hasil yang lebih
              konsisten.</p>
          </div>

          <!-- Benefit 2 -->
          <div
            class="bg-white p-8 rounded-2xl border border-slate-200 shadow-lg shadow-slate-200/50 hover:border-primary-400 hover:shadow-xl transition-all group reveal delay-200">
            <div
              class="mb-6 bg-slate-50 w-16 h-16 rounded-xl flex items-center justify-center border border-slate-100 group-hover:bg-indigo-50 group-hover:border-indigo-100 transition-colors">
              <svg class="w-8 h-8 text-primary-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5" />
              </svg>
            </div>
            <h4 class="text-xl font-bold text-slate-900 mb-3 group-hover:text-primary-600 transition-colors">Kepuasan
              Pelanggan</h4>
            <p class="text-slate-600 leading-relaxed">Memenuhi harapan pelanggan untuk memperkuat loyalitas jangka
              panjang.</p>
          </div>

          <!-- Benefit 3 -->
          <div
            class="bg-white p-8 rounded-2xl border border-slate-200 shadow-lg shadow-slate-200/50 hover:border-primary-400 hover:shadow-xl transition-all group reveal delay-300">
            <div
              class="mb-6 bg-slate-50 w-16 h-16 rounded-xl flex items-center justify-center border border-slate-100 group-hover:bg-indigo-50 group-hover:border-indigo-100 transition-colors">
              <svg class="w-8 h-8 text-green-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <h4 class="text-xl font-bold text-slate-900 mb-3 group-hover:text-primary-600 transition-colors">Efisiensi
              Biaya</h4>
            <p class="text-slate-600 leading-relaxed">Identifikasi pemborosan untuk mengurangi biaya operasional.</p>
          </div>

          <!-- Benefit 4 -->
          <div
            class="bg-white p-8 rounded-2xl border border-slate-200 shadow-lg shadow-slate-200/50 hover:border-primary-400 hover:shadow-xl transition-all group reveal delay-100">
            <div
              class="mb-6 bg-slate-50 w-16 h-16 rounded-xl flex items-center justify-center border border-slate-100 group-hover:bg-indigo-50 group-hover:border-indigo-100 transition-colors">
              <svg class="w-8 h-8 text-indigo-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
              </svg>
            </div>
            <h4 class="text-xl font-bold text-slate-900 mb-3 group-hover:text-primary-600 transition-colors">Reputasi
              Pasar</h4>
            <p class="text-slate-600 leading-relaxed">Sertifikasi menunjukkan komitmen serius terhadap kualitas.</p>
          </div>

          <!-- Benefit 5 -->
          <div
            class="bg-white p-8 rounded-2xl border border-slate-200 shadow-lg shadow-slate-200/50 hover:border-primary-400 hover:shadow-xl transition-all group reveal delay-200">
            <div
              class="mb-6 bg-slate-50 w-16 h-16 rounded-xl flex items-center justify-center border border-slate-100 group-hover:bg-indigo-50 group-hover:border-indigo-100 transition-colors">
              <svg class="w-8 h-8 text-red-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
              </svg>
            </div>
            <h4 class="text-xl font-bold text-slate-900 mb-3 group-hover:text-primary-600 transition-colors">Kepatuhan
              Hukum</h4>
            <p class="text-slate-600 leading-relaxed">Memenuhi persyaratan hukum dan peraturan yang berlaku.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Principles Section -->
    <section id="principles" class="py-24 bg-slate-50 relative overflow-hidden">
      <div class="absolute -right-20 top-20 w-96 h-96 bg-indigo-100 rounded-full blur-[100px]"></div>

      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
          <div class="relative reveal">
            <div
              class="absolute inset-0 bg-gradient-to-tr from-indigo-600 to-blue-600 rounded-2xl transform rotate-3 blur opacity-20">
            </div>
            <img
              src="https://images.unsplash.com/photo-1556761175-5973dc0f32e7?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
              alt="Management Meeting"
              class="relative rounded-2xl border border-white shadow-2xl w-full object-cover h-[500px]" />
            <div
              class="absolute bottom-8 left-8 right-8 bg-white/90 backdrop-blur p-6 rounded-xl border border-slate-200 shadow-lg">
              <h4 class="text-xl font-bold text-slate-900 mb-2">Fondasi Kuat</h4>
              <p class="text-slate-600 text-sm">7 Prinsip ini adalah kerangka kerja untuk manajemen kualitas yang
                sukses.</p>
            </div>
          </div>

          <div class="reveal delay-100">
            <h2 class="text-sm font-bold text-primary-600 uppercase tracking-widest mb-2">Core Values</h2>
            <h3 class="text-3xl md:text-4xl font-display font-bold text-slate-900 mb-10">Prinsip Dasar ISO 9001</h3>

            <div class="space-y-4">
              <!-- Principals List -->
              <div
                class="flex items-center p-4 bg-white rounded-lg hover:bg-indigo-50 border border-slate-200 hover:border-indigo-200 transition-all group shadow-sm">
                <div class="bg-indigo-50 p-3 rounded-md mr-4 group-hover:bg-white border border-indigo-100">
                  <svg class="w-5 h-5 text-primary-600" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                  </svg>
                </div>
                <div>
                  <h5 class="text-slate-900 font-bold">Fokus Pelanggan</h5>
                  <p class="text-slate-500 text-sm">Memahami dan memenuhi ekspektasi klien.</p>
                </div>
              </div>

              <div
                class="flex items-center p-4 bg-white rounded-lg hover:bg-indigo-50 border border-slate-200 hover:border-indigo-200 transition-all group shadow-sm">
                <div class="bg-indigo-50 p-3 rounded-md mr-4 group-hover:bg-white border border-indigo-100">
                  <svg class="w-5 h-5 text-primary-600" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                  </svg>
                </div>
                <div>
                  <h5 class="text-slate-900 font-bold">Kepemimpinan</h5>
                  <p class="text-slate-500 text-sm">Menetapkan arah jelas dan lingkungan suportif.</p>
                </div>
              </div>

              <div
                class="flex items-center p-4 bg-white rounded-lg hover:bg-indigo-50 border border-slate-200 hover:border-indigo-200 transition-all group shadow-sm">
                <div class="bg-indigo-50 p-3 rounded-md mr-4 group-hover:bg-white border border-indigo-100">
                  <svg class="w-5 h-5 text-primary-600" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                  </svg>
                </div>
                <div>
                  <h5 class="text-slate-900 font-bold">Keterlibatan Orang</h5>
                  <p class="text-slate-500 text-sm">Semua anggota terlibat dalam pencapaian tujuan.</p>
                </div>
              </div>

              <div
                class="flex items-center p-4 bg-white rounded-lg hover:bg-indigo-50 border border-slate-200 hover:border-indigo-200 transition-all group shadow-sm">
                <div class="bg-indigo-50 p-3 rounded-md mr-4 group-hover:bg-white border border-indigo-100">
                  <svg class="w-5 h-5 text-primary-600" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                  </svg>
                </div>
                <div>
                  <h5 class="text-slate-900 font-bold">Perbaikan Berkelanjutan</h5>
                  <p class="text-slate-500 text-sm">Selalu mencari cara meningkatkan sistem.</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Implementation Timeline -->
    <section id="implementation" class="py-24 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 reveal">
          <h2 class="text-sm font-bold text-primary-600 uppercase tracking-widest mb-2">Roadmap</h2>
          <h3 class="text-3xl md:text-4xl font-display font-bold text-slate-900">Tahapan Implementasi</h3>
        </div>

        <div class="relative">
          <!-- Center Line -->
          <div class="absolute left-4 md:left-1/2 top-0 bottom-0 w-1 bg-slate-200 md:-translate-x-1/2"></div>

          <div class="space-y-12">
            <!-- Step 1 -->
            <div class="relative flex items-center md:flex-row md:justify-between reveal">
              <div
                class="ml-12 md:ml-0 md:w-[45%] bg-white border border-slate-200 p-6 rounded-xl hover:border-primary-400 transition-colors shadow-lg shadow-slate-200/50 z-10 group">
                <h4 class="text-xl font-bold text-slate-900 mb-2">Persiapan & Perencanaan</h4>
                <p class="text-slate-600">Memahami standar, menentukan ruang lingkup, identifikasi proses.</p>
              </div>
              <div
                class="absolute left-4 md:left-1/2 w-4 h-4 bg-white rounded-full border-4 border-primary-600 md:-translate-x-1/2 z-20 shadow-md">
              </div>
              <div class="hidden md:block md:w-[45%]"></div>
            </div>

            <!-- Step 2 -->
            <div class="relative flex items-center md:flex-row-reverse md:justify-between reveal">
              <div
                class="ml-12 md:ml-0 md:w-[45%] bg-white border border-slate-200 p-6 rounded-xl hover:border-primary-400 transition-colors shadow-lg shadow-slate-200/50 z-10 group">
                <h4 class="text-xl font-bold text-slate-900 mb-2">Menetapkan Sistem QMS</h4>
                <p class="text-slate-600">Mendefinisikan proses, prosedur, kebijakan, dan tanggung jawab.</p>
              </div>
              <div
                class="absolute left-4 md:left-1/2 w-4 h-4 bg-white rounded-full border-4 border-primary-600 md:-translate-x-1/2 z-20 shadow-md">
              </div>
              <div class="hidden md:block md:w-[45%]"></div>
            </div>

            <!-- Step 3 -->
            <div class="relative flex items-center md:flex-row md:justify-between reveal">
              <div
                class="ml-12 md:ml-0 md:w-[45%] bg-white border border-slate-200 p-6 rounded-xl hover:border-primary-400 transition-colors shadow-lg shadow-slate-200/50 z-10 group">
                <h4 class="text-xl font-bold text-slate-900 mb-2">Pelatihan & Sosialisasi</h4>
                <p class="text-slate-600">Memberikan pelatihan kepada seluruh karyawan mengenai standar.</p>
              </div>
              <div
                class="absolute left-4 md:left-1/2 w-4 h-4 bg-white rounded-full border-4 border-primary-600 md:-translate-x-1/2 z-20 shadow-md">
              </div>
              <div class="hidden md:block md:w-[45%]"></div>
            </div>

            <!-- Step 4 -->
            <div class="relative flex items-center md:flex-row-reverse md:justify-between reveal">
              <div
                class="ml-12 md:ml-0 md:w-[45%] bg-white border border-slate-200 p-6 rounded-xl hover:border-primary-400 transition-colors shadow-lg shadow-slate-200/50 z-10 group">
                <h4 class="text-xl font-bold text-slate-900 mb-2">Dokumentasi</h4>
                <p class="text-slate-600">Menyusun kebijakan kualitas, prosedur, dan instruksi kerja.</p>
              </div>
              <div
                class="absolute left-4 md:left-1/2 w-4 h-4 bg-white rounded-full border-4 border-primary-600 md:-translate-x-1/2 z-20 shadow-md">
              </div>
              <div class="hidden md:block md:w-[45%]"></div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Certification Section -->
    <section id="certification" class="py-24 bg-slate-50 relative border-t border-slate-200">
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="reveal">
          <h2 class="text-sm font-bold text-primary-600 uppercase tracking-widest mb-2">Final Step</h2>
          <h3 class="text-3xl md:text-4xl font-display font-bold text-slate-900 mb-6">Proses Sertifikasi</h3>
          <p class="text-slate-600 mb-12">
            Bukti kepatuhan terhadap standar internasional. Proses ini melibatkan audit ketat oleh lembaga
            terakreditasi.
          </p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
          <div
            class="bg-white p-8 rounded-2xl flex flex-col items-center relative overflow-hidden shadow-md hover:shadow-xl transition-shadow border border-slate-200 reveal delay-100">
            <div
              class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-primary-600 to-transparent">
            </div>
            <div class="mb-4 bg-indigo-50 p-4 rounded-full border border-indigo-100">
              <svg class="w-8 h-8 text-primary-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
              </svg>
            </div>
            <h4 class="text-lg font-bold text-slate-900 mb-2">Audit Tahap 1</h4>
            <p class="text-slate-500 text-sm">Pemeriksaan dokumentasi dan kesiapan sistem.</p>
          </div>

          <div
            class="bg-white p-8 rounded-2xl flex flex-col items-center relative overflow-hidden shadow-md hover:shadow-xl transition-shadow border border-slate-200 reveal delay-200">
            <div
              class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-primary-600 to-transparent">
            </div>
            <div class="mb-4 bg-indigo-50 p-4 rounded-full border border-indigo-100">
              <svg class="w-8 h-8 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
              </svg>
            </div>
            <h4 class="text-lg font-bold text-slate-900 mb-2">Audit Tahap 2</h4>
            <p class="text-slate-500 text-sm">Pemeriksaan lapangan implementasi.</p>
          </div>

          <div
            class="bg-white p-8 rounded-2xl flex flex-col items-center relative overflow-hidden shadow-md hover:shadow-xl transition-shadow border border-slate-200 reveal delay-300">
            <div
              class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-primary-600 to-transparent">
            </div>
            <div class="mb-4 bg-indigo-50 p-4 rounded-full border border-indigo-100">
              <svg class="w-8 h-8 text-primary-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
              </svg>
            </div>
            <h4 class="text-lg font-bold text-slate-900 mb-2">Sertifikat</h4>
            <p class="text-slate-500 text-sm">Sertifikat resmi diberikan jika standar terpenuhi.</p>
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

  <!-- Interactive Scripts -->
  <script>
    // 1. Mobile Menu Toggle
    const menuBtn = document.getElementById('menuButton');
    const mobileMenu = document.getElementById('mobileMenu');

    if (menuBtn && mobileMenu) {
      menuBtn.addEventListener('click', () => {
        mobileMenu.classList.toggle('hidden');
      });
    }

    // 2. Company Accordion Toggle (Mobile)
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

    // 3. Scroll Reveal Animation (Existing Logic)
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

    document.querySelectorAll('.reveal').forEach(el => {
      observer.observe(el);
    });
  </script>
</body>

</html>
