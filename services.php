<!doctype html>
<html lang="en">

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

  <body class="font-sans antialiased text-gray-800 bg-gray-50">

    <!-- ================= HEADER (UNCHANGED) ================= -->
    <!-- COPY HEADER AND PASTE EXACTLY FROM YOUR FILE -->
    <!-- (Saya tidak ubah apapun di header sesuai permintaan Anda) -->

    <!-- HERO -->
    <section class="bg-gradient-to-r from-indigo-700 to-indigo-600 text-white py-24 text-center">
      <h1 class="text-5xl font-bold">Our Professional Services</h1>
      <p class="mt-4 max-w-2xl mx-auto text-lg text-indigo-100">
        Integrated cybersecurity, governance, and ISO consulting services tailored for modern enterprises.
      </p>
    </section>
    <main class="max-w-7xl mx-auto px-6 py-20 space-y-24">

      <!-- ================= CYBER SECURITY ================= -->
      <section>
        <header class="text-center mb-14">
          <h2 class="text-3xl font-bold text-indigo-700">Cyber Security Services</h2>
          <p class="text-gray-600 mt-3 max-w-3xl mx-auto">
            Comprehensive protection strategy covering detection, prevention, response, and resilience engineering.
          </p>
        </header>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-10">

          <a href="Assesment Service.php" class="block bg-white rounded-2xl shadow-lg p-8 card-hover">
            <article>
              <h3 class="text-xl font-semibold text-indigo-700 mb-3">Assessment & Risk Review</h3>
              <p class="text-gray-600">Security posture assessment, vulnerability identification, and risk evaluation.
              </p>
            </article>
          </a>

          <a href="Pentest&Red team.php" class="block bg-white rounded-2xl shadow-lg p-8 card-hover">
            <article>
              <h3 class="text-xl font-semibold text-indigo-700 mb-3">Penetration Testing & Red Teaming</h3>
              <p class="text-gray-600">Controlled attack simulations to test detection, response, and resilience
                capability.</p>
            </article>
          </a>

          <a href="soc.php" class="block bg-white rounded-2xl shadow-lg p-8 card-hover">
            <article>
              <h3 class="text-xl font-semibold text-indigo-700 mb-3">Managed SOC Services</h3>
              <p class="text-gray-600">24/7 monitoring, SIEM integration, incident response, and EDR management.</p>
            </article>
          </a>

          <a href="ThreatIntelligent.php" class="block bg-white rounded-2xl shadow-lg p-8 card-hover">
            <article>
              <h3 class="text-xl font-semibold text-indigo-700 mb-3">Threat Intelligence</h3>
              <p class="text-gray-600">Actionable intelligence and real-time threat monitoring aligned to your
                environment.</p>
            </article>
          </a>

          <a href="OT,ICS.php" class="block bg-white rounded-2xl shadow-lg p-8 card-hover">
            <article>
              <h3 class="text-xl font-semibold text-indigo-700 mb-3">OT, ICS & SCADA Security</h3>
              <p class="text-gray-600">Industrial control system segmentation and resilience protection strategy.</p>
            </article>
          </a>

          <a href="IT Audit.php" class="block bg-white rounded-2xl shadow-lg p-8 card-hover">
            <article>
              <h3 class="text-xl font-semibold text-indigo-700 mb-3">IT Audit & Governance</h3>
              <p class="text-gray-600">Structured audit methodology to strengthen IT governance and compliance controls.
              </p>
            </article>
          </a>

        </div>
      </section>

      <div class="section-divider"></div>

      <!-- ================= ISO & COMPLIANCE ================= -->
      <section>
        <header class="text-center mb-14">
          <h2 class="text-3xl font-bold text-indigo-700">ISO & Compliance Consulting</h2>
          <p class="text-gray-600 mt-3 max-w-3xl mx-auto">
            End-to-end implementation and certification readiness support aligned to international ISO, IEC, and IEEE
            standards.
          </p>
        </header>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-10">

          <a href="ISO 27001.php" class="block bg-white rounded-2xl shadow-lg p-8 card-hover">
            <article>
              <h3 class="text-xl font-semibold text-indigo-700 mb-3">ISO 27001 – ISMS</h3>
              <p class="text-gray-600">Information Security Management System implementation and certification
                preparation.</p>
            </article>
          </a>

          <a href="ISO 9001.php" class=" block bg-white rounded-2xl shadow-lg p-8 card-hover">
            <article>
              <h3 class="text-xl font-semibold text-indigo-700 mb-3">ISO 9001 – QMS</h3>
              <p class="text-gray-600">Quality Management System framework for operational excellence.</p>
            </article>
          </a>

          <a href="ISO 14001.php" class=" block bg-white rounded-2xl shadow-lg p-8 card-hover">
            <article>
              <h3 class="text-xl font-semibold text-indigo-700 mb-3">ISO 14001 – EMS</h3>
              <p class="text-gray-600">Environmental management compliance framework.</p>
            </article>
          </a>

          <a href="ISO 45001.php" class=" block bg-white rounded-2xl shadow-lg p-8 card-hover">
            <article>
              <h3 class="text-xl font-semibold text-indigo-700 mb-3">ISO 45001 – OH&S</h3>
              <p class="text-gray-600">Occupational health & safety risk management system.</p>
            </article>
          </a>

          <a href="ISO 37001.php" class=" block bg-white rounded-2xl shadow-lg p-8 card-hover">
            <article>
              <h3 class="text-xl font-semibold text-indigo-700 mb-3">ISO 37001 – ABMS</h3>
              <p class="text-gray-600">Anti-Bribery Management System implementation.</p>
            </article>
          </a>

          <a href="iso-29119.php" class="block bg-white rounded-2xl shadow-lg p-8 card-hover">
            <article>
              <h3 class="text-xl font-semibold text-indigo-700 mb-3">ISO/IEC/IEEE 29119 – Software Testing</h3>
              <p class="text-gray-600">Structured software testing lifecycle and governance framework.</p>
            </article>
          </a>

          <a href="iso-12207.php" class="block bg-white rounded-2xl shadow-lg p-8 card-hover">
            <article>
              <h3 class="text-xl font-semibold text-indigo-700 mb-3">ISO/IEC/IEEE 12207 – Software Life Cycle</h3>
              <p class="text-gray-600">Software development lifecycle governance processes.</p>
            </article>
          </a>

          <a href="iso-15288.php" class="block bg-white rounded-2xl shadow-lg p-8 card-hover">
            <article>
              <h3 class="text-xl font-semibold text-indigo-700 mb-3">ISO/IEC/IEEE 15288 – System Life Cycle</h3>
              <p class="text-gray-600">System engineering life cycle management framework.</p>
            </article>
          </a>

          <a href="iso-29148.php" class="block bg-white rounded-2xl shadow-lg p-8 card-hover">
            <article>
              <h3 class="text-xl font-semibold text-indigo-700 mb-3">ISO/IEC/IEEE 29148 – Requirements Engineering</h3>
              <p class="text-gray-600">Requirements engineering standards for system and software lifecycle.</p>
            </article>
          </a>

          <a href="iec-82079-1.php" class="block bg-white rounded-2xl shadow-lg p-8 card-hover">
            <article>
              <h3 class="text-xl font-semibold text-indigo-700 mb-3">IEC/IEEE 82079-1 – Technical Documentation</h3>
              <p class="text-gray-600">Principles for preparation of technical documentation and product information.
              </p>
            </article>
          </a>

          <a href="iso-90003.php" class="block bg-white rounded-2xl shadow-lg p-8 card-hover">
            <article>
              <h3 class="text-xl font-semibold text-indigo-700 mb-3">ISO/IEC/IEEE 90003 – Software Quality Management
              </h3>
              <p class="text-gray-600">Quality management guidelines for software engineering.</p>
            </article>
          </a>

        </div>
      </section>

      <div class="section-divider"></div>

      <!-- ================= ADD-ON ================= -->
      <section>
        <header class="text-center mb-14">
          <h2 class="text-3xl font-bold text-indigo-700">Add-On & Professional Services</h2>
          <p class="text-gray-600 mt-3 max-w-3xl mx-auto">
            Supporting services to enhance digital maturity and business resilience.
          </p>
        </header>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-10">

          <a href="IT_Infrastruktur.php" class="block bg-white rounded-2xl shadow-lg p-8 card-hover">
            <article>
              <h3 class="text-xl font-semibold text-indigo-700 mb-3">IT Infrastructure Services</h3>
              <p class="text-gray-600">Secure networking and cloud optimization services.</p>
            </article>
          </a>

          <a href="Awareness&Training.php" class="block bg-white rounded-2xl shadow-lg p-8 card-hover">
            <article>
              <h3 class="text-xl font-semibold text-indigo-700 mb-3">Security Awareness Training</h3>
              <p class="text-gray-600">Employee cybersecurity awareness and phishing simulation programs.</p>
            </article>
          </a>

          <a href="Website Development.php" class="block bg-white rounded-2xl shadow-lg p-8 card-hover">
            <article>
              <h3 class="text-xl font-semibold text-indigo-700 mb-3">Website Development & Security</h3>
              <p class="text-gray-600">Secure and SEO-ready website development services.</p>
            </article>
          </a>

          <a href="Desain.php" class="block bg-white rounded-2xl shadow-lg p-8 card-hover">
            <article>
              <h3 class="text-xl font-semibold text-indigo-700 mb-3">Graphic Design & Branding</h3>
              <p class="text-gray-600">Corporate branding and visual identity development.</p>
            </article>
          </a>

        </div>
      </section>

    </main>
    </section>

    </main>

    <!-- footer part start--> 
     <!-- footer part start-->
    <footer class="footer-area">
     <?php include 'footer.php'; ?>
    </footer>
    <!-- footer part end-->

  </body>

</html>