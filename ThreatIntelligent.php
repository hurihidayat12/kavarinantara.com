<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Threat Intelligence & Monitoring | Actionable Cyber Insights</title>
  <meta name="description"
    content="Actionable threat insights and real-time detection tuned to your environment. Ubah intelijen ancaman menjadi aksi nyata dengan deteksi dan respons yang cepat.">
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="canonical" href="https://www.kavari.example/">
  <link rel="stylesheet" href="style/style.css">
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap');

    html {
      scroll-behavior: smooth;
    }

    body {
      font-family: 'Inter', sans-serif;
      background-color: #ffffff;
    }

    .animate-on-scroll {
      opacity: 0;
      transform: translateY(20px);
      transition: opacity 0.5s ease-out, transform 0.5s ease-out;
    }

    .animate-on-scroll.is-visible {
      opacity: 1;
      transform: translateY(0);
    }

    .hero-bg {
      background-image: linear-gradient(rgba(255, 255, 255, 0.85), rgba(255, 255, 255, 1)), url('https://images.unsplash.com/photo-1585241936939-be4099591252?q=80&w=2070&auto=format&fit=crop');
      background-size: cover;
      background-position: center;
    }
  </style>
</head>

<body class="bg-white text-slate-700">

 <!-- header bagian -->
   <header class="main_menu">
     <?php include 'header.php'; ?>
    </header>
    <!-- header finish -->

  <main>
    <!-- Hero Section -->
    <section class="hero-bg pt-24 pb-32">
      <div class="container mx-auto px-6 text-center">
        <div class="animate-on-scroll">
          <h1 class="text-4xl md:text-5xl font-extrabold leading-tight mb-4 text-slate-900">
            Threat Intelligence & Monitoring
          </h1>
          <p class="text-lg md:text-xl font-light text-slate-600 max-w-3xl mx-auto mb-8">
            Actionable threat insights and real-time detection tuned to your environment. Kami mengubah intelijen
            ancaman menjadi aksi nyata untuk deteksi dan respons yang cepat serta tepat.
          </p>
          <a href="#services"
            class="bg-blue-600 text-white font-bold py-3 px-8 rounded-full shadow-lg hover:bg-blue-500 transition-all transform hover:scale-105 duration-300">

          </a>
        </div>
      </div>
    </section>

    <!-- Highlights Section -->
    <section id="highlights" class="py-20 bg-slate-50">
      <div class="container mx-auto px-6">
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
          <div class="animate-on-scroll text-center p-6 bg-white rounded-lg shadow-lg border border-slate-100">
            <h3 class="text-lg font-semibold text-blue-600 mb-2">Context-Aware Detection</h3>
            <p class="text-slate-600">Korelasi IOC/TTP dengan aset & identitas kritikal bisnis Anda.</p>
          </div>
          <div class="animate-on-scroll text-center p-6 bg-white rounded-lg shadow-lg border border-slate-100">
            <h3 class="text-lg font-semibold text-blue-600 mb-2">Real-Time Visibility</h3>
            <p class="text-slate-600">Streaming log ke SIEM/XDR untuk deteksi instan & enrichment otomatis.</p>
          </div>
          <div class="animate-on-scroll text-center p-6 bg-white rounded-lg shadow-lg border border-slate-100">
            <h3 class="text-lg font-semibold text-blue-600 mb-2">Actionable Intel</h3>
            <p class="text-slate-600">Intel terkurasi dengan prioritas berdasar dampak bisnis.</p>
          </div>
          <div class="animate-on-scroll text-center p-6 bg-white rounded-lg shadow-lg border border-slate-100">
            <h3 class="text-lg font-semibold text-blue-600 mb-2">Closed-Loop Response</h3>
            <p class="text-slate-600">Playbook terstruktur dari deteksi hingga lessons learned.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Services Explanation Section -->
    <section id="services" class="py-20 bg-white">
      <div class="container mx-auto px-6">
        <div class="animate-on-scroll text-center ">
          <h2 class="text-3xl md:text-4xl font-bold text-slate-900">Penjelasan Layanan</h2>
          <p class="text-lg text-slate-700 mt-2 max-w-3xl mx-auto">Dari kurasi intelijen hingga hardening berkelanjutan,
            kami melindungi Anda secara proaktif.</p>
          <div class="mt-4 w-24 h-1 bg-blue-600 mx-auto rounded-full"></div>

        </div>
        <div class="grid md:grid-cols-2 gap-15 mt-12">
          <div
            class="animate-on-scroll bg-white rounded-xl shadow-lg p-6 flex flex-col items-start space-y-4 hover:shadow-blue-400 hover:-translate-y-2 transition-all duration-300 border border-gray-100 h-full hover:border-blue-300">
            <h3 class="text-xl font-bold text-slate-900 mb-3">1. Threat Intelligence Curation</h3>
            <p class="text-slate-600">Kami menggabungkan IOC feeds, TTP berbasis MITRE ATT&CK, serta intel kontekstual
              (sektor, geografi, tech stack Anda). Hasilnya adalah intel yang dapat ditindaklanjuti, lengkap dengan
              attack narrative, relevansi, dan rekomendasi cepat.</p>
          </div>
          <div
            class="animate-on-scroll bg-white rounded-xl shadow-lg p-6 flex flex-col items-start space-y-4 hover:shadow-blue-400 hover:-translate-y-2 transition-all duration-300 border border-gray-100 h-full hover:border-blue-300">
            <h3 class="text-xl font-bold text-slate-700 mb-3">2. Real-Time Monitoring & Detection</h3>
            <p class="text-slate-600">Log dari seluruh aset (endpoint, cloud, SaaS) dikirim ke SIEM/XDR. Aturan korelasi
              dan UEBA mendeteksi anomali seperti impossible travel, C2 beaconing, dan lateral movement. Setiap alert
              diperkaya otomatis sebelum triage.</p>
          </div>
          <div
            class="animate-on-scroll  bg-white rounded-xl shadow-lg p-6 flex flex-col items-start space-y-4 hover:shadow-blue-400 hover:-translate-y-2 transition-all duration-300 border border-gray-100 h-full hover:border-blue-300">
            <h3 class="text-xl font-bold text-slate-900 mb-3">3. Hunting Proaktif</h3>
            <p class="text-slate-600">Threat hunting terjadwal menyisir jejak TTP dan weak signals (misal, eksekusi
              living-off-the-land). Hasil hunting menghasilkan use-case baru yang meningkatkan ketajaman sistem dari
              waktu ke waktu.</p>
          </div>
          <div
            class="animate-on-scroll  bg-white rounded-xl shadow-lg p-6 flex flex-col items-start space-y-4 hover:shadow-blue-400 hover:-translate-y-2 transition-all duration-300 border border-gray-100 h-full hover:border-blue-300">
            <h3 class="text-xl font-bold text-slate-900 mb-3">4. Tuning & Hardening Terus-Menerus</h3>
            <p class="text-slate-600">Kami melakukan noise reduction dan rule uplift rutin. Setiap insiden memberi umpan
              balik ke kontrol pencegahan (MFA, WAF, EDR policy), sehingga deteksi makin tajam dan false positives
              menurun.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Onboarding Section -->
    <section class="py-20 bg-slate-50">
      <div class="container mx-auto px-6">
        <div class="animate-on-scroll text-center mb-16">
          <h2 class="text-3xl md:text-4xl font-bold text-slate-900">Onboarding Singkat dalam 5 Langkah</h2>
          <div class="mt-4 w-24 h-1 bg-blue-600 mx-auto rounded"></div>
        </div>
        <div class="relative max-w-4xl mx-auto">
          <div class="absolute left-1/2 transform -translate-x-1/2 h-full w-0.5 bg-blue-200" aria-hidden="true"></div>
          <div class="space-y-12">
            <!-- Step 1 -->
            <div class="animate-on-scroll flex items-center w-full">
              <div class="w-1/2 pr-8 text-right"><span class="font-bold text-blue-600">Langkah 1</span>
                <h4 class="font-semibold text-slate-800 text-lg">Discovery & Crown Jewels</h4>
                <p class="text-sm text-slate-600">Identifikasi proses, data, dan aset paling kritikal.</p>
              </div>
              <div
                class="w-10 h-10 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold flex-shrink-0 z-10">
                1</div>
              <div class="w-1/2 pl-8"></div>
            </div>
            <!-- Step 2 -->
            <div class="animate-on-scroll flex items-center w-full">
              <div class="w-1/2 pr-8"></div>
              <div
                class="w-10 h-10 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold flex-shrink-0 z-10">
                2</div>
              <div class="w-1/2 pl-8 text-left"><span class="font-bold text-blue-600">Langkah 2</span>
                <h4 class="font-semibold text-slate-800 text-lg">Data Onboarding</h4>
                <p class="text-sm text-slate-600">Integrasi sumber log & telemetry prioritas.</p>
              </div>
            </div>
            <!-- Step 3 -->
            <div class="animate-on-scroll flex items-center w-full">
              <div class="w-1/2 pr-8 text-right"><span class="font-bold text-blue-600">Langkah 3</span>
                <h4 class="font-semibold text-slate-800 text-lg">Use-Case Definition</h4>
                <p class="text-sm text-slate-600">Ransomware, credential theft, data exfiltration, BEC.</p>
              </div>
              <div
                class="w-10 h-10 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold flex-shrink-0 z-10">
                3</div>
              <div class="w-1/2 pl-8"></div>
            </div>
            <!-- Step 4 -->
            <div class="animate-on-scroll flex items-center w-full">
              <div class="w-1/2 pr-8"></div>
              <div
                class="w-10 h-10 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold flex-shrink-0 z-10">
                4</div>
              <div class="w-1/2 pl-8 text-left"><span class="font-bold text-blue-600">Langkah 4</span>
                <h4 class="font-semibold text-slate-800 text-lg">Intel Mapping</h4>
                <p class="text-sm text-slate-600">Pilih IOC/TTP relevan untuk sektor & tech stack Anda.</p>
              </div>
            </div>
            <!-- Step 5 -->
            <div class="animate-on-scroll flex items-center w-full">
              <div class="w-1/2 pr-8 text-right"><span class="font-bold text-blue-600">Langkah 5</span>
                <h4 class="font-semibold text-slate-800 text-lg">Tabletop & Go-Live</h4>
                <p class="text-sm text-slate-600">Uji eskalasi, fine-tune, dan aktifkan pemantauan.</p>
              </div>
              <div
                class="w-10 h-10 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold flex-shrink-0 z-10">
                5</div>
              <div class="w-1/2 pl-8"></div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Use Cases & Deliverables Section -->
    <section class="py-20 bg-white">
      <div class="container mx-auto px-6 grid lg:grid-cols-2 gap-16 items-start">
        <div class="animate-on-scroll">
          <h3 class="text-2xl font-bold text-slate-900 mb-6">Use Case yang Disasar</h3>
          <div class="grid sm:grid-cols-2 gap-6">
            <div class="bg-slate-50 p-4 rounded-lg border border-slate-200">Ransomware Kill-Chain</div>
            <div class="bg-slate-50 p-4 rounded-lg border border-slate-200">Credential Theft & Abuse</div>
            <div class="bg-slate-50 p-4 rounded-lg border border-slate-200">Data Exfiltration</div>
            <div class="bg-slate-50 p-4 rounded-lg border border-slate-200">Supply-Chain Compromise</div>
            <div class="bg-slate-50 p-4 rounded-lg border border-slate-200 col-span-2">BEC/Email Threats</div>
          </div>
        </div>
        <div class="animate-on-scroll">
          <h3 class="text-2xl font-bold text-slate-900 mb-6">Deliverables (Yang Anda Terima)</h3>
          <ul class="space-y-3">
            <li class="flex items-start"><svg xmlns="http://www.w3.org/2000/svg"
                class="h-5 w-5 text-blue-600 mr-3 mt-1 flex-shrink-0" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd"
                  d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                  clip-rule="evenodd" />
              </svg><span class="text-slate-600"><strong>Threat Landscape Brief</strong> bulanan.</span></li>
            <li class="flex items-start"><svg xmlns="http://www.w3.org/2000/svg"
                class="h-5 w-5 text-blue-600 mr-3 mt-1 flex-shrink-0" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd"
                  d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                  clip-rule="evenodd" />
              </svg><span class="text-slate-600"><strong>Detection Catalog</strong> dengan ATT&CK mapping.</span></li>
            <li class="flex items-start"><svg xmlns="http://www.w3.org/2000/svg"
                class="h-5 w-5 text-blue-600 mr-3 mt-1 flex-shrink-0" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd"
                  d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                  clip-rule="evenodd" />
              </svg><span class="text-slate-600"><strong>Alert/Incident Reports</strong> dengan IoC pack.</span></li>
            <li class="flex items-start"><svg xmlns="http://www.w3.org/2000/svg"
                class="h-5 w-5 text-blue-600 mr-3 mt-1 flex-shrink-0" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd"
                  d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                  clip-rule="evenodd" />
              </svg><span class="text-slate-600"><strong>Hunting Notes</strong> & saran peningkatan kontrol.</span></li>
            <li class="flex items-start"><svg xmlns="http://www.w3.org/2000/svg"
                class="h-5 w-5 text-blue-600 mr-3 mt-1 flex-shrink-0" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd"
                  d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                  clip-rule="evenodd" />
              </svg><span class="text-slate-600"><strong>Executive Dashboard</strong> dengan MTTA/MTTR.</span></li>
          </ul>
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
    const animatedElements = document.querySelectorAll('.animate-on-scroll');
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          // Optional: unobserve after animation to save resources
          // observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.1 });
    animatedElements.forEach(el => {
      observer.observe(el);
    });
  </script>
</body>

</html>