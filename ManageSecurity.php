<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Managed Security Services | 24/7 SOC, EDR & SIEM</title>
    <meta name="description"
        content="24/7 SOC operations, EDR, and SIEM with real-time threat detection and response. Layanan SOC untuk memantau, mendeteksi, dan merespons ancaman secara real-time.">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="canonical" href="https://www.kavari.example/">
    <link rel="stylesheet" href="style/style.css">
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
    <style>
        html {
            scroll-behavior: smooth;
        }

        body {
            background-color: #ffffff;
        }

        .animate-on-scroll {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.6s ease-out, transform 0.6s ease-out;
        }

        .animate-on-scroll.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        .hero-bg {
            background-image: linear-gradient(rgba(255, 255, 255, 0.7), rgba(255, 255, 255, 1)), url('https://images.unsplash.com/photo-1510915228340-29c85a43dcfe?q=80&w=2070&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
        }
    </style>
</head>

<body class="bg-white text-slate-700 font-sans">

<!-- header bagian -->
   <header class="main_menu">
     <?php include 'header.php'; ?>
    </header>
    <!-- header finish -->
        
    <main>
        <!-- Hero Section -->
        <section class="hero-bg py-24 md:py-40">
            <div class="container mx-auto px-6 text-center z-10">
                <div class="animate-on-scroll">
                    <h1 class="text-4xl md:text-6xl font-extrabold leading-tight mb-4 tracking-tight text-slate-900">
                        Manage Security services
                    </h1>
                    <p class="text-lg md:text-xl font-light text-slate-600 max-w-3xl mx-auto">
                        Layanan SOC menyala nonstop untuk memantau, mendeteksi, dan merespons ancaman secara
                        real-time—dengan playbook dan SLA yang jelas.
                    </p>
                    <a href="#services"
                        class="mt-8 inline-block bg-blue-600 text-white font-bold py-3 px-8 rounded-full shadow-lg hover:bg-blue-500 transition-all transform hover:scale-105 duration-300">

                    </a>
                </div>
            </div>
        </section>

        <!-- Highlights Section -->
        <section class="py-20 bg-slate-50">
            <div class="container mx-auto px-6">
                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <div
                        class="animate-on-scroll text-center p-6 bg-white border border-slate-200 rounded-lg shadow-md">
                        <div
                            class="flex items-center justify-center h-16 w-16 rounded-full bg-blue-100 text-blue-600 mx-auto mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-slate-900 mb-2">Monitoring 24/7</h3>
                        <p class="text-slate-600">Telemetri endpoint, identitas, jaringan, dan cloud diawasi
                            terus-menerus.</p>
                    </div>
                    <div
                        class="animate-on-scroll text-center p-6 bg-white border border-slate-200 rounded-lg shadow-md">
                        <div
                            class="flex items-center justify-center h-16 w-16 rounded-full bg-blue-100 text-blue-600 mx-auto mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-slate-900 mb-2">Deteksi & Respons Cepat</h3>
                        <p class="text-slate-600">Isolasi host & containment akun terukur dengan SIEM, UEBA, dan threat
                            intel.</p>
                    </div>
                    <div
                        class="animate-on-scroll text-center p-6 bg-white border border-slate-200 rounded-lg shadow-md">
                        <div
                            class="flex items-center justify-center h-16 w-16 rounded-full bg-blue-100 text-blue-600 mx-auto mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-slate-900 mb-2">Tuning Berkelanjutan</h3>
                        <p class="text-slate-600">Reduksi false positive dan peningkatan signal-to-noise secara
                            triwulanan.</p>
                    </div>
                    <div
                        class="animate-on-scroll text-center p-6 bg-white border border-slate-200 rounded-lg shadow-md">
                        <div
                            class="flex items-center justify-center h-16 w-16 rounded-full bg-blue-100 text-blue-600 mx-auto mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-slate-900 mb-2">Audit-Ready</h3>
                        <p class="text-slate-600">Laporan dan evidensi mendukung ISO 27001, NIST CSF, dan regulasi
                            lokal.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Services Explanation Section -->
        <section id="services" class="py-20 bg-white">
            <div class="container mx-auto px-6">
                <div class="animate-on-scroll text-center mb-16">
                    <h2 class="text-3xl md:text-4xl font-bold text-slate-900">Layered Defense System</h2>
                    <p class="text-lg text-slate-600 mt-2 max-w-3xl mx-auto">From endpoint prevention to cloud-native
                        detection, our SOC is your unified defense.</p>
                    <div class="mt-4 w-24 h-1 bg-blue-600 mx-auto rounded"></div>
                </div>
                <div class="grid md:grid-cols-2 gap-8">
                    <div
                        class="animate-on-scroll bg-white rounded-xl shadow-lg p-6 flex flex-col items-start space-y-4 hover:shadow-blue-400 hover:-translate-y-2 transition-all duration-300 border border-gray-100 h-full hover:border-blue-300">
                        <h3 class="text-2xl font-bold text-blue-600 mb-4">SOC 24/7: Triage & Incident Handling</h3>
                        <p class="text-slate-600">Tim analis memantau, melakukan triage berlapis, memperkaya data alert,
                            dan menjalankan runbook containment saat insiden terkonfirmasi. Semua langkah terekam dan
                            siap diaudit.</p>
                    </div>
                    <div
                        class="animate-on-scroll bg-white rounded-xl shadow-lg p-6 flex flex-col items-start space-y-4 hover:shadow-blue-400 hover:-translate-y-2 transition-all duration-300 border border-gray-100 h-full hover:border-blue-300">
                        <h3 class="text-2xl font-bold text-blue-600 mb-4">EDR/XDR Management</h3>
                        <p class="text-slate-600">Agen di endpoint/server menegakkan kebijakan pencegahan
                            (anti-ransomware), memonitor perilaku, dan memungkinkan respons cepat seperti isolasi host
                            atau kill process.</p>
                    </div>
                    <div
                        class="animate-on-scroll bg-white rounded-xl shadow-lg p-6 flex flex-col items-start space-y-4 hover:shadow-blue-400 hover:-translate-y-2 transition-all duration-300 border border-gray-100 h-full hover:border-blue-300">
                        <h3 class="text-2xl font-bold text-blue-600 mb-4">SIEM & Log Management</h3>
                        <p class="text-slate-600">Mengumpulkan dan mengkorelasikan log dari seluruh lingkungan Anda
                            untuk mendeteksi skenario berdampak tinggi seperti privilege abuse, data exfiltration, dan
                            C2 beaconing.</p>
                    </div>
                    <div
                        class="animate-on-scroll bg-white rounded-xl shadow-lg p-6 flex flex-col items-start space-y-4 hover:shadow-blue-400 hover:-translate-y-2 transition-all duration-300 border border-gray-100 h-full hover:border-blue-300">
                        <h3 class="text-2xl font-bold text-blue-600 mb-4">Threat Intelligence & UEBA</h3>
                        <p class="text-slate-600">Memadukan IOC feeds (IP/domain/hash berbahaya) dengan analitik
                            perilaku (UEBA) untuk menangkap anomali dan melakukan hunting ancaman proaktif berdasarkan
                            TTP MITRE ATT&CK.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Onboarding & SLA Section -->
        <section class="py-20 bg-slate-50">
            <div class="container mx-auto px-6">
                <div class="animate-on-scroll text-center mb-16">
                    <h2 class="text-3xl md:text-4xl font-bold text-slate-900">Onboarding, Use-Case, and SLA</h2>
                    <p class="text-lg text-slate-600 mt-2">Structured process and measurable service guarantees for your
                        peace of mind.</p>
                    <div class="mt-4 w-24 h-1 bg-blue-600 mx-auto rounded"></div>
                </div>
                <div class="flex flex-wrap lg:flex-nowrap items-center gap-12">
                    <div class="w-full lg:w-1/2">
                        <div class="animate-on-scroll space-y-6">
                            <div class="flex items-start space-x-4">
                                <div
                                    class="flex-shrink-0 w-10 h-10 bg-blue-100 text-blue-600 font-bold rounded-lg flex items-center justify-center">
                                    1</div>
                                <div>
                                    <h4 class="font-semibold text-slate-900 text-lg">Discovery & Integration</h4>
                                    <p class="text-slate-600">Identifikasi aset kritikal dan integrasi sumber log/EDR ke
                                        platform kami.</p>
                                </div>
                            </div>
                            <div class="flex items-start space-x-4">
                                <div
                                    class="flex-shrink-0 w-10 h-10 bg-blue-100 text-blue-600 font-bold rounded-lg flex items-center justify-center">
                                    2</div>
                                <div>
                                    <h4 class="font-semibold text-slate-900 text-lg">Define Use-Cases</h4>
                                    <p class="text-slate-600">Menentukan skenario prioritas seperti ransomware,
                                        credential theft, dan exfiltration.</p>
                                </div>
                            </div>
                            <div class="flex items-start space-x-4">
                                <div
                                    class="flex-shrink-0 w-10 h-10 bg-blue-100 text-blue-600 font-bold rounded-lg flex items-center justify-center">
                                    3</div>
                                <div>
                                    <h4 class="font-semibold text-slate-900 text-lg">Tuning & Baselining</h4>
                                    <p class="text-slate-600">Melakukan tuning rule dan playbook untuk menekan noise dan
                                        false positive.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="w-full lg:w-1/2 grid sm:grid-cols-2 gap-6">
                        <div class="animate-on-scroll bg-white p-6 rounded-lg border border-slate-200">
                            <p class="text-sm text-blue-600 font-semibold">MTTA (High/Critical)</p>
                            <p class="text-3xl font-bold text-slate-900">≤ 15 Menit</p>
                        </div>
                        <div class="animate-on-scroll bg-white p-6 rounded-lg border border-slate-200">
                            <p class="text-sm text-blue-600 font-semibold">MTTR (Containment)</p>
                            <p class="text-3xl font-bold text-slate-900">≤ 60 Menit</p>
                        </div>
                        <div class="animate-on-scroll bg-white p-6 rounded-lg border border-slate-200">
                            <p class="text-sm text-blue-600 font-semibold">Endpoint Coverage</p>
                            <p class="text-3xl font-bold text-slate-900">≥ 95%</p>
                        </div>
                        <div class="animate-on-scroll bg-white p-6 rounded-lg border border-slate-200">
                            <p class="text-sm text-blue-600 font-semibold">Log Source Coverage</p>
                            <p class="text-3xl font-bold text-slate-900">≥ 90%</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Deliverables Section -->
        <section class="py-20 bg-white">
            <div class="container mx-auto px-6">
                <div class="animate-on-scroll text-center mb-16">
                    <h2 class="text-3xl md:text-4xl font-bold text-slate-900">Deliverables & Compliance</h2>
                    <p class="text-lg text-slate-600 mt-2">Transparent, audit-ready reports to simplify governance.</p>
                    <div class="mt-4 w-24 h-1 bg-blue-600 mx-auto rounded"></div>
                </div>
                <div class="max-w-4xl mx-auto">
                    <ul class="space-y-4">
                        <li
                            class="animate-on-scroll bg-slate-50 border border-slate-200 p-4 rounded-lg flex items-start">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="h-5 w-5 text-blue-600 mr-4 mt-1 flex-shrink-0" viewBox="0 0 20 20"
                                fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                    clip-rule="evenodd" />
                            </svg><span class="text-slate-600"><strong>Executive Dashboard:</strong> Real-time risk
                                posture and trend analysis.</span>
                        </li>
                        <li
                            class="animate-on-scroll bg-slate-50 border border-slate-200 p-4 rounded-lg flex items-start">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="h-5 w-5 text-blue-600 mr-4 mt-1 flex-shrink-0" viewBox="0 0 20 20"
                                fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                    clip-rule="evenodd" />
                            </svg><span class="text-slate-600"><strong>Monthly/Quarterly Reports:</strong> Detailed
                                metrics on alerts, incidents, MTTA/MTTR, and recommendations.</span>
                        </li>
                        <li
                            class="animate-on-scroll bg-slate-50 border border-slate-200 p-4 rounded-lg flex items-start">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="h-5 w-5 text-blue-600 mr-4 mt-1 flex-shrink-0" viewBox="0 0 20 20"
                                fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                    clip-rule="evenodd" />
                            </svg><span class="text-slate-600"><strong>Ticket & Evidence Pack:</strong> Complete
                                incident documentation for audit trails.</span>
                        </li>
                        <li
                            class="animate-on-scroll bg-slate-50 border border-slate-200 p-4 rounded-lg flex items-start">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="h-5 w-5 text-blue-600 mr-4 mt-1 flex-shrink-0" viewBox="0 0 20 20"
                                fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                    clip-rule="evenodd" />
                            </svg><span class="text-slate-600"><strong>Use-Case & Runbook Catalog:</strong> Full
                                transparency on detection and response procedures.</span>
                        </li>
                        <li
                            class="animate-on-scroll bg-slate-50 border border-slate-200 p-4 rounded-lg flex items-start">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="h-5 w-5 text-blue-600 mr-4 mt-1 flex-shrink-0" viewBox="0 0 20 20"
                                fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                    clip-rule="evenodd" />
                            </svg><span class="text-slate-600"><strong>Compliance Pack:</strong> Log retention & control
                                mapping for ISO 27001 and more.</span>
                        </li>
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
                }
            });
        }, { threshold: 0.1 });
        animatedElements.forEach(el => {
            observer.observe(el);
        });
    </script>
</body>

</html>