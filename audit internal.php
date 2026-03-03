<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Kavari — Consultant Cyber Security, SOC, Red Teaming</title>
  <meta name="description"
    content="Kavari delivers end-to-end cybersecurity: SOC, red teaming, penetration testing, threat intelligence, managed security, and comprehensive asset labeling for CCTV, laptops, racks and network room devices.">
  <meta name="keywords"
    content="cyber security, SOC, red team, penetration testing, vulnerability assessment, asset labeling, CCTV labels, laptop labels, rack labels, network room, ISO 27001, NIST, OT Security">
  <link rel="canonical" href="https://www.kavari.example/">
  <link rel="stylesheet" href="style/style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Lato:wght@400;700&display=swap"
    rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>

  <!-- Schema (organization) -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "Organization",
    "name": "Kavari",
    "url": "https://www.kavari.example/",
    "logo": "https://www.kavari.example/assets/logo.png",
    "sameAs": [
      "https://www.linkedin.com/company/kavari",
      "https://twitter.com/kavari"
    ],
    "description": "Kavari provides comprehensive cybersecurity services including SOC, Red Teaming, Threat Intelligence, Incident Response, and endpoint security for infrastructure and devices."
  }
  </script>

  <!-- Tailwind CDN -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- Custom styles (animations & small adjustments) -->
  <style>
    .roadmap-step {
      opacity: 0;
      transform: translateY(20px);
      transition: all .6s ease;
    }

    .roadmap-step.in-view {
      opacity: 1;
      transform: translateY(0);
    }

    /* base subtle background used on hero */
    .network-bg {
      background: radial-gradient(closest-side, rgba(99, 102, 241, 0.06), transparent 38%);
    }

    /* Reveal on scroll */
    .reveal {
      opacity: 0;
      transform: translateY(18px);
      transition: all .7s cubic-bezier(.2, .9, .2, 1);
    }

    .reveal.in-view {
      opacity: 1;
      transform: translateY(0);
    }

    /* small zoom for cards */
    .card-hover {
      transform: translateY(0);
      transition: transform .28s ease, box-shadow .28s ease;
    }

    .card-hover:hover {
      transform: translateY(-8px);
      box-shadow: 0 18px 40px rgba(13, 26, 58, .12);
    }

    /* ISO roadmap connectors */
    .iso-line {
      height: 6px;
      background: linear-gradient(90deg, rgba(99, 102, 241, 0.25), rgba(99, 102, 241, 0.8));
      border-radius: 999px;
      transition: transform .6s ease;
    }

    .iso-step {
      transform: translateY(24px);
      opacity: 0;
      transition: all .6s cubic-bezier(.2, .9, .2, 1);
    }

    .iso-step.in-view {
      transform: translateY(0);
      opacity: 1;
    }

    /* article carousel buttons */
    .carousel-btn {
      width: 48px;
      height: 48px;
      border-radius: 9999px;
      display: grid;
      place-items: center;
      box-shadow: 0 6px 18px rgba(13, 26, 58, .12);
    }

    /* responsive video background small fix */
    .hero-video {
      max-height: 420px;
      object-fit: cover;
      border-radius: 14px;
    }

    /* subtle accent */
    .accent {
      color: #4f46e5;
    }

    /* indigo-600 */
    .accent-bg {
      background: linear-gradient(90deg, rgba(79, 70, 229, 0.06), rgba(99, 102, 241, 0.02));
    }

    /* small accessibility focus */
    a:focus,
    button:focus {
      outline: 3px solid rgba(79, 70, 229, 0.18);
      outline-offset: 2px;
    }

    @media (max-width: 768px) {
      .hero-video {
        max-height: 280px;
      }

      .carousel-btn {
        width: 40px;
        height: 40px;
      }
    }
  </style>
</head>

<body class="font-sans antialiased text-gray-800 bg-gray-50">

 <!-- header bagian -->
   <header class="main_menu">
     <?php include 'header.php'; ?>
    </header>
