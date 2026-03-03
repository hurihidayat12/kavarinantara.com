<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>About — Kavari Kreasi Nusantara</title>
  <meta name="description" content="Tentang Kavari Kreasi Nusantara — konsultan cybersecurity dan ISO 27001.">
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    /* Animations (pure CSS) */
    .reveal {
      opacity: 0;
      transform: translateY(18px);
      transition: all .7s cubic-bezier(.2, .9, .2, 1);
    }

    .reveal.in-view {
      opacity: 1;
      transform: translateY(0);
    }

    .slide-left {
      opacity: 0;
      transform: translateX(20px);
      transition: all .7s ease;
    }

    .slide-left.in-view {
      opacity: 1;
      transform: translateX(0);
    }

    .stagger>* {
      opacity: 0;
      transform: translateY(12px);
      transition: all .6s ease;
    }

    .stagger.in-view>* {
      opacity: 1;
      transform: translateY(0);
    }

    .stagger.in-view>*:nth-child(1) {
      transition-delay: .05s
    }

    .stagger.in-view>*:nth-child(2) {
      transition-delay: .12s
    }

    .stagger.in-view>*:nth-child(3) {
      transition-delay: .18s
    }

    /* subtle parallax header */
    .hero-parallax {
      background: linear-gradient(90deg, #0f172a 0%, #111827 50%);
      background-attachment: fixed;
    }

    /* mobile menu handling */
    #mobileMenu {
      display: none;
    }

    @media (max-width:768px) {
      #mobileMenu.active {
        display: block
      }
    }
  </style>
</head>

<body class="font-sans antialiased text-gray-800 bg-gray-50 scroll-smooth">

   <!-- header bagian -->
   <header class="main_menu">
     <?php include 'header.php'; ?>
    </header>
<!-- header finish -->

  <!-- HERO -->
  <section class="hero-parallax text-white py-28 fade-in">
    <div class="max-w-5xl mx-auto px-6 text-center">
      <h1 class="text-4xl md:text-5xl font-bold mb-4">Tentang <span class="text-indigo-300">Kavari Kreasi
          Nusantara</span></h1>
      <p class="text-lg text-indigo-100 max-w-3xl mx-auto">Mitra strategis Anda untuk membangun sistem keamanan
        informasi berbasis ISO 27001 dan SOC operasi profesional.</p>
    </div>
  </section>

  <!-- MAIN content with animations -->
  <main class="max-w-6xl mx-auto px-6 py-20">
    <div class="grid md:grid-cols-2 gap-12 items-center">
      <div class="reveal" data-reveal>
        <!-- logo as visual focus -->
        <div class="bg-white/5 rounded-2xl p-12 text-center">
          <div class="text-6xl mb-4">🔒</div>
          <h3 class="text-xl font-semibold">Trusted Security Partner</h3>
          <p class="mt-3 text-gray-400">Kami hadir untuk menjaga kelangsungan bisnis melalui praktik keamanan terbaik.
          </p>
        </div>
      </div>
      <div class="slide-left" data-reveal>
        <h2 class="text-3xl font-bold mb-4 text-gray-900">Siapa Kami</h2>
        <p class="text-gray-600 mb-4" style="text-align: justify;">
          <strong>PT Kavari Kreasi Nusantara</strong> adalah konsultan keamanan siber fokus pada penerapan ISO 27001,
          SOC, red teaming, dan program awareness. Kami membantu organisasi mendeteksi, mencegah, dan merespon ancaman
          digital dengan metode teruji.
        </p>
        <ul class="space-y-2 text-gray-700">
          <li>• Konsultan bersertifikat ISO & praktisi SOC.</li>
          <li>• Pendekatan berbasis risiko & implementasi kontrol efektif.</li>
          <li>• Evidence-driven deliverables untuk audit & compliance.</li>
        </ul>
      </div>
    </div>

    <div class="mt-16 text-center">
      <div class="reveal" data-reveal>
        <h3 class="text-2xl font-bold mb-4">Visi & Misi</h3>
        <p class="text-gray-600 max-w-3xl mx-auto">Menjadi mitra strategis dalam membangun ketahanan siber organisasi di
          Asia Tenggara — melalui teknologi, edukasi, dan continuous improvement.</p>
      </div>

      <div class="mt-10 grid md:grid-cols-3 gap-6 stagger" data-reveal>
        <div class="bg-white p-6 rounded-xl shadow">
          <h4 class="font-semibold text-indigo-700">Visi</h4>
          <p class="text-gray-600 mt-2">Menjadi rujukan keamanan siber regional.</p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow">
          <h4 class="font-semibold text-indigo-700">Misi</h4>
          <p class="text-gray-600 mt-2">Memberikan solusi praktis & berkelanjutan.</p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow">
          <h4 class="font-semibold text-indigo-700">Nilai</h4>
          <p class="text-gray-600 mt-2">Integritas, kolaborasi, dan hasil terukur.</p>
        </div>
      </div>
    </div>
  </main>

 <!-- footer part start-->
    <footer class="footer-area">
     <?php include 'footer.php'; ?>
    </footer>
    <!-- footer part end-->

  <!-- Small JS: mobile menu, company toggle, reveal on scroll -->
  <script>
    // mobile menu toggle
    document.getElementById('menuButton').addEventListener('click', () => {
      document.getElementById('mobileMenu').classList.toggle('active');
    });
    // company toggle on mobile
    document.getElementById('companyToggle').addEventListener('click', () => {
      document.getElementById('companyMenu').classList.toggle('hidden');
      document.getElementById('companyArrow').classList.toggle('rotate-180');
    });

    // Intersection Observer for reveal animations
    const io = new IntersectionObserver((entries) => {
      entries.forEach(e => {
        if (e.isIntersecting) {
          e.target.classList.add('in-view');
        }
      });
    }, { threshold: 0.15 });
    document.querySelectorAll('[data-reveal]').forEach(el => {
      // for containers with children (stagger)
      if (el.classList.contains('stagger')) {
        el.classList.add('reveal'); // initial
      }
      io.observe(el);
      // observe immediate children too for staggered group
      if (el.classList.contains('stagger')) {
        el.querySelectorAll(':scope > *').forEach(ch => io.observe(ch));
      }
    });
  </script>
</body>

</html>

