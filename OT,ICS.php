<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>OT, ICS & SCADA Security – Segmentation, Secure Testing & Resilience</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="canonical" href="https://www.kavari.example/">
    <link rel="stylesheet" href="style/style.css">
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>


    <style>
        :root {
            --brand-blue-50: #eff6ff;
            --brand-blue-100: #dbeafe;
            --brand-blue-200: #bfdbfe;
            --brand-blue-500: #3b82f6;
            --brand-blue-600: #2563eb;
            --brand-blue-800: #1e40af;
            --brand-blue-900: #1e3a8a;
            --gray-50: #f9fafb;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-800: #1f2937;
            --gray-900: #11182c;
            --green-500: #22c55e;
            --white: #ffffff;
            --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--white);
            color: var(--gray-700);
            line-height: 1.6;
        }

        .container {
            width: 100%;
            margin-left: auto;
            margin-right: auto;
            padding-left: 1.5rem;
            padding-right: 1.5rem;
        }

        @media (min-width: 640px) {
            .container {
                max-width: 640px;
            }
        }

        @media (min-width: 768px) {
            .container {
                max-width: 768px;
            }
        }

        @media (min-width: 1024px) {
            .container {
                max-width: 1024px;
            }
        }

        @media (min-width: 1280px) {
            .container {
                max-width: 1280px;
            }
        }

        /* Header */
        header {
            background-color: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            position: sticky;
            top: 0;
            z-index: 50;
            box-shadow: var(--shadow-sm);
        }

        header .container {
            padding-top: 1rem;
            padding-bottom: 1rem;
        }

        header h1 {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--brand-blue-800);
        }

        @media (min-width: 768px) {
            header h1 {
                font-size: 1.5rem;
            }
        }

        /* Hero Section */
        .hero {
            position: relative;
            color: var(--white);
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
            background-image: url('https://images.unsplash.com/photo-1555066931-4365d14bab8c?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            filter: grayscale(1) blur(2px);
            transform: scale(1.1);
        }

        .hero .color-overlay {
            position: absolute;
            inset: 0;
            background-color: var(--brand-blue-900);
            opacity: 0.7;
        }

        .hero .gradient-overlay {
            position: absolute;
            inset: 0;
            background-image: radial-gradient(circle, transparent, rgba(30, 58, 138, 0.8));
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
            color: var(--brand-blue-200);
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

        /* General Section Styling */
        section {
            padding: 4rem 0;
        }

        @media (min-width: 768px) {
            section {
                padding: 6rem 0;
            }
        }

        section h2 {
            font-size: 1.875rem;
            font-weight: 700;
            color: var(--brand-blue-900);
            margin-bottom: 1.5rem;
        }

        @media (min-width: 768px) {
            section h2 {
                font-size: 2.25rem;
            }
        }

        .section-intro {
            text-align: center;
        }

        .section-intro p {
            font-size: 1.125rem;
            color: var(--gray-600);
            max-width: 56rem;
            margin: auto;
            line-height: 1.75;
        }

        .bg-white {
            background-color: var(--white);
        }

        .bg-light-blue {
            background-color: var(--brand-blue-50);
        }

        /* Highlights Section */
        .highlights-grid {
            display: grid;
            grid-template-columns: repeat(1, 1fr);
            gap: 2rem;
        }

        @media (min-width: 640px) {
            .highlights-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (min-width: 1024px) {
            .highlights-grid {
                grid-template-columns: repeat(4, 1fr);
            }
        }


        .highlight-card .icon-wrapper {
            background-color: var(--brand-blue-100);
            border-radius: 9999px;
            height: 4rem;
            width: 4rem;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
        }

        .highlight-card .icon-wrapper svg {
            height: 2rem;
            width: 2rem;
            color: var(--brand-blue-500);
        }

        .highlight-card h3 {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--gray-800);
            margin-bottom: 0.75rem;
        }

        .highlight-card p {
            color: var(--gray-600);
        }

        /* Services Section */
        .services-grid {
            display: grid;
            grid-template-columns: repeat(1, 1fr);
            gap: 2rem;
        }

        @media (min-width: 768px) {
            .services-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (min-width: 1024px) {
            .services-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }



        /* Onboarding Section */
        .onboarding-timeline {
            position: relative;
        }

        .onboarding-timeline::before {
            content: '';
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            height: 100%;
            width: 2px;
            background-color: var(--brand-blue-200);
            display: none;
        }

        @media (min-width: 768px) {
            .onboarding-timeline::before {
                display: block;
            }
        }

        .timeline-item {
            margin-bottom: 3rem;
        }

        .timeline-content-wrapper {
            display: flex;
            align-items: center;
            width: 100%;
        }

        @media (min-width: 768px) {
            .timeline-item:nth-child(even) .timeline-content-wrapper {
                flex-direction: row-reverse;
            }
        }

        .timeline-spacer {
            display: none;
        }

        .timeline-dot-wrapper {
            display: none;
        }

        @media (min-width: 768px) {
            .timeline-spacer {
                display: block;
                width: 41.666667%;
            }

            .timeline-dot-wrapper {
                display: flex;
                justify-content: center;
                width: 8.333333%;
            }
        }

        .timeline-dot {
            z-index: 10;
            background-color: var(--brand-blue-500);
            color: var(--white);
            border-radius: 9999px;
            height: 3rem;
            width: 3rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.25rem;
            box-shadow: var(--shadow-md);
        }

        .timeline-card {
            width: 100%;
            background-color: var(--white);
            border-radius: 0.5rem;
            box-shadow: var(--shadow-lg);
            padding: 1.5rem;
            border-top: 4px solid var(--brand-blue-500);
        }

        @media (min-width: 768px) {
            .timeline-card {
                width: 41.666667%;
            }
        }

        .timeline-card p {
            color: var(--gray-700);
            font-weight: 500;
        }

        .timeline-card .step-number {
            font-weight: 700;
            color: var(--brand-blue-600);
            margin-right: 0.5rem;
        }

        @media (min-width: 768px) {
            .timeline-card .step-number {
                display: none;
            }
        }


        /* Deliverables Section */
        .deliverables-list {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1rem 2rem;
            max-width: 56rem;
            margin: auto;
            list-style: none;
        }

        @media (min-width: 768px) {
            .deliverables-list {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        .deliverables-list li {
            display: flex;
            align-items: flex-start;
        }

        .deliverables-list svg {
            height: 1.5rem;
            width: 1.5rem;
            color: var(--green-500);
            margin-right: 0.75rem;
            margin-top: 0.25rem;
            flex-shrink: 0;
        }

        .deliverables-list span {
            font-size: 1.125rem;
        }

        /* Footer */
        footer {
            background-color: var(--brand-blue-900);
            color: var(--brand-blue-200);
            text-align: center;
            padding: 2rem 0;
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animated-section {
            opacity: 0;
            transform: translateY(2rem);
            transition: opacity 1s ease-out, transform 1s ease-out;
        }

        .animated-section.is-visible {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>

<body>

   <!-- header bagian -->
   <header class="main_menu">
     <?php include 'header.php'; ?>
    </header>
    <!-- header finish -->

    <main>
        <section class="hero">
            <div class="bg-overlay"></div>
            <div class="color-overlay"></div>
            <div class="gradient-overlay"></div>
            <div class="container hero-content">
                <h1>OT, ICS & SCADA Security</h1>
                <p>Safeguard industrial systems with segmentation, secure testing, and resilience engineering.</p>
            </div>
        </section>

        <section class="bg-white">
            <div class="container section-intro">
                <div class="animated-section">
                    <h2>Kami Melindungi Lingkungan Operasional Anda</h2>
                    <p>Kami melindungi lingkungan operasional (PLC, DCS, HMI, historian, IIoT) tanpa mengganggu
                        keandalan proses. Fokus pada segmentation, secure testing yang aman untuk plant, dan resilience
                        engineering agar operasi tetap stabil di bawah gangguan.</p>
                </div>
            </div>
        </section>

        <section class="bg-light-blue">
            <div class="container">
                <div class="animated-section section-intro" style="margin-bottom: 3rem;">
                    <h2>Highlights</h2>
                </div>
                <div class="highlights-grid">
                    <div
                        class="animated-section bg-white rounded-xl shadow-lg p-6 flex flex-col items-start space-y-4 hover:shadow-blue-400 hover:-translate-y-2 transition-all duration-300 border border-gray-100 h-full hover:border-blue-300">
                        <div class="highlight-card">
                            <div class="icon-wrapper">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.286Zm0 13.036h.008v.008h-.008v-.008Z" />
                                </svg>
                            </div>
                            <h3>Segmentation & Zero-Trust for OT</h3>
                            <p>Pemisahan ketat IT/OT, zona & conduits, kontrol akses berbasis peran/asset-criticality.
                            </p>
                        </div>
                    </div>
                    <div
                        class="animated-section bg-white rounded-xl shadow-lg p-6 flex flex-col items-start space-y-4 hover:shadow-blue-400 hover:-translate-y-2 transition-all duration-300 border border-gray-100 h-full hover:border-blue-300">
                        <div class="highlight-card">
                            <div class="icon-wrapper">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M14.25 9.75 16.5 12l-2.25 2.25m-4.5 0L7.5 12l2.25-2.25M6 20.25h12A2.25 2.25 0 0 0 20.25 18V6A2.25 2.25 0 0 0 18 3.75H6A2.25 2.25 0 0 0 3.75 6v12A2.25 2.25 0 0 0 6 20.25Z" />
                                </svg>
                            </div>
                            <h3>Secure Testing (Plant-Safe)</h3>
                            <p>Pengujian non-intrusif (read-only, passive) dengan maintenance window atau digital
                                twin/sandbox.</p>
                        </div>
                    </div>
                    <div
                        class="animated-section bg-white rounded-xl shadow-lg p-6 flex flex-col items-start space-y-4 hover:shadow-blue-400 hover:-translate-y-2 transition-all duration-300 border border-gray-100 h-full hover:border-blue-300">
                        <div class="highlight-card">
                            <div class="icon-wrapper">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                                </svg>
                            </div>
                            <h3>ICS-Aware Monitoring</h3>
                            <p>Deteksi berbasis protokol OT (Modbus/TCP, DNP3, OPC-UA, Profinet) + anomali proses
                                (setpoint, ladder logic).</p>
                        </div>
                    </div>
                    <div
                        class="animated-section bg-white rounded-xl shadow-lg p-6 flex flex-col items-start space-y-4 hover:shadow-blue-400 hover:-translate-y-2 transition-all duration-300 border border-gray-100 h-full hover:border-blue-300">
                        <div class="highlight-card">
                            <div class="icon-wrapper">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24"
                                    fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <!-- wrench -->
                                    <path d="M5 4a3 3 0 014 4L7 10l3 3-2 2-3-3-2 2a3 3 0 014-4" />
                                    <!-- small gear -->
                                    <circle cx="17" cy="17" r="2.3" />
                                    <path d="M17 13.5v1" />
                                    <path d="M17 19.5v1" />
                                    <path d="M13.5 17h1" />
                                    <path d="M19.5 17h1" />
                                    <path d="M14.4 14.4l.7.7" />
                                    <path d="M18.9 18.9l.7.7" />
                                    <path d="M14.4 19.6l.7-.7" />
                                    <path d="M18.9 15.1l.7-.7" />
                                </svg>
                            </div>
                            <h3>Resilience Engineering</h3>
                            <p>Hardening, backup/restore image perangkat, prosedur fail-safe, dan latihan tabletop/drill
                                terjadwal.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="bg-white">
            <div class="container">
                <div class="animated-section section-intro" style="margin-bottom: 3rem;">
                    <h2>Penjelasan Layanan</h2>
                </div>
                <div class="animate-on-scroll bg-slate-50 p-6 rounded-lg hover:bg-blue-50 transition-colors">
                    <h4 class="font-semibold text-lg mb-2 text-blue-700">Network Segmentation & Access Control</h4>
                    <p class="text-slate-600">Kami merancang zona & conduits untuk memisahkan layer enterprise, DMZ,
                        hingga cell/area
                        di lantai produksi. Diterapkan kontrol allow-list, jump server untuk remote maintenance,
                        one-way diode jika perlu, serta kebijakan least privilege untuk teknisi dan vendor.</p>
                </div>
                <div class="animate-on-scroll bg-slate-50 p-6 rounded-lg hover:bg-blue-50 transition-colors">
                    <h4 class="font-semibold text-lg mb-2 text-blue-700">Asset & Firmware Visibility</h4>
                    <p class="text-slate-600">Inventaris menyeluruh untuk PLC/DCS/HMI, firmware versi, modul I/O,
                        protokol, integrasi
                        vendor, hingga SBOM (bila tersedia). Tujuannya adalah visibilitas patch/firmware EOL/EOS
                        dan prioritas risk treatment tanpa mengganggu downtime produksi.</p>
                </div>
                <div class="animate-on-scroll bg-slate-50 p-6 rounded-lg hover:bg-blue-50 transition-colors">
                    <h4 class="font-semibold text-lg mb-2 text-blue-700">ICS-Aware Detection & Monitoring</h4>
                    <p class="text-slate-600">Kami aktifkan pemantauan pasif di span/tap untuk membaca protokol OT tanpa
                        menginjeksi
                        trafik. Use-case deteksi meliputi perubahan tak sah pada ladder logic, perubahan
                        setpoint kritikal, command injection, serta lateral movement dari IT ke OT. Alert
                        diperkaya dan diarahkan ke SOC/IR runbook khusus OT.</p>
                </div>
                <div class="animate-on-scroll bg-slate-50 p-6 rounded-lg hover:bg-blue-50 transition-colors">
                    <h4 class="font-semibold text-lg mb-2 text-blue-700">Secure Testing & Change Safety</h4>
                    <p class="text-slate-600">Semua aktivitas uji mematuhi plant-safe rules: prioritas read-only/passive
                        discovery, uji
                        intrusif hanya di digital twin/sandbox atau saat maintenance window, rate-limit ketat,
                        kill-switch, dan rollback plan. Perubahan konfigurasi divalidasi melalui peer review dan
                        MOC (Management of Change).</p>
                </div>
                <div class="animate-on-scroll bg-slate-50 p-6 rounded-lg hover:bg-blue-50 transition-colors">
                    <h4 class="font-semibold text-lg mb-2 text-blue-700">Resilience Engineering & Recovery</h4>
                    <p class="text-slate-600">Kami menyiapkan backup image perangkat/logic, golden config, verifikasi
                        restore, dan
                        prosedur fail-safe/fail-secure. Latihan pemulihan (tabletop/drill) memastikan SLA
                        RTO/RPO realistis untuk proses kritikal dan keselamatan kerja.</p>
                </div>
                <div class="animate-on-scroll bg-slate-50 p-6 rounded-lg hover:bg-blue-50 transition-colors">
                    <h4 class="font-semibold text-lg mb-2 text-blue-700">Governance & Compliance Mapping</h4>
                    <p class="text-slate-600">Pemetaan ke IEC 62443 (policies & procedures, technical security
                        requirements), NIST SP
                        800-82, serta referensi ISO 27019/NERC CIP (bila relevan sektor energi). Output berupa
                        gap analysis dan roadmap peningkatan yang terukur.</p>
                </div>
            </div>
            </div>
            </div>
            </div>
        </section>

        <section class="bg-light-blue">
            <div class="container">
                <div class="animated-section section-intro" style="margin-bottom: 4rem;">
                    <h2>Onboarding Singkat (5 Langkah)</h2>
                </div>
                <div class="onboarding-timeline">
                    <div class="timeline-item animated-section">
                        <div class="timeline-content-wrapper">
                            <div class="timeline-spacer"></div>
                            <div class="timeline-dot-wrapper">
                                <div class="timeline-dot">1</div>
                            </div>
                            <div class="timeline-card">
                                <p><span class="step-number">1.</span> Discovery & Crown Jewels – identifikasi
                                    proses/line paling kritikal dan dependensi.</p>
                            </div>
                        </div>
                    </div>
                    <div class="timeline-item animated-section">
                        <div class="timeline-content-wrapper">
                            <div class="timeline-spacer"></div>
                            <div class="timeline-dot-wrapper">
                                <div class="timeline-dot">2</div>
                            </div>
                            <div class="timeline-card">
                                <p><span class="step-number">2.</span> Asset & Topology Mapping – enkripsi & labeling
                                    aset, protokol, dan aliran data.</p>
                            </div>
                        </div>
                    </div>
                    <div class="timeline-item animated-section">
                        <div class="timeline-content-wrapper">
                            <div class="timeline-spacer"></div>
                            <div class="timeline-dot-wrapper">
                                <div class="timeline-dot">3</div>
                            </div>
                            <div class="timeline-card">
                                <p><span class="step-number">3.</span> Risk & Use-Case Definition – skenario IT→OT
                                    pivot, unauthorized logic change, ransomware di engineering workstation.</p>
                            </div>
                        </div>
                    </div>
                    <div class="timeline-item animated-section">
                        <div class="timeline-content-wrapper">
                            <div class="timeline-spacer"></div>
                            <div class="timeline-dot-wrapper">
                                <div class="timeline-dot">4</div>
                            </div>
                            <div class="timeline-card">
                                <p><span class="step-number">4.</span> Control Design & Tuning – segmentation, akses
                                    vendor, monitoring pasif, hardening, backup strategy.</p>
                            </div>
                        </div>
                    </div>
                    <div class="timeline-item animated-section">
                        <div class="timeline-content-wrapper">
                            <div class="timeline-spacer"></div>
                            <div class="timeline-dot-wrapper">
                                <div class="timeline-dot">5</div>
                            </div>
                            <div class="timeline-card">
                                <p><span class="step-number">5.</span> Tabletop & Go-Live – simulasi insiden, runbook IR
                                    OT, metrik, dan continuous improvement.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="bg-white">
            <div class="container">
                <div class="animated-section section-intro" style="margin-bottom: 3rem;">
                    <h2>Deliverables (Anda Terima)</h2>
                </div>
                <ul class="deliverables-list">
                    <li class="animated-section"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg><span>OT Asset Register & Topology Map (zona, conduits, dependensi proses).</span></li>
                    <li class="animated-section"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg><span>Secure Testing Plan (plant-safe), Rules of Engagement, dan kill-switch
                            matrix.</span></li>
                    <li class="animated-section"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg><span>IEC 62443/NIST 800-82 Gap Report + Roadmap 90–180 hari.</span></li>
                    <li class="animated-section"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg><span>Monitoring Use-Case Pack (deteksi protokol OT, perubahan logic, anomali
                            proses).</span></li>
                    <li class="animated-section"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg><span>Backup/Restore Playbook & Golden Config terverifikasi.</span></li>
                    <li class="animated-section"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg><span>Tabletop/Drill Report (lesson learned, perbaikan kontrol & prosedur).</span></li>
                </ul>
            </div>
        </section>
    </main>

  <!-- footer part start-->
    <footer class="footer-area">
     <?php include 'footer.php'; ?>
    </footer>
    <!-- footer part end-->

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const animatedSections = document.querySelectorAll('.animated-section');
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                root: null,
                rootMargin: '0px',
                threshold: 0.1
            });

            animatedSections.forEach(section => {
                observer.observe(section);
            });
        });
    </script>
</body>

</html>