<!-- header finish -->

  <body class="bg-white text-slate-800 antialiased">
    <div class="min-h-screen">
      <header class="bg-gradient-to-r from-blue-600 to-blue-800 text-white p-6 sm:p-10">
        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight mb-3">
          Audit Internal: Kunci Kepatuhan dan Efektivitas Sistem Keamanan Informasi
        </h1>
        <p class="text-lg text-blue-100 max-w-3xl">
          Audit internal merupakan elemen krusial dalam menjaga efektivitas Sistem Manajemen Keamanan Informasi (SMKI).
          Melalui proses audit yang terstruktur, organisasi dapat memastikan kepatuhan dan mendorong perbaikan
          berkelanjutan.
        </p>
      </header>
      <div class="p-6 sm:p-10 space-y-10">
        <!-- Tujuan Audit Internal Section -->
        <section class="border-b border-slate-200 last:border-b-0 pb-10 last:pb-0">
          <div class="flex items-center space-x-3 mb-5">
            <div class="text-blue-600">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6">
                <path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z"></path>
                <path d="M12 8v8"></path>
                <path d="m8.5 14 7-4"></path>
              </svg>

            </div>
            <h2 class="text-2xl font-bold text-slate-900">Tujuan Audit Internal</h2>
          </div>
          <div class="text-base text-slate-700 leading-relaxed">
            <p class="mb-4 text-slate-600">
              Pelaksanaan audit internal memiliki sejumlah tujuan utama yang saling berkaitan, yaitu:
            </p>
            <ul class="space-y-3 list-none p-0">
              <li class="flex items-start">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                  stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"
                  class="h-5 w-5 text-blue-500 mr-3 mt-1 flex-shrink-0">
                  <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
                <div>
                  <strong class="font-semibold text-slate-800">Menilai Kepatuhan:</strong> Memastikan bahwa seluruh
                  kebijakan, prosedur, dan aktivitas keamanan informasi telah sesuai dengan persyaratan ISO/IEC 27001
                  serta kebijakan internal organisasi.
                </div>
              </li>
              <li class="flex items-start">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                  stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"
                  class="h-5 w-5 text-blue-500 mr-3 mt-1 flex-shrink-0">
                  <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
                <div>
                  <strong class="font-semibold text-slate-800">Menilai Efektivitas:</strong> Mengukur sejauh mana
                  kontrol keamanan yang diterapkan benar-benar bekerja sesuai fungsinya dalam melindungi aset informasi.
                </div>
              </li>
              <li class="flex items-start">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                  stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"
                  class="h-5 w-5 text-blue-500 mr-3 mt-1 flex-shrink-0">
                  <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
                <div>
                  <strong class="font-semibold text-slate-800">Mendorong Perbaikan Berkelanjutan:</strong>
                  Mengidentifikasi peluang perbaikan (Opportunity for Improvement) untuk memperkuat sistem keamanan dan
                  efisiensi operasional.
                </div>
              </li>
              <li class="flex items-start">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                  stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"
                  class="h-5 w-5 text-blue-500 mr-3 mt-1 flex-shrink-0">
                  <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
                <div>
                  <strong class="font-semibold text-slate-800">Mempersiapkan Audit Eksternal:</strong> Berfungsi sebagai
                  evaluasi awal sebelum proses audit eksternal oleh lembaga sertifikasi, memastikan kesiapan dan
                  kepatuhan organisasi.
                </div>
              </li>
            </ul>
          </div>
        </section>

        <!-- Prinsip Audit Internal Section -->
        <section class="border-b border-slate-200 last:border-b-0 pb-10 last:pb-0">
          <div class="flex items-center space-x-3 mb-5">
            <div class="text-blue-600">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                </path>
              </svg>
            </div>
            <h2 class="text-2xl font-bold text-slate-900">Prinsip Audit Internal</h2>
          </div>
          <div class="text-base text-slate-700 leading-relaxed">
            <p class="mb-6 text-slate-600">
              Agar hasil audit objektif dan kredibel, pelaksanaannya harus berlandaskan prinsip-prinsip berikut:
            </p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div class="bg-blue-50/50 border border-blue-200 rounded-lg p-4">
                <h4 class="font-bold text-blue-800">Integritas dan Objektivitas</h4>
                <p class="text-sm text-slate-600 mt-1">Auditor bersikap jujur, profesional, dan tidak memihak.</p>
              </div>
              <div class="bg-blue-50/50 border border-blue-200 rounded-lg p-4">
                <h4 class="font-bold text-blue-800">Pendekatan Berbasis Bukti</h4>
                <p class="text-sm text-slate-600 mt-1">Setiap temuan didukung oleh bukti objektif, bukan asumsi.</p>
              </div>
              <div class="bg-blue-50/50 border border-blue-200 rounded-lg p-4">
                <h4 class="font-bold text-blue-800">Independensi</h4>
                <p class="text-sm text-slate-600 mt-1">Auditor tidak mengaudit area yang menjadi tanggung jawab
                  pribadinya.</p>
              </div>
              <div class="bg-blue-50/50 border border-blue-200 rounded-lg p-4">
                <h4 class="font-bold text-blue-800">Profesionalitas dan Konsistensi</h4>
                <p class="text-sm text-slate-600 mt-1">Audit dilakukan secara sistematis dan mengikuti standar audit ISO
                  19011.</p>
              </div>
            </div>
          </div>
        </section>

        <!-- Tahapan Proses Audit Internal Section -->
        <section class="border-b border-slate-200 last:border-b-0 pb-10 last:pb-0">
          <div class="flex items-center space-x-3 mb-5">
            <div class="text-blue-600">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01">
                </path>
              </svg>
            </div>
            <h2 class="text-2xl font-bold text-slate-900">Tahapan Proses Audit Internal</h2>
          </div>
          <div class="text-base text-slate-700 leading-relaxed">
            <p class="mb-6 text-slate-600">Proses audit internal biasanya dilaksanakan secara berkala dan mencakup
              beberapa tahapan utama berikut:</p>
            <ol class="space-y-4 list-decimal list-inside text-slate-700">
              <li><strong class="font-semibold text-slate-900">Perencanaan Audit:</strong> Menentukan tujuan, ruang
                lingkup, jadwal, serta menetapkan tim auditor yang kompeten.</li>
              <li><strong class="font-semibold text-slate-900">Persiapan Dokumen:</strong> Meninjau dokumen pendukung
                seperti kebijakan ISMS, hasil audit sebelumnya, dan catatan implementasi.</li>
              <li><strong class="font-semibold text-slate-900">Pelaksanaan Audit (On-Site/Remote):</strong> Melakukan
                wawancara, observasi, serta pemeriksaan bukti untuk menilai kesesuaian implementasi.</li>
              <li><strong class="font-semibold text-slate-900">Pelaporan Hasil Audit:</strong> Menyusun laporan yang
                berisi temuan, tingkat ketidaksesuaian (nonconformity), dan rekomendasi perbaikan.</li>
              <li><strong class="font-semibold text-slate-900">Tindak Lanjut (Follow-Up):</strong> Memastikan tindakan
                korektif telah diimplementasikan dan diverifikasi secara efektif.</li>
            </ol>
          </div>
        </section>

        <!-- Kategori Temuan Audit Section -->
        <section class="border-b border-slate-200 last:border-b-0 pb-10 last:pb-0">
          <div class="flex items-center space-x-3 mb-5">
            <div class="text-blue-600">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z">
                </path>
              </svg>
            </div>
            <h2 class="text-2xl font-bold text-slate-900">Kategori Temuan Audit</h2>
          </div>
          <div class="text-base text-slate-700 leading-relaxed">
            <p class="mb-6 text-slate-600">Audit internal dapat menghasilkan beberapa jenis temuan yang membantu
              organisasi memahami tingkat kepatuhan dan efektivitas ISMS-nya:</p>
            <div class="overflow-x-auto rounded-lg border border-slate-200">
              <table class="w-full text-left text-sm">
                <thead class="bg-slate-100 text-slate-600 uppercase tracking-wider">
                  <tr>
                    <th scope="col" class="p-4 font-semibold">Kategori Temuan</th>
                    <th scope="col" class="p-4 font-semibold">Deskripsi</th>
                  </tr>
                </thead>
                <tbody class="bg-white">
                  <tr
                    class="border-b border-slate-200 last:border-b-0 hover:bg-blue-50/50 transition-colors duration-150">
                    <td class="p-4 font-medium text-slate-900 align-top">
                      <span class="px-2 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800">Major
                        Nonconformity</span>
                    </td>
                    <td class="p-4 text-slate-600 align-top">Ketidaksesuaian signifikan yang berpotensi mengganggu
                      efektivitas sistem manajemen.</td>
                  </tr>
                  <tr
                    class="border-b border-slate-200 last:border-b-0 hover:bg-blue-50/50 transition-colors duration-150">
                    <td class="p-4 font-medium text-slate-900 align-top">
                      <span class="px-2 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">Minor
                        Nonconformity</span>
                    </td>
                    <td class="p-4 text-slate-600 align-top">Ketidaksesuaian kecil yang tidak langsung berdampak besar
                      namun perlu diperbaiki.</td>
                  </tr>
                  <tr
                    class="border-b border-slate-200 last:border-b-0 hover:bg-blue-50/50 transition-colors duration-150">
                    <td class="p-4 font-medium text-slate-900 align-top">
                      <span
                        class="px-2 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">Observation</span>
                    </td>
                    <td class="p-4 text-slate-600 align-top">Temuan yang tidak melanggar, namun berpotensi menjadi
                      masalah di masa depan.</td>
                  </tr>
                  <tr
                    class="border-b border-slate-200 last:border-b-0 hover:bg-blue-50/50 transition-colors duration-150">
                    <td class="p-4 font-medium text-slate-900 align-top">
                      <span class="px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">Opportunity
                        for Improvement (OFI)</span>
                    </td>
                    <td class="p-4 text-slate-600 align-top">Rekomendasi untuk meningkatkan efektivitas dan efisiensi
                      sistem.</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </section>

        <!-- Peran Strategis Audit Internal Section -->
        <section class="border-b border-slate-200 last:border-b-0 pb-10 last:pb-0">
          <div class="flex items-center space-x-3 mb-5">
            <div class="text-blue-600">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                </path>
              </svg>
            </div>
            <h2 class="text-2xl font-bold text-slate-900">Peran Strategis Audit Internal</h2>
          </div>
          <div class="text-base text-slate-700 leading-relaxed">
            <p class="mb-6 text-slate-600">Audit internal berfungsi lebih dari sekadar alat verifikasi — ia menjadi
              mekanisme pengendalian strategis yang memastikan sistem keamanan informasi berjalan optimal. Melalui
              pelaksanaan audit yang konsisten, organisasi dapat:</p>
            <div class="space-y-4">
              <div class="flex items-start">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-500 mr-4 flex-shrink-0" fill="none"
                  viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                  <path stroke-linecap="round" stroke-linejoin="round"
                    d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 012-2h2a2 2 0 012 2v1m-6 0h6">
                  </path>
                </svg>
                <p>Menjaga kepatuhan berkelanjutan terhadap standar ISO/IEC 27001.</p>
              </div>
              <div class="flex items-start">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-500 mr-4 flex-shrink-0" fill="none"
                  viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                  <path stroke-linecap="round" stroke-linejoin="round"
                    d="M8 16l2.879-2.879m0 0a3 3 0 104.243-4.242 3 3 0 00-4.243 4.242zM21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                  </path>
                </svg>
                <p>Memastikan risiko keamanan informasi teridentifikasi dan terkendali.</p>
              </div>
              <div class="flex items-start">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-500 mr-4 flex-shrink-0" fill="none"
                  viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                </svg>
                <p>Meningkatkan kesadaran keamanan di seluruh tingkatan organisasi.</p>
              </div>
            </div>
            <div class="mt-6 p-4 bg-blue-50 border-l-4 border-blue-500 text-blue-800 rounded-r-lg">
              <p class="font-semibold">Mendorong budaya transparansi dan perbaikan berkelanjutan.</p>
            </div>
          </div>
        </section>
      </div>
     
      <!-- footer part start-->
    <footer class="footer-area">
     <?php include 'footer.php'; ?>
    </footer>
    <!-- footer part end-->

    </div>
  </body>

</html>