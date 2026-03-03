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
  <link rel="stylesheet" href="style.css">n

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

  <!-- hero -->
  <section class="bg-gradient-to-r from-indigo-700 to-indigo-600 text-white py-20 text-center reveal" data-reveal>
    <h1 class="text-4xl font-bold">Karir di Kavari</h1>
    <p class="mt-3 max-w-2xl mx-auto">Bergabunglah menjadi bagian dari tim profesional yang mengamankan masa depan
      digital.</p>
  </section>

  <!-- jobs list -->
  <main class="max-w-6xl mx-auto px-6 py-16">
    <div class="grid md:grid-cols-2 gap-8">
      <article class="card bg-white p-6 rounded-xl shadow" data-reveal>
        <h3 class="text-xl font-semibold text-indigo-700">Cybersecurity Consultant</h3>
        <p class="mt-2 text-gray-600">Implementasi ISO 27001, risk assessment, dan advisory.</p>
        <a href="contact.html" class="inline-block mt-4 text-indigo-600">Apply →</a>
      </article>

      <article class="card bg-white p-6 rounded-xl shadow" data-reveal>
        <h3 class="text-xl font-semibold text-indigo-700">SOC Analyst</h3>
        <p class="mt-2 text-gray-600">Monitoring and incident response di SOC tim.</p>
        <a href="contact.html" class="inline-block mt-4 text-indigo-600">Apply →</a>
      </article>

      <article class="card bg-white p-6 rounded-xl shadow" data-reveal>
        <h3 class="text-xl font-semibold text-indigo-700">ISO Implementation Engineer</h3>
        <p class="mt-2 text-gray-600">Pendampingan implementasi dan audit internal.</p>
        <a href="contact.html" class="inline-block mt-4 text-indigo-600">Apply →</a>
      </article>

      <article class="card bg-white p-6 rounded-xl shadow" data-reveal>
        <h3 class="text-xl font-semibold text-indigo-700">Frontend Developer</h3>
        <p class="mt-2 text-gray-600">Membangun dashboard dan tooling internal.</p>
        <a href="contact.html" class="inline-block mt-4 text-indigo-600">Apply →</a>
      </article>
    </div>

    <div class="mt-12 text-center reveal" data-reveal>
      <p class="text-gray-600">Tidak menemukan posisi yang cocok? Kirimkan CV ke <strong>hr@kavari.co.id</strong></p>
    </div>
  </main>
 
    <!-- footer part start-->
      <footer class="footer-area">
      <?php include 'footer.php'; ?>
      </footer>
      <!-- footer part end-->

  <script>
    document.getElementById('menuButton').addEventListener('click', () => document.getElementById('mobileMenu').classList.toggle('active'));
    // reveal intersection
    const io = new IntersectionObserver((entries) => { entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('in-view'); }) }, { threshold: .15 });
    document.querySelectorAll('[data-reveal]').forEach(el => io.observe(el));
  </script>
</body>

</html>