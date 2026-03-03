<!php>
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

  <main>

    <!-- HERO -->
    <section id="home" class="network-bg pt-20 pb-16">
      <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-2 gap-10 items-center">
        <div class="reveal" data-reveal>
          <p class="text-sm text-indigo-600 font-medium">Enterprise Cyber Security</p>
          <h1 class="mt-4 text-4xl md:text-5xl font-extrabold leading-tight text-gray-900">
            Protect. Detect. Recover — End-to-end Security by <span class="accent">Kavari</span>
          </h1>
          <p class="mt-6 text-gray-600 max-w-xl">
            Kavari provides tailored cybersecurity services for organizations: SOC operations, penetration testing, red
            teaming,
            threat intelligence, OT security, network devices and Consultant ISO 27001.
          </p>

          <div class="mt-8 flex flex-wrap gap-3">
            <div class="mt-8 flex flex-wrap gap-3">

              <!-- WhatsApp Primary Button -->
              <a href="https://wa.me/628139880747?text=Halo%20Kavari%20Kreasi%20Nusantara,%20saya%20ingin%20konsultasi%20layanan%20cybersecurity."
                target="_blank"
                class="inline-flex items-center gap-2 bg-indigo-600 text-white px-5 py-3 rounded-md shadow hover:bg-indigo-700 transition">

                <!-- WA Icon -->
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                  <path
                    d="M20.52 3.48A11.94 11.94 0 0012.05 0C5.4 0 .02 5.38.02 12.02c0 2.12.55 4.18 1.6 6L0 24l6.15-1.6a11.96 11.96 0 005.9 1.5h.01c6.64 0 12.02-5.38 12.02-12.02 0-3.2-1.25-6.2-3.56-8.4zM12.05 21.9h-.01a9.9 9.9 0 01-5.05-1.4l-.36-.21-3.65.95.97-3.55-.23-.37a9.87 9.87 0 01-1.52-5.3c0-5.46 4.44-9.9 9.9-9.9 2.65 0 5.13 1.03 7 2.9a9.83 9.83 0 012.9 7c0 5.46-4.44 9.9-9.9 9.9zm5.44-7.4c-.3-.15-1.76-.87-2.03-.97-.27-.1-.46-.15-.66.15-.2.3-.76.97-.93 1.17-.17.2-.34.22-.63.07-.3-.15-1.25-.46-2.38-1.46-.88-.78-1.48-1.74-1.65-2.03-.17-.3-.02-.46.13-.61.13-.13.3-.34.44-.5.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.66-1.6-.9-2.2-.24-.58-.48-.5-.66-.51h-.56c-.2 0-.52.07-.8.37-.27.3-1.05 1.02-1.05 2.48 0 1.46 1.07 2.88 1.22 3.08.15.2 2.1 3.2 5.1 4.48.71.31 1.26.5 1.7.64.71.23 1.35.2 1.86.12.57-.09 1.76-.72 2.01-1.42.25-.7.25-1.3.17-1.42-.08-.12-.27-.2-.57-.35z" />
                </svg>

                Chat WhatsApp
              </a>

              <!-- Optional Secondary Button -->
              <a href="https://wa.me/628139880747?text=Halo,%20saya%20ingin%20bertanya%20tentang%20layanan%20Anda."
                target="_blank"
                class="inline-flex items-center gap-2 border border-indigo-600 text-indigo-600 px-5 py-3 rounded-md hover:bg-indigo-50 transition">
                Free Consultation
              </a>

            </div>
          </div>

          <ul class="mt-8 flex gap-6 text-sm text-gray-500">
            <li><strong>24/7 SOC</strong> monitoring</li>
            <li><strong>ISO & NIST</strong> alignment</li>
            <li><strong>Local delivery</strong> & global standards</li>
          </ul>
        </div>

        <!-- Video card -->
        <div class="reveal" data-reveal>
          <div class="rounded-2xl p-6 shadow-xl bg-gradient-to-tr from-indigo-50 to-white">
            <div class="rounded-xl overflow-hidden">
              <video class="w-full hero-video" autoplay muted loop playsinline>
                <source src="assets/bg1.mp4" type="video/mp4">
                Your browser does not support video.
              </video>
            </div>

            <div class="mt-4 grid grid-cols-2 gap-4">
              <div class="p-4 bg-white rounded-lg shadow-sm">
                <h4 class="font-semibold">Managed SOC</h4>
                <p class="text-xs text-gray-500">Continuous monitoring, alert triage, and incident playbooks.</p>
              </div>
              <div class="p-4 bg-white rounded-lg shadow-sm">
                <h4 class="font-semibold">Threat Intelligence</h4>
                <p class="text-xs text-gray-500">Proactive threat feed and contextual analysis.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- SERVICES -->
    <section id="services" class="max-w-7xl mx-auto px-6 py-14">
      <div class="reveal" data-reveal>
        <h2 class="text-2xl font-bold text-gray-900">Our Cybersecurity Services</h2>
        <p class="mt-2 text-gray-600 max-w-2xl">Comprehensive security capability stack tailored for enterprises, OT
          environments and critical infrastructure.</p>
      </div>

      <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
        <article class="p-6 bg-white rounded-2xl shadow-sm card-hover reveal" data-reveal>
          <h3 class="font-semibold">Assessment Services</h3>
          <p class="mt-2 text-sm text-gray-500">Vulnerability assessments, asset inventory, and security posture reviews
            to identify gaps before attackers do.</p>
        </article>

        <article class="p-6 bg-white rounded-2xl shadow-sm card-hover reveal" data-reveal>
          <h3 class="font-semibold">Penetration Testing & Red Teaming</h3>
          <p class="mt-2 text-sm text-gray-500">Simulated attacks to test readiness, from web apps to hybrid networks.
          </p>
        </article>

        <article class="p-6 bg-white rounded-2xl shadow-sm card-hover reveal" data-reveal>
          <h3 class="font-semibold">Managed Security Services</h3>
          <p class="mt-2 text-sm text-gray-500">24/7 SOC, EDR, SIEM, and IR with SLAs aligned to your risk tolerance.
          </p>
        </article>

        <article class="p-6 bg-white rounded-2xl shadow-sm card-hover reveal" data-reveal>
          <h3 class="font-semibold">Threat Intelligence & Monitoring</h3>
          <p class="mt-2 text-sm text-gray-500">Actionable intel and detection rules tuned to your environment.</p>
        </article>

        <article class="p-6 bg-white rounded-2xl shadow-sm card-hover reveal" data-reveal>
          <h3 class="font-semibold">OT, ICS & SCADA Security</h3>
          <p class="mt-2 text-sm text-gray-500">Protect industrial control systems with safe testing and segmentation.
          </p>
        </article>

        <article class="p-6 bg-white rounded-2xl shadow-sm card-hover reveal" data-reveal>
          <h3 class="font-semibold">Governance & Compliance</h3>
          <p class="mt-2 text-sm text-gray-500">Policy, audit, and controls mapping to ISO 27001, NIST and local laws.
          </p>
        </article>
      </div>
    </section>


    <!-- WHY KAVARI -->
    <section id="why" class="relative py-20 bg-gradient-to-b from-white via-indigo-200/70 to-[#4E61D3] overflow-hidden">
      <!-- Batik Accent Background -->
      <div
        class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/batik.png')] opacity-[0.12] mix-blend-soft-light">
      </div>

      <div class="relative max-w-6xl mx-auto px-6 text-center">
        <h2
          class="text-5xl font-extrabold mb-6 pb-3 bg-clip-text text-transparent bg-gradient-to-r from-indigo-700 via-indigo-400 to-pink-500 animate-textGradient">
          Mengapa Memilih Kami?
        </h2>
        <p class="text-gray-700 mb-14 max-w-3xl mx-auto text-lg">
          Kami memadukan <span class="font-semibold text-indigo-600">technical excellence</span>, <span
            class="font-semibold text-indigo-600">local delivery</span>, dan <span
            class="font-semibold text-indigo-600">compliance experience</span> untuk melindungi aset digital & fisik
          Anda dengan standar terbaik.
        </p>

        <!-- Cards -->
        <div class="grid md:grid-cols-3 gap-8">
          <div
            class="bg-white/80 backdrop-blur-sm p-8 rounded-2xl shadow-md border border-indigo-100 hover:shadow-xl hover:scale-[1.03] transition-all duration-500">
            <div class="text-3xl mb-4 text-indigo-600">🏆</div>
            <h3 class="text-xl font-bold mb-3 text-indigo-800">Berpengalaman</h3>
            <p class="text-gray-600 leading-relaxed">
              Konsultan kami telah membantu berbagai sektor dari perbankan, fintech, hingga pendidikan dan pemerintahan.
            </p>
          </div>

          <div
            class="bg-white/80 backdrop-blur-sm p-8 rounded-2xl shadow-md border border-indigo-100 hover:shadow-xl hover:scale-[1.03] transition-all duration-500">
            <div class="text-3xl mb-4 text-indigo-600">📊</div>
            <h3 class="text-xl font-bold mb-3 text-indigo-800">Pendekatan Terukur</h3>
            <p class="text-gray-600 leading-relaxed">
              Kami menerapkan metodologi berbasis risiko agar setiap langkah keamanan terukur dan tepat sasaran.
            </p>
          </div>

          <div
            class="bg-white/80 backdrop-blur-sm p-8 rounded-2xl shadow-md border border-indigo-100 hover:shadow-xl hover:scale-[1.03] transition-all duration-500">
            <div class="text-3xl mb-4 text-indigo-600">🤝</div>
            <h3 class="text-xl font-bold mb-3 text-indigo-800">Dukungan Penuh</h3>
            <p class="text-gray-600 leading-relaxed">
              Tim kami mendampingi Anda mulai dari tahap perencanaan, implementasi, hingga audit eksternal selesai.
            </p>
          </div>
        </div>
      </div>

      <style>
        @keyframes textGradient {

          0%,
          100% {
            background-position: 0% 50%;
          }

          50% {
            background-position: 100% 50%;
          }
        }

        .animate-textGradient {
          background-size: 200% 200%;
          animation: textGradient 6s ease infinite;
        }
      </style>
    </section>



    <!-- ISO Roadmap (animated & interactive) -->
    <!-- ROADMAP IMPLEMENTASI ISO 27001 -->
    <section id="roadmap" class="relative bg-gradient-to-b from-indigo-50 to-white py-24">
      <div class="max-w-6xl mx-auto px-6">
        <div class="text-center mb-16">
          <h2
            class="text-5xl md:text-5xl font-extrabold tracking-tight leading-tight mb-6 bg-clip-text text-transparent bg-gradient-to-r from-indigo-600 via-gray-500 to-indigo-400 animate-textGradient">
            ⚡Roadmap Implementasi ISO 27001
          </h2>
          <h2 class="text-4xl font-extrabold text-indigo-800 mb-4"></h2>
          <p class="text-gray-600 max-w-2xl mx-auto">
            Langkah-langkah strategis menuju sistem manajemen keamanan informasi yang efektif dan siap sertifikasi.
          </p>
        </div>

        <div class="relative">
          <!-- Garis Tengah -->
          <div class="absolute left-1/2 transform -translate-x-1/2 h-full w-1 bg-indigo-200">
            <div id="progress-bar"
              class="absolute top-0 left-0 w-full bg-gradient-to-b from-indigo-500 to-indigo-700 h-0 transition-all duration-700 ease-out">
            </div>
          </div>

          <div class="space-y-20 relative z-10">
            <!-- STEP 1 -->
            <div class="flex flex-col md:flex-row items-center justify-between">
              <div class="w-full md:w-5/12 text-right" data-step>
                <h3 class="text-2xl font-semibold text-indigo-700">Inisiasi & Komitmen</h3>
                <p class="text-gray-600 mt-2">Menetapkan konteks organisasi, ruang lingkup SMKI, dan dukungan dari
                  manajemen puncak.</p>
              </div>
              <div class="icon-center">
                <i class="fa-solid fa-flag-checkered text-lg"></i>
              </div>
              <div class="hidden md:block w-5/12"></div>
            </div>

            <!-- STEP 2 -->
            <div class="flex flex-col md:flex-row items-center justify-between">
              <div class="hidden md:block w-5/12"></div>
              <div class="icon-center">
                <i class="fa-solid fa-magnifying-glass-chart text-lg"></i>
              </div>
              <div class="w-full md:w-5/12 text-left" data-step>
                <h3 class="text-2xl font-semibold text-indigo-700">Analisis Risiko</h3>
                <p class="text-gray-600 mt-2">Identifikasi aset, ancaman, dan evaluasi tingkat risiko keamanan
                  informasi.</p>
              </div>
            </div>

            <!-- STEP 3 -->
            <div class="flex flex-col md:flex-row items-center justify-between">
              <div class="w-full md:w-5/12 text-right" data-step>
                <h3 class="text-2xl font-semibold text-indigo-700">Penerapan Kontrol</h3>
                <p class="text-gray-600 mt-2">Implementasi kebijakan, prosedur, dan kontrol keamanan sesuai Annex A ISO
                  27001.</p>
              </div>
              <div class="icon-center">
                <i class="fa-solid fa-shield-halved text-lg"></i>
              </div>
              <div class="hidden md:block w-5/12"></div>
            </div>

            <!-- STEP 4 -->
            <div class="flex flex-col md:flex-row items-center justify-between">
              <div class="hidden md:block w-5/12"></div>
              <div class="icon-center">
                <i class="fa-solid fa-chalkboard-user text-lg"></i>
              </div>
              <div class="w-full md:w-5/12 text-left" data-step>
                <h3 class="text-2xl font-semibold text-indigo-700">Pelatihan & Awareness</h3>
                <p class="text-gray-600 mt-2">Peningkatan kesadaran dan kemampuan karyawan dalam menjaga keamanan
                  informasi.</p>
              </div>
            </div>

            <!-- STEP 5 -->
            <div class="flex flex-col md:flex-row items-center justify-between">
              <div class="w-full md:w-5/12 text-right" data-step>
                <h3 class="text-2xl font-semibold text-indigo-700">Audit Internal</h3>
                <p class="text-gray-600 mt-2">Evaluasi kesesuaian dan efektivitas penerapan sistem keamanan informasi.
                </p>
              </div>
              <div class="icon-center">
                <i class="fa-solid fa-clipboard-check text-lg"></i>
              </div>
              <div class="hidden md:block w-5/12"></div>
            </div>

            <!-- STEP 6 -->
            <div class="flex flex-col md:flex-row items-center justify-between">
              <div class="hidden md:block w-5/12"></div>
              <div class="icon-center">
                <i class="fa-solid fa-people-roof text-lg"></i>
              </div>
              <div class="w-full md:w-5/12 text-left" data-step>
                <h3 class="text-2xl font-semibold text-indigo-700">Tinjauan Manajemen</h3>
                <p class="text-gray-600 mt-2">Peninjauan efektivitas kebijakan, risiko, dan hasil audit untuk
                  peningkatan berkelanjutan.</p>
              </div>
            </div>

            <!-- STEP 7 -->
            <div class="flex flex-col md:flex-row items-center justify-between">
              <div class="w-full md:w-5/12 text-right" data-step>
                <h3 class="text-2xl font-semibold text-indigo-700">Sertifikasi ISO 27001</h3>
                <p class="text-gray-600 mt-2">Audit eksternal oleh lembaga independen dan penerbitan sertifikat ISO
                  27001.</p>
              </div>
              <div class="icon-center">
                <i class="fa-solid fa-certificate text-lg"></i>
              </div>
              <div class="hidden md:block w-5/12"></div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Font Awesome -->
    <script src="https://kit.fontawesome.com/a2e0a9b8e9.js" crossorigin="anonymous"></script>

    <!-- Scroll Animation -->
    <script>
      const steps = document.querySelectorAll('[data-step]');
      const progressBar = document.getElementById('progress-bar');

      window.addEventListener('scroll', () => {
        const scrollPos = window.scrollY + window.innerHeight * 0.8;
        steps.forEach(step => {
          const top = step.getBoundingClientRect().top + window.scrollY;
          if (scrollPos > top) step.classList.add('in-view');
        });

        const roadmap = document.getElementById('roadmap');
        if (roadmap) {
          const rect = roadmap.getBoundingClientRect();
          const visible = Math.min(1, Math.max(0, (window.innerHeight - rect.top) / rect.height));
          progressBar.style.height = `${visible * 100}%`;
        }
      });
    </script>

    <style>
      [data-step] {
        opacity: 0;
        transform: translateY(40px);
        transition: all 0.8s ease-out;
      }

      [data-step].in-view {
        opacity: 1;
        transform: translateY(0);
      }

      .icon-center {
        background: radial-gradient(circle at center, #706adc, #3e3b9c);
        color: white;
        width: 3.5rem;
        height: 3.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 9999px;
        box-shadow: 0 0 25px rgba(79, 70, 229, 0.4);
        position: relative;
        z-index: 20;
        transition: transform 0.4s ease, box-shadow 0.4s ease;
      }

      .icon-center:hover {
        transform: scale(1.15);
        box-shadow: 0 0 40px rgba(99, 102, 241, 0.8);
      }
    </style>



    <!-- ARTICLE CAROUSEL -->
    <section class="py-20">
      <div class="max-w-6xl mx-auto px-6 text-center reveal" data-reveal>
        <h2
          class="text-5xl md:text-5xl font-extrabold tracking-tight leading-tight mb-6 pb-3 bg-clip-text text-transparent bg-gradient-to-r from-indigo-600 via-gray-400 to-indigo-400 animate-textGradient">
          Artikel & Insight Keamanan
        </h2>
        <p class="text-gray-600 mb-8">Pembahasan praktik terbaik, panduan ISO, serta analisa topik keamanan siber
          terbaru.</p>
      </div>

      <div class="max-w-6xl mx-auto px-6 relative">
        <!-- left button -->
        <button id="carouselPrev"
          class="carousel-btn absolute left-0 top-1/2 -translate-y-1/2 bg-white text-gray-700 hover:bg-indigo-600 hover:text-white transition">
          &#10094;
        </button>

        <div id="articles" class="flex gap-6 overflow-x-auto py-6 px-12 scroll-smooth">
          <article class="min-w-[320px] bg-white p-6 rounded-xl shadow card-hover">
            <img src="/assets/cyber.jpg" alt="ISO" class="w-full h-40 object-cover rounded-md mb-4">
            <h3 class="text-lg font-semibold accent">5 Langkah Menerapkan ISO 27001</h3>
            <p class="text-gray-600 mt-2">Panduan praktis untuk memulai implementasi keamanan informasi yang efektif.
            </p>
            <a href="news.php" class="inline-block mt-4 text-indigo-600">Read more →</a>
          </article>

          <article class="min-w-[320px] bg-white p-6 rounded-xl shadow card-hover">
            <img src="/assets/about.png" alt="AI risks" class="w-full h-40 object-cover rounded-md mb-4">
            <h3 class="text-lg font-semibold accent">Mengenal Risiko Siber di Era AI</h3>
            <p class="text-gray-600 mt-2">Bagaimana teknologi AI membawa peluang sekaligus ancaman baru bagi keamanan
              data.</p>
            <a href="news.php" class="inline-block mt-4 text-indigo-600">Read more →</a>
          </article>

          <article class="min-w-[320px] bg-white p-6 rounded-xl shadow card-hover">
            <img src="/assets/home.jpg" alt="Audit internal" class="w-full h-40 object-cover rounded-md mb-4">
            <h3 class="text-lg font-semibold accent">Audit Internal: Kunci Kepatuhan ISO 27001</h3>
            <p class="text-gray-600 mt-2">Peran audit internal untuk menjaga efektivitas SMKI.</p>
            <a href="news.php" class="inline-block mt-4 text-indigo-600">Read more →</a>
          </article>
        </div>

        <!-- right button -->
        <button id="carouselNext"
          class="carousel-btn absolute right-0 top-1/2 -translate-y-1/2 bg-white text-gray-700 hover:bg-indigo-600 hover:text-white transition">
          &#10095;
        </button>
      </div>
    </section>

    <!-- ✅ AI-DRIVEN SOC FLOW SECTION -->
    <!-- 🌐 AI-Driven SOC Flow (S-Shape Layout) -->
    <section id="soc-flow"
      class="relative py-32 bg-gradient-to-b from-gray-950 via-indigo-600/60 to-black overflow-hidden text-gray-100">
      <!-- background cyber glow -->
      <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(99,102,241,0.15),transparent_70%)]"></div>
      <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/dark-mosaic.png')] opacity-10">
      </div>

      <!-- heading -->
      <div class="relative z-10 text-center max-w-5xl mx-auto px-6 mb-24">
        <h2
          class="text-5xl md:text-6xl font-extrabold tracking-tight leading-tight mb-6 bg-clip-text text-transparent bg-gradient-to-r from-indigo-600 via-white to-indigo-400 animate-textGradient">
          ⚡ AI-Driven SOC Flow
        </h2>
        <p class="text-gray-300 text-lg md:text-xl max-w-3xl mx-auto">
          A visualized next-generation SOC process — illustrating how AI-driven analytics, orchestration, and continuous
          defense intelligence flow seamlessly through the system.
        </p>
      </div>

      <!-- SECTION 1: Flow Right -->
      <div
        class="relative z-10 flex flex-col lg:flex-row items-center justify-center gap-12 max-w-7xl mx-auto px-8 mb-32">
        <div class="flex-1 space-y-10">
          <div
            class="bg-white/10 backdrop-blur-lg p-8 rounded-3xl border border-white/10 hover:border-indigo-400 transition-all duration-500 shadow-[0_0_25px_rgba(99,102,241,0.25)]">
            <h3 class="font-semibold text-indigo-600 text-xl mb-3">🛰️ Log & Telemetry Ingestion</h3>
            <p class="text-gray-600 text-sm leading-relaxed">
              Collects endpoint, firewall, and application data streams in real-time using syslog, API, and agent-based
              collectors.
            </p>
          </div>
          <div
            class="bg-white/10 backdrop-blur-lg p-8 rounded-3xl border border-white/10 hover:border-purple-400 transition-all duration-500 shadow-[0_0_25px_rgba(168,85,247,0.25)]">
            <h3 class="font-semibold text-indigo-600 text-xl mb-3">🔄 Normalization & Enrichment</h3>
            <p class="text-gray-600 text-sm leading-relaxed">
              Converts multi-format logs (CEF, JSON, XML) into unified models and enriches them with threat intel and
              MITRE ATT&CK mapping.
            </p>
          </div>
          <div
            class="bg-white/10 backdrop-blur-lg p-8 rounded-3xl border border-white/10 hover:border-pink-400 transition-all duration-500 shadow-[0_0_25px_rgba(236,72,153,0.25)]">
            <h3 class="font-semibold text-indigo-600 text-xl mb-3">🧠 AI Correlation Engine</h3>
            <p class="text-gray-600 text-sm leading-relaxed">
              Detects behavioral anomalies and lateral movements using ML models and UEBA patterns.
            </p>
          </div>
        </div>

        <!-- animated line right -->
        <div class="relative hidden lg:block flex-1">
          <div
            class="absolute left-0 top-0 w-[3px] h-full bg-gradient-to-b from-indigo-400 via-purple-400 to-pink-400 blur-sm animate-pulse">
          </div>
          <div
            class="absolute left-[2px] top-0 w-[3px] h-full bg-gradient-to-b from-indigo-300 via-purple-300 to-pink-300 opacity-50 animate-[flowDown_5s_linear_infinite]">
          </div>
          <div class="text-center mt-32 text-6xl">➡️</div>
        </div>
      </div>

      <!-- SECTION 2: Flow Left -->
      <div
        class="relative z-10 flex flex-col-reverse lg:flex-row items-center justify-center gap-12 max-w-7xl mx-auto px-8">
        <!-- animated line left -->
        <div class="relative hidden lg:block flex-1">
          <div
            class="absolute right-0 top-0 w-[3px] h-full bg-gradient-to-b from-pink-400 via-orange-400 to-yellow-400 blur-sm animate-pulse">
          </div>
          <div
            class="absolute right-[2px] top-0 w-[3px] h-full bg-gradient-to-b from-pink-300 via-orange-300 to-yellow-300 opacity-50 animate-[flowDown_5s_linear_infinite]">
          </div>
          <div class="text-center mt-32 text-6xl">⬅️</div>
        </div>

        <div class="flex-1 space-y-10">
          <div
            class="bg-white/10 backdrop-blur-lg p-8 rounded-3xl border border-white/10 hover:border-orange-400 transition-all duration-500 shadow-[0_0_25px_rgba(251,146,60,0.25)]">
            <h3 class="font-semibold text-indigo-600 text-xl mb-3">⚙️ Automated Response (SOAR)</h3>
            <p class="text-gray-600 text-sm leading-relaxed">
              Executes AI-based playbooks to contain threats via IP blocking, account suspension, and endpoint
              isolation.
            </p>
          </div>
          <div
            class="bg-white/10 backdrop-blur-lg p-8 rounded-3xl border border-white/10 hover:border-lime-400 transition-all duration-500 shadow-[0_0_25px_rgba(132,204,22,0.25)]">
            <h3 class="font-semibold text-indigo-600 text-xl mb-3">🎯 Threat Hunting & Validation</h3>
            <p class="text-gray-600 text-sm leading-relaxed">
              Continuous hunt for new TTPs using Sigma, YARA, and KQL queries — validating and tuning rules for
              precision.
            </p>
          </div>
          <div
            class="bg-white/10 backdrop-blur-lg p-8 rounded-3xl border border-white/10 hover:border-cyan-400 transition-all duration-500 shadow-[0_0_25px_rgba(34,211,238,0.25)]">
            <h3 class="font-semibold text-indigo-600 text-xl mb-3">📊 Reporting & Compliance</h3>
            <p class="text-gray-600 text-sm leading-relaxed">
              Generates dashboards, compliance artifacts (SOC 2, ISO 27001, NIST CSF), and audit-ready reports
              automatically.
            </p>
          </div>
        </div>
      </div>

      <style>
        @keyframes flowDown {
          0% {
            transform: translateY(-100%);
            opacity: 0;
          }

          50% {
            opacity: 1;
          }

          100% {
            transform: translateY(100%);
            opacity: 0;
          }
        }
      </style>
    </section>


    <!-- CTA -->
    <section class="py-20 bg-indigo-600 text-white text-center">
      <div class="max-w-3xl mx-auto px-6">
        <h2 class="text-3xl font-bold mb-4">Diskusi terkait penerapan cybersecurity?</h2>
        <p class="text-lg mb-8">Dapatkan konsultasi gratis dari tim ahli Kavari untuk memastikan organisasi Anda siap
          menuju sertifikasi keamanan informasi.</p>
        <a href="contact.html"
          class="bg-white text-indigo-600 font-semibold py-3 px-6 rounded-full shadow hover:bg-gray-100 transition">Konsultasi
          Sekarang</a>
      </div>
    </section>

  </main>

