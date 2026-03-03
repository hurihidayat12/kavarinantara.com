
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Graphic Desain & Branding</title>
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

  <!-- Main Content -->
  <main class="flex flex-col items-center w-full">

    <!-- Hero Section -->
    <section class="relative w-full h-[90vh] flex flex-col items-center justify-center overflow-hidden">
      <div class="absolute inset-0 z-0">
        <img src="https://picsum.photos/1920/1080?grayscale&blur=2" alt="Office Background"
          class="w-full h-full object-cover opacity-80" />
        <div class="absolute inset-0 bg-gradient-to-t from-white via-white/90 to-brand-light/40"></div>
        <div class="absolute inset-0 bg-white/40 backdrop-blur-[1px]"></div>
      </div>

      <div class="relative z-10 max-w-4xl px-6 text-center mt-10 reveal active">
        <span
          class="inline-block py-1.5 px-4 rounded-full bg-blue-50 border border-blue-100 text-xs font-bold tracking-wider text-brand-blue mb-6 uppercase">
          Digital Identity Solutions
        </span>
        <h1 class="text-5xl md:text-7xl font-bold tracking-tight text-deep-tech mb-6 leading-[1.1]">
          Graphic Design <br />
          <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-blue to-brand-dark">
            & Branding
          </span>
        </h1>
        <p class="text-lg md:text-xl text-gray-600 max-w-2xl mx-auto leading-relaxed mb-10">
          Creative visual design, logo development, dan aset branding yang meningkatkan identitas digital Anda ke level
          berikutnya.
        </p>
      </div>
    </section>

    <!-- Main Content Container (Full Width) -->
    <div class="w-full max-w-[1920px] px-6 md:px-12 lg:px-20 pb-24 space-y-32">

      <!-- Introduction Section -->
      <section id="intro" class="pt-10 scroll-mt-32">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-24 items-start">
          <div class="lg:col-span-5 reveal">
            <div class="sticky top-32">
              <h2 class="text-3xl md:text-5xl font-bold mb-6 text-deep-tech leading-tight">
                Apa itu <br />
                Graphic Design <br />
                <span class="text-brand-blue">& Branding?</span>
              </h2>
              <div class="h-1.5 w-24 bg-brand-blue rounded-full mb-8"></div>
              <p class="text-gray-600 leading-relaxed text-lg lg:text-xl">
                Di era digital, brand bukan lagi sekadar logo. Brand adalah cara orang mengingat, merasakan, dan
                mempercayai bisnis kamu.
              </p>
            </div>
          </div>

          <div class="lg:col-span-7 space-y-8">
            <div
              class="bg-white rounded-xl shadow-lg p-6 flex flex-col items-start space-y-4 hover:shadow-blue-400 hover:-translate-y-2 transition-all duration-300 border border-gray-100 h-full hover:border-blue-300">
              <h3 class="text-2xl font-bold mb-4 text-deep-tech">Esensi Visual</h3>
              <p class="text-gray-600 mb-8 text-lg">
                Layanan kami menerjemahkan nilai inti perusahaan Anda menjadi bahasa visual yang dapat dimengerti dan
                dirasakan oleh audiens.
              </p>

              <div class="space-y-6">
                <!-- Feature Item 1 -->
                <div class="flex items-center gap-5 group">
                  <div
                    class="w-12 h-12 rounded-full bg-white border flex items-center justify-center text-brand-blue group-hover:bg-brand-blue">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none"
                      stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                      <circle cx="12" cy="12" r="10" />
                      <circle cx="12" cy="12" r="6" />
                      <circle cx="12" cy="12" r="2" />
                    </svg>
                  </div>
                  <span
                    class="text-gray-700 font-medium text-lg group-hover:text-brand-blue transition-colors">Identitas
                    visual konsisten</span>
                </div>
                <!-- Feature Item 2 -->
                <div class="flex items-center gap-5 group">
                  <div
                    class="w-12 h-12 rounded-full bg-white border flex items-center justify-center text-brand-blue group-hover:bg-brand-blue">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none"
                      stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                      <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                      <circle cx="9" cy="7" r="4" />
                      <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                      <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                  </div>
                  <span class="text-gray-700 font-medium text-lg group-hover:text-brand-blue transition-colors">Pembeda
                    dari kompetitor</span>
                </div>
                <!-- Feature Item 3 -->
                <div class="flex items-center gap-5 group">
                  <div
                    class="w-12 h-12 rounded-full bg-white border flex items-center justify-center text-brand-blue group-hover:bg-brand-blue">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none"
                      stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                      <line x1="9" y1="18" x2="15" y2="18" />
                      <line x1="10" y1="22" x2="14" y2="22" />
                      <path
                        d="M15.09 14c.18-.98.65-1.74 1.41-2.5A4.65 4.65 0 0 0 18 8 6 6 0 0 0 6 8c0 1 .23 2.23 1.5 3.5A4.61 4.61 0 0 1 8.91 14" />
                    </svg>
                  </div>
                  <span
                    class="text-gray-700 font-medium text-lg group-hover:text-brand-blue transition-colors">Profesional
                    & Kredibel</span>
                </div>
              </div>
            </div>

            <div class="reveal delay-200">
              <img src="https://picsum.photos/1200/600?grayscale" alt="Design Workspace"
                class="rounded-2xl w-full object-cover h-80 shadow-lg shadow-blue-100/50 opacity-95 border border-gray-100 transition-transform hover:scale-[1.01] duration-500" />
            </div>
          </div>
        </div>
      </section>

      <!-- Services Section (Expanded to 4 columns) -->
      <section id="services" class="scroll-mt-32">
        <div class="text-center max-w-2xl mx-auto mb-16 reveal">
          <span
            class="text-xs font-bold tracking-widest text-brand-blue uppercase bg-brand-light px-3 py-1 rounded-full border border-blue-100">
            Layanan Kami
          </span>
          <h2 class="text-3xl md:text-5xl font-bold mt-4 text-deep-tech">
            Solusi Branding
          </h2>
        </div>

        <!-- Changed to grid-cols-4 for full width feel -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
          <!-- Service 1 -->
          <div
            class="bg-white rounded-xl shadow-lg p-6 flex flex-col items-start space-y-4 hover:shadow-blue-400 hover:-translate-y-2 transition-all duration-300 border border-gray-100 h-full hover:border-blue-300">
            <div class="w-14 h-14 bg-brand-light rounded-lg flex items-center justify-center mb-6">
              <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 19l7-7 3 3-7 7-3-3z" />
                <path d="M18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z" />
                <path d="M2 2l7.586 7.586" />
                <circle cx="11" cy="11" r="2" />
              </svg>
            </div>
            <h3 class="text-xl font-bold mb-3 text-deep-tech group-hover:text-brand-blue transition-colors">Brand
              Identity</h3>
            <p class="text-gray-500 text-sm mb-6 leading-relaxed border-b border-gray-100 pb-4 flex-grow">
              Menciptakan identitas visual yang kuat dan relevan dengan karakter bisnis.
            </p>
            <ul class="space-y-3 text-sm text-gray-600">
              <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-blue-300 rounded-full"></span> Logo utama
                & variasi</li>
              <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-blue-300 rounded-full"></span> Tagline
                positioning</li>
              <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-blue-300 rounded-full"></span> Color
                palette</li>
            </ul>
          </div>

          <!-- Service 2 -->
          <div
            class="bg-white rounded-xl shadow-lg p-6 flex flex-col items-start space-y-4 hover:shadow-blue-400 hover:-translate-y-2 transition-all duration-300 border border-gray-100 h-full hover:border-blue-300">
            <div
              class="w-14 h-14 bg-brand-light rounded-lg flex items-center justify-center mb-6 text-brand-blue group-hover:bg-brand-blue group-hover:text-white transition-colors duration-300">
              <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="5" y="2" width="14" height="20" rx="2" ry="2" />
                <line x1="12" y1="18" x2="12.01" y2="18" />
              </svg>
            </div>
            <h3 class="text-xl font-bold mb-3 text-deep-tech group-hover:text-brand-blue transition-colors">Digital
              Design</h3>
            <p class="text-gray-500 text-sm mb-6 leading-relaxed border-b border-gray-100 pb-4 flex-grow">
              Desain konten yang menarik dan konsisten untuk kebutuhan online.
            </p>
            <ul class="space-y-3 text-sm text-gray-600">
              <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-blue-300 rounded-full"></span> Social
                Media Feed</li>
              <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-blue-300 rounded-full"></span> Banner &
                Hero</li>
              <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-blue-300 rounded-full"></span> Social Kit
              </li>
            </ul>
          </div>

          <!-- Service 3 -->
          <div
            class="bg-white rounded-xl shadow-lg p-6 flex flex-col items-start space-y-4 hover:shadow-blue-400 hover:-translate-y-2 transition-all duration-300 border border-gray-100 h-full hover:border-blue-300">
            <div
              class="w-14 h-14 bg-brand-light rounded-lg flex items-center justify-center mb-6 text-brand-blue group-hover:bg-brand-blue group-hover:text-white transition-colors duration-300">
              <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z" />
              </svg>
            </div>
            <h3 class="text-xl font-bold mb-3 text-deep-tech group-hover:text-brand-blue transition-colors">Marketing
              Kit</h3>
            <p class="text-gray-500 text-sm mb-6 leading-relaxed border-b border-gray-100 pb-4 flex-grow">
              Mendukung kebutuhan komunikasi brand baik offline maupun online.
            </p>
            <ul class="space-y-3 text-sm text-gray-600">
              <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-blue-300 rounded-full"></span> Company
                Profile</li>
              <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-blue-300 rounded-full"></span> Kartu Nama
              </li>
              <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-blue-300 rounded-full"></span> Brosur
                Fisik</li>
            </ul>
          </div>

          <!-- Service 4 -->
          <div
            class="bg-white rounded-xl shadow-lg p-6 flex flex-col items-start space-y-4 hover:shadow-blue-400 hover:-translate-y-2 transition-all duration-300 border border-gray-100 h-full hover:border-blue-300">
            <div
              class="w-14 h-14 bg-brand-light rounded-lg flex items-center justify-center mb-6 text-brand-blue group-hover:bg-brand-blue group-hover:text-white transition-colors duration-300">
              <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z" />
                <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z" />
              </svg>
            </div>
            <h3 class="text-xl font-bold mb-3 text-deep-tech group-hover:text-brand-blue transition-colors">Brand Manual
            </h3>
            <p class="text-gray-500 text-sm mb-6 leading-relaxed border-b border-gray-100 pb-4 flex-grow">
              Buku panduan aturan penggunaan identitas agar brand tetap konsisten.
            </p>
            <ul class="space-y-3 text-sm text-gray-600">
              <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-blue-300 rounded-full"></span> Filosofi &
                Personality</li>
              <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-blue-300 rounded-full"></span> Aturan Logo
              </li>
              <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-blue-300 rounded-full"></span> Warna &
                Font</li>
            </ul>
          </div>
        </div>
      </section>

      <!-- Process Section -->
      <section id="process" class="py-12 scroll-mt-32">
        <div
          class="bg-blue-50/50 rounded-3xl p-8 md:p-16 lg:p-20 border border-blue-100 relative overflow-hidden reveal">
          <!-- Decorative Blob -->
          <div
            class="absolute top-0 right-0 w-[800px] h-[800px] bg-blue-100 rounded-full blur-3xl opacity-60 -translate-y-1/2 translate-x-1/3 pointer-events-none">
          </div>

          <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 relative z-10">
            <div class="flex flex-col justify-center">
              <h2 class="text-3xl md:text-5xl font-bold mb-8 text-deep-tech">
                Pendekatan & <br />
                <span class="text-brand-blue">Proses Kerja</span>
              </h2>
              <p class="text-gray-600 text-xl mb-10 leading-relaxed max-w-lg">
                Kami tidak hanya mendesain gambar yang bagus, tapi menciptakan solusi visual yang memecahkan masalah
                bisnis. Proses kami terstruktur untuk memastikan hasil yang relevan.
              </p>
              <img src="https://picsum.photos/800/800?grayscale&blur=1" alt="Brainstorming"
                class="rounded-2xl shadow-xl border-4 border-white w-full max-w-md hover:rotate-1 transition-transform" />
            </div>

            <div class="lg:pl-8 pt-4">
              <div class="space-y-0">
                <!-- Step 1 -->
                <div class="relative flex gap-8 pb-16">
                  <div class="absolute left-[26px] top-12 bottom-0 w-px bg-blue-200"></div>
                  <div class="flex-shrink-0">
                    <div
                      class="w-14 h-14 rounded-full bg-white border border-blue-200 flex items-center justify-center text-brand-blue shadow-md shadow-blue-50 relative z-10">
                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8" />
                        <line x1="21" y1="21" x2="16.65" y2="16.65" />
                      </svg>
                    </div>
                  </div>
                  <div class="pt-2">
                    <span class="text-xs font-bold text-brand-blue uppercase tracking-wider mb-2 block">Langkah
                      01</span>
                    <h3 class="text-2xl font-bold text-deep-tech mb-3">Discovery & Briefing</h3>
                    <p class="text-gray-600 text-lg">Memahami bisnis, target audiens, dan positioning. Menggali karakter
                      dan personality brand.</p>
                  </div>
                </div>

                <!-- Step 2 -->
                <div class="relative flex gap-8 pb-16">
                  <div class="absolute left-[26px] top-12 bottom-0 w-px bg-blue-200"></div>
                  <div class="flex-shrink-0">
                    <div
                      class="w-14 h-14 rounded-full bg-white border border-blue-200 flex items-center justify-center text-brand-blue shadow-md shadow-blue-50 relative z-10">
                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="13.5" cy="6.5" r=".5" />
                        <circle cx="17.5" cy="10.5" r=".5" />
                        <circle cx="8.5" cy="7.5" r=".5" />
                        <circle cx="6.5" cy="12.5" r=".5" />
                        <path
                          d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.926 0 1.648-.746 1.648-1.688 0-.437-.18-.835-.437-1.125-.29-.289-.438-.652-.438-1.125a1.64 1.64 0 0 1 1.668-1.668h1.996c3.051 0 5.555-2.503 5.555-5.554C21.965 6.012 17.461 2 12 2z" />
                      </svg>
                    </div>
                  </div>
                  <div class="pt-2">
                    <span class="text-xs font-bold text-brand-blue uppercase tracking-wider mb-2 block">Langkah
                      02</span>
                    <h3 class="text-2xl font-bold text-deep-tech mb-3">Visual Research</h3>
                    <p class="text-gray-600 text-lg">Melakukan riset kompetitor dan referensi visual, serta menyusun
                      moodboard arah desain.</p>
                  </div>
                </div>

                <!-- Step 3 -->
                <div class="relative flex gap-8 pb-16">
                  <div class="absolute left-[26px] top-12 bottom-0 w-px bg-blue-200"></div>
                  <div class="flex-shrink-0">
                    <div
                      class="w-14 h-14 rounded-full bg-white border border-blue-200 flex items-center justify-center text-brand-blue shadow-md shadow-blue-50 relative z-10">
                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2" />
                      </svg>
                    </div>
                  </div>
                  <div class="pt-2">
                    <span class="text-xs font-bold text-brand-blue uppercase tracking-wider mb-2 block">Langkah
                      03</span>
                    <h3 class="text-2xl font-bold text-deep-tech mb-3">Concept & Development</h3>
                    <p class="text-gray-600 text-lg">Membuat opsi konsep logo dan identitas visual dengan filosofi
                      bentuk, warna, dan makna.</p>
                  </div>
                </div>

                <!-- Step 4 -->
                <div class="relative flex gap-8">
                  <div class="flex-shrink-0">
                    <div
                      class="w-14 h-14 rounded-full bg-white border border-blue-200 flex items-center justify-center text-brand-blue shadow-md shadow-blue-50 relative z-10">
                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                        <polyline points="22 4 12 14.01 9 11.01" />
                      </svg>
                    </div>
                  </div>
                  <div class="pt-2">
                    <span class="text-xs font-bold text-brand-blue uppercase tracking-wider mb-2 block">Langkah
                      04</span>
                    <h3 class="text-2xl font-bold text-deep-tech mb-3">Handover & Guidelines</h3>
                    <p class="text-gray-600 text-lg">Finalisasi desain, penyerahan file master (AI, PDF, PNG), dan
                      pembuatan buku panduan brand.</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Importance Section -->
      <section id="importance" class="scroll-mt-32 pb-20">
        <div class="mb-12 border-l-4 border-brand-blue pl-6 py-2 reveal">
          <h2 class="text-3xl md:text-5xl font-bold text-deep-tech">
            Kenapa Branding Penting?
          </h2>
          <p class="text-gray-500 mt-4 text-xl">
            Investasi visual untuk masa depan digital identity Anda.
          </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
          <!-- Card 1 -->
          <div
            class="bg-white rounded-xl shadow-lg p-6 flex flex-col items-start space-y-4 hover:shadow-blue-400 hover:-translate-y-2 transition-all duration-300 border border-gray-100 h-full hover:border-blue-300">
            <div
              class="p-4 bg-blue-50 rounded-xl text-brand-blue group-hover:bg-brand-blue group-hover:text-white transition-colors">
              <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                <circle cx="12" cy="12" r="3" />
              </svg>
            </div>
            <div>
              <h4 class="text-xl font-bold text-deep-tech group-hover:text-brand-blue mb-3">First Impression</h4>
              <p class="text-gray-600 leading-relaxed">Orang menilai profesionalitas bisnis dari tampilan visual dalam
                hitungan detik.</p>
            </div>
          </div>

          <!-- Card 2 -->
          <div
            class="bg-white rounded-xl shadow-lg p-6 flex flex-col items-start space-y-4 hover:shadow-blue-400 hover:-translate-y-2 transition-all duration-300 border border-gray-100 h-full hover:border-blue-300">
            <div
              class="p-4 bg-blue-50 rounded-xl text-brand-blue group-hover:bg-brand-blue group-hover:text-white transition-colors">
              <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                <path d="m9 12 2 2 4-4" />
              </svg>
            </div>
            <div>
              <h4 class="text-xl font-bold text-deep-tech group-hover:text-brand-blue mb-3">Trust & Credibility</h4>
              <p class="text-gray-600 leading-relaxed">Brand yang rapi dan tertata lebih mudah mendapatkan kepercayaan
                konsumen baru.</p>
            </div>
          </div>

          <!-- Card 3 -->
          <div
            class="bg-white rounded-xl shadow-lg p-6 flex flex-col items-start space-y-4 hover:shadow-blue-400 hover:-translate-y-2 transition-all duration-300 border border-gray-100 h-full hover:border-blue-300">
            <div
              class="p-4 bg-blue-50 rounded-xl text-brand-blue group-hover:bg-brand-blue group-hover:text-white transition-colors">
              <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polygon points="12 2 2 7 12 12 22 7 12 2" />
                <polyline points="2 17 12 22 22 17" />
                <polyline points="2 12 12 17 22 12" />
              </svg>
            </div>
            <div>
              <h4 class="text-xl font-bold text-deep-tech group-hover:text-brand-blue mb-3">Consistency</h4>
              <p class="text-gray-600 leading-relaxed">Identitas visual yang konsisten membuat brand mudah dikenali di
                berbagai platform.</p>
            </div>
          </div>

          <!-- Card 4 -->
          <div
            class="bg-white rounded-xl shadow-lg p-6 flex flex-col items-start space-y-4 hover:shadow-blue-400 hover:-translate-y-2 transition-all duration-300 border border-gray-100 h-full hover:border-blue-300">
            <div
              class="p-4 bg-blue-50 rounded-xl text-brand-blue group-hover:bg-brand-blue group-hover:text-white transition-colors">
              <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="23 6 13.5 15.5 8.5 10.5 1 18" />
                <polyline points="17 6 23 6 23 12" />
              </svg>
            </div>
            <div>
              <h4 class="text-xl font-bold text-deep-tech group-hover:text-brand-blue mb-3">Support Growth</h4>
              <p class="text-gray-600 leading-relaxed">Visual brand yang matang siap mendukung ekspansi bisnis dan
                kampanye iklan.</p>
            </div>
          </div>
        </div>
      </section>

    </div>
  </main>
 
  <!-- footer part start-->
    <footer class="footer-area">
     <?php include 'footer.php'; ?>
    </footer>
    <!-- footer part end-->

  <!-- Scripts for Interactions -->
  <script>
    // 1. Navbar Scroll Effect
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
      if (window.scrollY > 50) {
        navbar.classList.add('nav-scrolled');
      } else {
        navbar.classList.remove('nav-scrolled');
      }
    });

    // 2. Mobile Menu Toggle
    const btn = document.getElementById('mobile-menu-btn');
    const menu = document.getElementById('mobile-menu');
    const links = document.querySelectorAll('.mobile-link');

    btn.addEventListener('click', () => {
      menu.classList.toggle('hidden');
    });

    links.forEach(link => {
      link.addEventListener('click', () => {
        menu.classList.add('hidden');
      });
    });

    // 3. Reveal Animations on Scroll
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

?>