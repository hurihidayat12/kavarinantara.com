
<!DOCTYPE html>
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
<body>
    <!-- Footer (rich) -->
    <footer class="bg-gray-900 text-gray-300 py-16">
      <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-4 gap-10 px-6">
        <div>
          <img src="/kavari/assets/new-kavari.png" alt="Kavari Logo" class="h-10 mb-4">
          <p class="text-gray-400 leading-relaxed justify-center">
            <strong>Kavari Kreasi Nusantara</strong> 
            adalah konsultan keamanan informasi di Indonesia yang membantu perusahaan membangun ISMS yang kuat, efektif, dan sesuai regulasi.
          </p>
        </div>

        <div>
          <h4 class="text-white font-semibold mb-4">Navigasi</h4>
          <ul class="space-y-2">
            <li><a href="index.html" class="hover:text-blue-400 transition">Beranda</a></li>
            <li><a href="services.html" class="hover:text-blue-400 transition">Layanan</a></li>
            <li><a href="news.html" class="hover:text-blue-400 transition">Insight</a></li>
            <li><a href="#iso-roadmap" class="hover:text-blue-400 transition">Roadmap ISO 27001</a></li>
            <li><a href="contact.html" class="hover:text-blue-400 transition">Kontak</a></li>
          </ul>
        </div>

        <div>
          <h4 class="text-white font-semibold mb-4">Layanan Kami</h4>
          <ul class="space-y-2">
            <li><a href="services.html" class="hover:text-blue-400 transition">Implementasi ISO 27001</a></li>
            <li><a href="services.html" class="hover:text-blue-400 transition">Audit Internal & Risk Mitigation</a></li>
            <li><a href="services.html" class="hover:text-blue-400 transition">Red Teaming & Penetration Testing</a>
            </li>
            <li><a href="services.html" class="hover:text-blue-400 transition">Security Awareness Training</a></li>
          </ul>
        </div>

        <div>
          <h4 class="text-white font-semibold mb-4">Hubungi Kami</h4>
          <ul class="space-y-2 text-sm">
            <li><span class="text-blue-400">📍</span> Ruko Neo Fiera NF C-02, Tangerang Selatan, Indonesia</li>
            <li><span class="text-blue-400">✉️</span> huri@kavarinusantara.com</li>
            <li><span class="text-blue-400">📞</span> +62 813-9880-747</li>
          </ul>
          <div class="flex space-x-4 mt-4">
            <a href="#" class="text-gray-400 hover:text-blue-400 transition">LinkedIn</a>
            <a href="#" class="text-gray-400 hover:text-blue-400 transition">Facebook</a>
            <a href="#" class="text-gray-400 hover:text-blue-400 transition">Instagram</a>
          </div>
        </div>
      </div>

      <div class="border-t border-gray-800 mt-12 pt-6 text-center text-gray-500 text-sm">
        © 2025 Kavari Kreasi Nusantara. All rights reserved.
      </div>
    </footer>
</body>
</html>