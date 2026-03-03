<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Kavari — Enterprise Cyber Security, SOC, Red Teaming & Asset Labeling</title>
  <meta name="description"
    content="Kavari delivers end-to-end cybersecurity: SOC, red teaming, penetration testing, threat intelligence, managed security, and comprehensive asset labeling for CCTV, laptops, racks and network room devices.">
  <meta name="keywords"
    content="cyber security, SOC, red team, penetration testing, vulnerability assessment, asset labeling, CCTV labels, laptop labels, rack labels, network room, ISO 27001, NIST, OT Security">
  <link rel="canonical" href="https://www.kavari.example/">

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

  <!-- hero -->
  <section class="bg-gradient-to-r from-indigo-700 to-indigo-600 text-white py-20 text-center">
    <h1 class="text-4xl font-bold">News & Insights</h1>
    <p class="mt-3 max-w-2xl mx-auto">Artikel, panduan, dan update terbaru dari dunia keamanan siber.</p>
  </section>

  <!-- news section -->
  <main class="max-w-6xl mx-auto px-6 py-16 grid md:grid-cols-2 lg:grid-cols-3 gap-10">
    <!-- Post 1 -->
    <article class="post bg-white rounded-xl shadow hover:shadow-lg overflow-hidden" data-reveal>
      <img src="https://images.unsplash.com/photo-1605902711622-cfb43c4437d1?auto=format&fit=crop&w=800&q=60"
        alt="ISO 27001 Implementation" class="article-img w-full h-48 object-cover">
      <div class="p-6">
        <h3 class="text-xl font-semibold text-indigo-700">5 Langkah Menerapkan ISO 27001</h3>
        <p class="text-gray-600 mt-2">Panduan ringkas untuk memulai implementasi keamanan informasi yang efektif.</p>
        <a href="#" class="mt-4 inline-block text-indigo-600 hover:underline">Read more →</a>
      </div>
    </article>

    <!-- Post 2 -->
    <article class="post bg-white rounded-xl shadow hover:shadow-lg overflow-hidden" data-reveal>
      <img src="https://images.unsplash.com/photo-1677442136019-21780ecad995?auto=format&fit=crop&w=800&q=60"
        alt="AI Security Risk" class="article-img w-full h-48 object-cover">
      <div class="p-6">
        <h3 class="text-xl font-semibold text-indigo-700">Mengenal Risiko Siber di Era AI</h3>
        <p class="text-gray-600 mt-2">Bagaimana organisasi dapat mengelola risiko baru yang muncul akibat penggunaan AI.
        </p>
        <a href="#" class="mt-4 inline-block text-indigo-600 hover:underline">Read more →</a>
      </div>
    </article>

    <!-- Post 3 -->
    <article class="post bg-white rounded-xl shadow hover:shadow-lg overflow-hidden" data-reveal>
      <img src="https://images.unsplash.com/photo-1581090700227-1e37b190418e?auto=format&fit=crop&w=800&q=60"
        alt="Internal Audit" class="article-img w-full h-48 object-cover">
      <div class="p-6">
        <h3 class="text-xl font-semibold text-indigo-700">Audit Internal: Kunci Kepatuhan</h3>
        <p class="text-gray-600 mt-2">Peran penting audit internal untuk menjaga efektivitas sistem keamanan informasi.
        </p>
        <a href="#" class="mt-4 inline-block text-indigo-600 hover:underline">Read more →</a>
      </div>
    </article>

    <!-- Post 4 -->
    <article class="post bg-white rounded-xl shadow hover:shadow-lg overflow-hidden" data-reveal>
      <img src="https://images.unsplash.com/photo-1629909613654-28e377c37c39?auto=format&fit=crop&w=800&q=60"
        alt="Red Teaming" class="article-img w-full h-48 object-cover">
      <div class="p-6">
        <h3 class="text-xl font-semibold text-indigo-700">Red Teaming Best Practice</h3>
        <p class="text-gray-600 mt-2">Pendekatan modern dalam simulasi serangan untuk menguji ketahanan keamanan Anda.
        </p>
        <a href="#" class="mt-4 inline-block text-indigo-600 hover:underline">Read more →</a>
      </div>
    </article>

    <!-- Post 5 -->
    <article class="post bg-white rounded-xl shadow hover:shadow-lg overflow-hidden" data-reveal>
      <img src="https://images.unsplash.com/photo-1531297484001-80022131f5a1?auto=format&fit=crop&w=800&q=60"
        alt="Cloud Security" class="article-img w-full h-48 object-cover">
      <div class="p-6">
        <h3 class="text-xl font-semibold text-indigo-700">Cloud Security: Tantangan Baru</h3>
        <p class="text-gray-600 mt-2">Mengamankan infrastruktur cloud dan mengelola risiko multi-tenant environment.</p>
        <a href="#" class="mt-4 inline-block text-indigo-600 hover:underline">Read more →</a>
      </div>
    </article>

    <!-- Post 6 -->
    <article class="post bg-white rounded-xl shadow hover:shadow-lg overflow-hidden" data-reveal>
      <img src="https://images.unsplash.com/photo-1593642634367-d91a135587b5?auto=format&fit=crop&w=800&q=60"
        alt="Digital Privacy" class="article-img w-full h-48 object-cover">
      <div class="p-6">
        <h3 class="text-xl font-semibold text-indigo-700">Privasi Digital di Era Modern</h3>
        <p class="text-gray-600 mt-2">Mengapa perlindungan data pribadi semakin krusial dalam ekosistem digital saat
          ini.</p>
        <a href="#" class="mt-4 inline-block text-indigo-600 hover:underline">Read more →</a>
      </div>
    </article>
  </main>

<!-- footer part start-->
    <footer class="footer-area">
     <?php include 'footer.php'; ?>
    </footer>
    <!-- footer part end-->

  <script>
    document.getElementById('menuButton').addEventListener('click', () =>
      document.getElementById('mobileMenu').classList.toggle('active')
    );
    const io = new IntersectionObserver((entries) => {
      entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('in-view'); });
    }, { threshold: .15 });
    document.querySelectorAll('[data-reveal]').forEach(el => io.observe(el));
  </script>
</body>

</html>