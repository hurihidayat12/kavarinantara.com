<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Awareness & Training Programs</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="canonical" href="https://www.kavari.example/">
  <style>
    /* Custom scrollbar for a modern look */
    /* Hero Section */
    /* Hero Section */
    .hero {
      position: relative;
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
      background-image: url('assets/ft1.jpg');
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
      transform: scale(1.1);
    }



    .hero .gradient-overlay {
      position: absolute;
      inset: 0;
      background-image: radial-gradient(circle, transparent, rgba(0, 153, 255, 0.8));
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
      color: var(--brand-blue-50);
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

  <!-- MAIN CONTENT -->
  <main>
    <section class="hero">
      <div class="bg-overlay"></div>
      <div class="color-overlay"></div>
      <div class="gradient-overlay"></div>
      <div class="container hero-content text-center text-white px-4">
        <h1>Awareness & Training Programs</h1>
        <p>Empower your team with cybersecurity awareness — from phishing simulations to best-practice workshops.</p>
      </div>
    </section>
    <!-- Why Important Section -->
    <section id="why" class="py-16 sm:py-20 bg-slate-50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
          <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">Mengapa Kesadaran Keamanan Siber
            Itu Penting?</h1>
          <p class="mt-4 max-w-2xl mx-auto text-lg text-slate-600">Membangun fondasi keamanan yang kuat dari dalam.</p>
        </div>
        <div class="grid md:grid-cols-3 gap-8">
          <div
            class="bg-white rounded-xl shadow-lg p-6 flex flex-col items-start space-y-4 hover:shadow-blue-400 hover:-translate-y-2 transition-all duration-300 border border-gray-100 h-full hover:border-blue-300">
            <div class="bg-blue-100 text-blue-600 rounded-xl w-14 h-14 flex items-center justify-center mb-6">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-8 w-8" fill="none"
                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                aria-hidden="true">
                <circle cx="7.5" cy="9" r="3" />
                <circle cx="16.5" cy="9" r="3" />
                <path d="M2.5 20c0-3.3 2.7-6 6-6s6 2.7 6 6" />
                <path d="M9.5 20c0-3.3 2.7-6 6-6s6 2.7 6 6" />
              </svg>
            </div>
            <h3 class="text-xl font-bold text-slate-900 mb-3">Manusia Adalah Perimeter Pertama</h3>
            <p class="text-slate-600">80% insiden bermula dari kelalaian pengguna. Pelatihan yang efektif mengurangi
              risiko ini secara nyata dan terukur.</p>
          </div>
          <div
            class="bg-white rounded-xl shadow-lg p-6 flex flex-col items-start space-y-4 hover:shadow-blue-400 hover:-translate-y-2 transition-all duration-300 border border-gray-100 h-full hover:border-blue-300">
            <div class="bg-blue-100 text-blue-600 rounded-xl w-14 h-14 flex items-center justify-center mb-6">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <h3 class="text-xl font-bold text-slate-900 mb-3">Kepatuhan & Audit-Ready</h3>
            <p class="text-slate-600">Program kami mendukung pemenuhan standar ISO/IEC 27001 (A.6.3, A.8.16) dan
              regulasi penting lainnya.</p>
          </div>
          <div
            class="bg-white rounded-xl shadow-lg p-6 flex flex-col items-start space-y-4 hover:shadow-blue-400 hover:-translate-y-2 transition-all duration-300 border border-gray-100 h-full hover:border-blue-300">
            <div class="bg-blue-100 text-blue-600 rounded-xl w-14 h-14 flex items-center justify-center mb-6">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
              </svg>
            </div>
            <h3 class="text-xl font-bold text-slate-900 mb-3">Budaya Aman Berkelanjutan</h3>
            <p class="text-slate-600">Mengubah kesadaran keamanan dari 'sekali training' menjadi kebiasaan harian yang
              tertanam dalam budaya kerja.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Key Values Section -->
    <section id="values" class="py-16 sm:py-20 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
          <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">Nilai Utama Program</h2>
          <p class="mt-4 max-w-2xl mx-auto text-lg text-slate-600">Pendekatan komprehensif untuk hasil yang terukur.</p>
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
          <!-- Card 1 -->
          <div
            class="bg-white rounded-xl shadow-lg p-6 flex flex-col items-start space-y-4 hover:shadow-blue-400 hover:-translate-y-2 transition-all duration-300 border border-gray-100 h-full hover:border-blue-300">
            <div class="bg-blue-100 text-blue-600 rounded-xl w-14 h-14 flex items-center justify-center mb-6"><svg
                xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M15.042 21.672L13.684 16.6m0 0l-2.51 2.225.569-9.47 5.227 7.917-3.286-.672zm-7.518-.267A8.25 8.25 0 1120.25 10.5M8.288 14.212A5.25 5.25 0 1117.25 10.5" />
              </svg></div>
            <h3 class="text-xl font-bold text-slate-900 mb-3">Phishing Simulations</h3>
            <p class="text-slate-600">Kampanye terarah (internal domain) tanpa menangkap kredensial; ukur click rate &
              report rate.</p>
          </div>
          <!-- Card 2 -->
          <div
            class="bg-white rounded-xl shadow-lg p-6 flex flex-col items-start space-y-4 hover:shadow-blue-400 hover:-translate-y-2 transition-all duration-300 border border-gray-100 h-full hover:border-blue-300">
            <div class="bg-blue-100 text-blue-600 rounded-xl w-14 h-14 flex items-center justify-center mb-6">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-8 w-8" fill="none"
                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                aria-hidden="true">
                <circle cx="12" cy="12" r="9" />
                <circle cx="12" cy="12" r="5" />
                <path d="M12 3v2M21 12h-2M12 21v-2M5 12H3" />
                <path d="M13.5 13.5l5 5-2 .5-.5 2-5-5z" />
              </svg>
            </div>

            <h3 class="text-xl font-bold text-slate-900 mb-3">Workshops &amp; Micro-Learning</h3>
            <p class="text-slate-600">
              Sesi 60–90 menit + modul 5–10 menit (video/infografik) tentang topik keamanan esensial.
            </p>
          </div>
          <!-- Card 3 -->
          <div
            class="bg-white rounded-xl shadow-lg p-6 flex flex-col items-start space-y-4 hover:shadow-blue-400 hover:-translate-y-2 transition-all duration-300 border border-gray-100 h-full hover:border-blue-300">
            <div class="bg-blue-100 text-blue-600 rounded-xl w-14 h-14 flex items-center justify-center mb-6">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-8 w-8" fill="none"
                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                aria-hidden="true">
                <path d="M3 5.5A2.5 2.5 0 0 1 5.5 3H20v16H6a3 3 0 0 0-3 3V5.5z" />
                <path d="M6 3v13.5A2.5 2.5 0 0 1 3.5 19" />
              </svg>
            </div>
            <h3 class="text-xl font-bold text-slate-900 mb-3">Role-Based Training</h3>
            <p class="text-slate-600">Materi khusus untuk high-risk roles seperti Finance, HR, IT Admin, dan Eksekutif.
            </p>
          </div>
          <!-- Card 4 -->
          <div
            class="bg-white rounded-xl shadow-lg p-6 flex flex-col items-start space-y-4 hover:shadow-blue-400 hover:-translate-y-2 transition-all duration-300 border border-gray-100 h-full hover:border-blue-300">
            <div class="bg-blue-100 text-blue-600 rounded-xl w-14 h-14 flex items-center justify-center mb-6"><svg
                xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg></div>
            <h3 class="text-xl font-bold text-slate-900 mb-3">Policy to Practice</h3>
            <p class="text-slate-600">Terjemahkan kebijakan menjadi perilaku nyata: clear desk, etika email, dan
              penggunaan AI yang aman.</p>
          </div>
          <!-- Card 5 -->
          <div
            class="bg-white rounded-xl shadow-lg p-6 flex flex-col items-start space-y-4 hover:shadow-blue-400 hover:-translate-y-2 transition-all duration-300 border border-gray-100 h-full hover:border-blue-300">
            <div class="bg-blue-100 text-blue-600 rounded-xl w-14 h-14 flex items-center justify-center mb-6"><svg
                xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
              </svg></div>
            <h3 class="text-xl font-bold text-slate-900 mb-3">Incident Response Drills</h3>
            <p class="text-slate-600">Tabletop ringan untuk melatih alur pelaporan dan respon saat terjadi insiden
              keamanan siber.</p>
          </div>
          <!-- Card 6 -->
          <div
            class="bg-white rounded-xl shadow-lg p-6 flex flex-col items-start space-y-4 hover:shadow-blue-400 hover:-translate-y-2 transition-all duration-300 border border-gray-100 h-full hover:border-blue-300">
            <div class="bg-blue-100 text-blue-600 rounded-xl w-14 h-14 flex items-center justify-center mb-6"><svg
                xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
              </svg></div>
            <h3 class="text-xl font-bold text-slate-900 mb-3">Metrics & Reporting</h3>
            <p class="text-slate-600">Dashboard KPI untuk memantau MTTD, click rate, completion rate, dan perbaikan
              berkelanjutan (CAPA).</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Core Topics Section -->
    <section id="topics" class="py-16 sm:py-20 bg-slate-50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
          <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">Topik Inti</h2>
          <p class="mt-4 max-w-2xl mx-auto text-lg text-slate-600">Materi relevan yang mencakup ancaman siber paling
            umum.</p>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
          <div class="flex items-start space-x-4 p-4">
            <div class="flex-shrink-0 text-blue-500 w-6 h-6"><svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6"
                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M15 21a6 6 0 00-9-5.197m0 0A5.995 5.995 0 0112 12.75a5.995 5.995 0 016-5.197M15 21a6 6 0 00-9-5.197" />
              </svg></div>
            <p class="text-slate-600">Social engineering & phishing (email, SMS, voice)</p>
          </div>
          <div class="flex items-start space-x-4 p-4">
            <div class="flex-shrink-0 text-blue-500 w-6 h-6"><svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6"
                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
              </svg></div>
            <p class="text-slate-600">Password, MFA, dan manajemen akses</p>
          </div>
          <div class="flex items-start space-x-4 p-4">
            <div class="flex-shrink-0 text-blue-500 w-6 h-6"><svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6"
                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg></div>
            <p class="text-slate-600">Data classification & handling (internal vs public)</p>
          </div>
          <div class="flex items-start space-x-4 p-4">
            <div class="flex-shrink-0 text-blue-500 w-6 h-6"><svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6"
                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M12 18v-5.25m0 0a6.01 6.01 0 001.5-11.36a6.01 6.01 0 00-3 0m1.5 11.36v.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg></div>
            <p class="text-slate-600">Cloud & SaaS hygiene (sharing, link permission)</p>
          </div>
          <div class="flex items-start space-x-4 p-4">
            <div class="flex-shrink-0 text-blue-500 w-6 h-6"><svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6"
                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M15.042 21.672L13.684 16.6m0 0l-2.51 2.225.569-9.47 5.227 7.917-3.286-.672zm-7.518-.267A8.25 8.25 0 1120.25 10.5M8.288 14.212A5.25 5.25 0 1117.25 10.5" />
              </svg></div>
            <p class="text-slate-600">Secure browsing & device hardening (laptop/HP)</p>
          </div>
          <div class="flex items-start space-x-4 p-4">
            <div class="flex-shrink-0 text-blue-500 w-6 h-6"><svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6"
                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
              </svg></div>
            <p class="text-slate-600">Privacy & etik penggunaan AI/automation</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Delivery Format Section -->
    <section id="delivery" class="py-16 sm:py-20 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
          <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">Format Penyampaian</h2>
          <p class="mt-4 max-w-2xl mx-auto text-lg text-slate-600">Metode fleksibel yang disesuaikan dengan kebutuhan
            tim Anda.</p>
        </div>
        <div class="grid sm:grid-cols-2 gap-8">
          <div class="p-6 bg-slate-50 rounded-xl shadow-md hover:shadow-blue-400 transition-shadow duration-300">
            <h3 class="text-xl font-bold text-slate-800 mb-2">Live Workshops (Onsite/Online)</h3>
            <p class="text-slate-600">Sesi interaktif dengan Q&A langsung untuk pemahaman mendalam.</p>
          </div>
          <div class="p-6 bg-slate-50 rounded-xl shadow-md hover:shadow-blue-400 transition-shadow duration-300">
            <h3 class="text-xl font-bold text-slate-800 mb-2">E-Learning Mandiri</h3>
            <p class="text-slate-600">Modul SCORM/HTML5, kuis cepat, dan sertifikat kelulusan yang fleksibel.</p>
          </div>
          <div class="p-6 bg-slate-50 rounded-xl shadow-md hover:shadow-blue-400 transition-shadow duration-300">
            <h3 class="text-xl font-bold text-slate-800 mb-2">Nudge Campaigns</h3>
            <p class="text-slate-600">Pengingat berkala melalui poster digital dan email tips mingguan untuk memperkuat
              materi.</p>
          </div>
          <div class="p-6 bg-slate-50 rounded-xl shadow-md hover:shadow-blue-400 transition-shadow duration-300">
            <h3 class="text-xl font-bold text-slate-800 mb-2">Simulasi Phishing Berkala</h3>
            <p class="text-slate-600">Latihan praktis bulanan atau kuartalan untuk menguji dan meningkatkan kewaspadaan
              tim.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Success Metrics Section -->
    <section id="metrics" class="py-16 sm:py-20 bg-slate-50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
          <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">Keberhasilan Diukur dengan</h2>
          <p class="mt-4 max-w-2xl mx-auto text-lg text-slate-600">Transparansi melalui metrik yang jelas dan dapat
            ditindaklanjuti.</p>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
          <div class="bg-blue-50 p-6 rounded-lg border border-blue-200 text-center">
            <p class="text-3xl font-bold text-blue-600">≤ 15%</p>
            <p class="text-sm text-slate-600 mt-1">Click Rate Phishing</p>
          </div>
          <div class="bg-blue-50 p-6 rounded-lg border border-blue-200 text-center">
            <p class="text-3xl font-bold text-blue-600">≥ 30%</p>
            <p class="text-sm text-slate-600 mt-1">Report-to-SOC Rate</p>
          </div>
          <div class="bg-blue-50 p-6 rounded-lg border border-blue-200 text-center">
            <p class="text-3xl font-bold text-blue-600">≥ 90%</p>
            <p class="text-sm text-slate-600 mt-1">Completion Rate Pelatihan</p>
          </div>
          <div class="bg-blue-50 p-6 rounded-lg border border-blue-200 text-center">
            <p class="text-3xl font-bold text-blue-600">≤ 15 menit</p>
            <p class="text-sm text-slate-600 mt-1">MTTD oleh Pengguna</p>
          </div>
          <div class="bg-blue-50 p-6 rounded-lg border border-blue-200 text-center">
            <p class="text-3xl font-bold text-blue-600">≥ 80%</p>
            <p class="text-sm text-slate-600 mt-1">CAPA Closed (30 hari)</p>
          </div>
          <div class="bg-blue-50 p-6 rounded-lg border border-blue-200 text-center">
            <p class="text-3xl font-bold text-blue-600">Hingga 70%</p>
            <p class="text-sm text-slate-600 mt-1">Pengurangan Risiko</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Benefits Section -->
    <section id="benefits" class="py-16 sm:py-20 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
          <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">Apa yang Anda Dapatkan &
            Manfaatnya</h2>
          <p class="mt-4 max-w-2xl mx-auto text-lg text-slate-600">Investasi dalam kesadaran siber adalah investasi
            dalam ketahanan bisnis.</p>
        </div>
        <div class="grid lg:grid-cols-2 gap-12 items-start">
          <div class="bg-slate-50 p-8 rounded-xl shadow-lg">
            <h3 class="text-2xl font-bold text-slate-800 mb-6">Paket Lengkap Siap Pakai</h3>
            <ul class="space-y-4">
              <li class="flex items-start"><svg xmlns="http://www.w3.org/2000/svg"
                  class="h-6 w-6 text-green-500 mr-3 mt-1 flex-shrink-0" fill="none" viewBox="0 0 24 24"
                  stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg><span class="text-slate-600">Materi training siap pakai (slide, video singkat, kuis).</span></li>
              <li class="flex items-start"><svg xmlns="http://www.w3.org/2000/svg"
                  class="h-6 w-6 text-green-500 mr-3 mt-1 flex-shrink-0" fill="none" viewBox="0 0 24 24"
                  stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg><span class="text-slate-600">Skenario phishing yang etis (internal domain, tanpa capture
                  password).</span></li>
              <li class="flex items-start"><svg xmlns="http://www.w3.org/2000/svg"
                  class="h-6 w-6 text-green-500 mr-3 mt-1 flex-shrink-0" fill="none" viewBox="0 0 24 24"
                  stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg><span class="text-slate-600">Template kebijakan ringkas & panduan perilaku.</span></li>
              <li class="flex items-start"><svg xmlns="http://www.w3.org/2000/svg"
                  class="h-6 w-6 text-green-500 mr-3 mt-1 flex-shrink-0" fill="none" viewBox="0 0 24 24"
                  stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg><span class="text-slate-600">Dashboard KPI & laporan audit-ready (trending per kuartal).</span>
              </li>
            </ul>
          </div>
          <div class="space-y-6">
            <div class="p-6 bg-slate-50 rounded-xl border-l-4 border-blue-500 shadow-md">
              <h4 class="font-bold text-xl text-slate-900">Mengurangi Risiko Serangan</h4>
              <p class="text-slate-600 mt-2">Menurunkan risiko serangan siber hingga 70% ketika karyawan memiliki
                kesadaran yang baik.</p>
            </div>
            <div class="p-6 bg-slate-50 rounded-xl border-l-4 border-blue-500 shadow-md">
              <h4 class="font-bold text-xl text-slate-900">Meningkatkan Kepatuhan</h4>
              <p class="text-slate-600 mt-2">Memastikan kepatuhan terhadap standar seperti ISO 27001, GDPR, atau NIST.
              </p>
            </div>
            <div class="p-6 bg-slate-50 rounded-xl border-l-4 border-blue-500 shadow-md">
              <h4 class="font-bold text-xl text-slate-900">Membangun Budaya Keamanan</h4>
              <p class="text-slate-600 mt-2">Menciptakan budaya proaktif di mana setiap orang merasa bertanggung jawab
                atas keamanan.</p>
            </div>
            <div class="p-6 bg-slate-50 rounded-xl border-l-4 border-blue-500 shadow-md">
              <h4 class="font-bold text-xl text-slate-900">Mempercepat Respon Insiden</h4>
              <p class="text-slate-600 mt-2">Mempercepat proses identifikasi dan penanganan insiden oleh tim Anda.</p>
            </div>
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
    const handleScroll = () => {
      if (window.scrollY > 10) {
        header.classList.add('bg-white/80', 'backdrop-blur-sm', 'shadow-md');
        header.classList.remove('bg-transparent');
      } else {
        header.classList.remove('bg-white/80', 'backdrop-blur-sm', 'shadow-md');
        header.classList.add('bg-transparent');
      }
    };
    window.addEventListener('scroll', handleScroll);

    // Set current year in footer
    document.querySelector('footer p').innerHTML = `&copy; ${new Date().getFullYear()} CyberAware. All rights reserved.`;
  </script>
</body>

</html>