<!-- footer part start-->
    <footer class="footer-area">
     <?php include 'footer.php'; ?>
    </footer>
    <!-- footer part end-->

  <!-- JS: interactions (mobile menu, dropdown, reveal on scroll, carousel) -->
  <script>
    // Mobile menu toggle
    document.getElementById('menuButton').addEventListener('click', () => {
      const m = document.getElementById('mobileMenu');
      m.classList.toggle('hidden');
      m.classList.toggle('active');
    });

    // Mobile company dropdown
    const companyToggle = document.getElementById('companyToggle');
    const companyMenu = document.getElementById('companyMenu');
    const companyArrow = document.getElementById('companyArrow');
    if (companyToggle) {
      companyToggle.addEventListener('click', () => {
        companyMenu.classList.toggle('hidden');
        companyArrow.classList.toggle('rotate-180');
      });
    }

    // IntersectionObserver for reveal animation
    const io = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) entry.target.classList.add('in-view');
      });
    }, { threshold: 0.12 });

    document.querySelectorAll('[data-reveal]').forEach(el => {
      el.classList.add('reveal');
      io.observe(el);
    });

    // Also add iso-step reveal (more snappy)
    document.querySelectorAll('.iso-step').forEach(el => {
      io.observe(el);
    });

    // Article carousel buttons
    const container = document.getElementById('articles');
    const prevBtn = document.getElementById('carouselPrev');
    const nextBtn = document.getElementById('carouselNext');

    if (prevBtn && nextBtn && container) {
      prevBtn.addEventListener('click', () => {
        container.scrollBy({ left: -340, behavior: 'smooth' });
      });
      nextBtn.addEventListener('click', () => {
        container.scrollBy({ left: 340, behavior: 'smooth' });
      });
    }

    // Optional: keyboard arrow support for carousel when focused
    document.addEventListener('keydown', (e) => {
      if (e.key === 'ArrowRight') container && container.scrollBy({ left: 340, behavior: 'smooth' });
      if (e.key === 'ArrowLeft') container && container.scrollBy({ left: -340, behavior: 'smooth' });
    });

    // tiny accessibility: ensure focusability for elements that are interactive
    document.querySelectorAll('.card-hover').forEach(c => { c.tabIndex = 0; });


    document.querySelectorAll('[data-reveal]').forEach(el => io.observe(el));

    // animasi untuk index

    gsap.registerPlugin(ScrollTrigger);

    // Pastikan video/gambar sudah siap dulu
    window.addEventListener("load", () => {
      // Hero muncul lembut
      gsap.from("#home", {
        opacity: 0,
        duration: 1.8,
        ease: "power4.out"
      });

      gsap.from(".hero-video, .hero-image", {
        scale: 1.08,
        opacity: 0.3,
        duration: 2,
        ease: "power4.out"
      });

      gsap.from("#home h1", {
        y: 60,
        opacity: 0,
        duration: 1.2,
        delay: 0.4,
        ease: "power3.out"
      });

      gsap.from("#home p", {
        y: 40,
        opacity: 0,
        duration: 1.1,
        delay: 0.8,
        ease: "power2.out"
      });

      gsap.from("#home .btn", {
        y: 30,
        opacity: 0,
        duration: 1.1,
        delay: 1,
        ease: "power2.out"
      });
    });


    // finish animasi untuk animasi


  </script>

</body>

</html>

?>