<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Assessment Services | Identifikasi Risiko Proaktif</title>
    <meta name="description"
        content="Identifikasi risiko sebelum penyerang melakukannya lewat kombinasi Vulnerability Assessments, Asset Inventory, dan Security Posture Reviews.">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="canonical" href="https://www.kavari.example/">
    <link rel="stylesheet" href="style/style.css">
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
    <style>
        /* Simple smooth scroll */
        html {
            scroll-behavior: smooth;
        }

        /* Animasi saat scroll */
        .animate-on-scroll {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.8s ease-out, transform 0.8s ease-out;
        }

        .animate-on-scroll.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        .timeline-item:nth-child(odd) .timeline-content {
            text-align: right;
            padding-right: 2rem;
        }

        .timeline-item:nth-child(even) .timeline-content {
            order: 2;
            text-align: left;
            padding-left: 2rem;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800 font-sans">

     <!-- header bagian -->
   <header class="main_menu">
     <?php include 'header.php'; ?>
    </header>
<!-- header finish -->

    <main>
        <!-- Hero Section -->
        <section class="relative bg-cover bg-center text-white py-32 px-6"
            style="background-image: url('https://images.unsplash.com/photo-1558591710-4b4a1ae0f04d?q=80&w=1887&auto=format&fit=crop');">
            <div class="absolute inset-0 bg-blue-900/70"></div>
            <div class="relative container mx-auto text-center z-10">
                <div class="animate-on-scroll">
                    <h1 class="text-4xl md:text-6xl font-extrabold leading-tight mb-4 tracking-tight">
                        Assessment Services
                    </h1>
                    <p class="text-lg md:text-2xl font-light text-blue-100 max-w-3xl mx-auto">
                        Identifikasi risiko sebelum penyerang melakukannya. Kami memberikan visibilitas aset, temuan
                        tervalidasi, dan rencana perbaikan yang realistis.
                    </p>
                    <a href="#services"
                        class="mt-8 inline-block bg-white text-blue-700 font-bold py-3 px-8 rounded-full shadow-lg hover:bg-blue-100 transition-transform transform hover:scale-105 duration-300">

                    </a>
                </div>
            </div>
        </section>

        <!-- Why Important Section -->
        <section id="why-important" class="py-20 bg-gray-50">
            <div class="container mx-auto px-6">
                <div class="animate-on-scroll text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-800">Mengapa Ini Penting?</h2>
                    <p class="text-lg text-gray-600 mt-2 max-w-2xl mx-auto">Lindungi aset digital Anda dengan proaktif
                        dan penuhi standar kepatuhan dengan mudah.</p>
                    <div class="mt-4 w-24 h-1 bg-blue-600 mx-auto rounded"></div>
                </div>

                <div class="flex flex-wrap lg:flex-nowrap items-center gap-12">
                    <div class="w-full lg:w-1/2">
                        <div class="animate-on-scroll">
                            <img src="https://images.unsplash.com/photo-1521791136064-7986c2920216?q=80&w=2069&auto=format&fit=crop"
                                alt="Tim Profesional Keamanan Siber"
                                class="rounded-lg shadow-2xl object-cover w-full h-full" />
                        </div>
                    </div>
                    <div class="w-full lg:w-1/2 space-y-8">
                        <div class="animate-on-scroll flex items-start">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-500 mr-3 flex-shrink-0"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <div>
                                <h3 class="text-xl font-semibold text-gray-800">Deteksi Dini & Prioritisasi</h3>
                                <p class="text-gray-600 mt-1">Risiko diperingkat berdasarkan severity, likelihood, dan
                                    dampak bisnis.</p>
                            </div>
                        </div>
                        <div class="animate-on-scroll flex items-start">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-500 mr-3 flex-shrink-0"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <div>
                                <h3 class="text-xl font-semibold text-gray-800">Siap Audit</h3>
                                <p class="text-gray-600 mt-1">Evidensi yang rapi untuk ISO/IEC 27001, NIST CSF, dan
                                    regulasi lokal.</p>
                            </div>
                        </div>
                        <div class="animate-on-scroll flex items-start">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-500 mr-3 flex-shrink-0"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <div>
                                <h3 class="text-xl font-semibold text-gray-800">Efisiensi Biaya</h3>
                                <p class="text-gray-600 mt-1">Kontrol tepat sasaran; kurangi pemborosan pada “nice to
                                    have”.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Services Scope Section -->
        <section id="services" class="py-20 bg-white">
            <div class="container mx-auto px-6">
                <div class="animate-on-scroll text-center mb-16">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-800">Cakupan Layanan Kami</h2>
                    <p class="text-lg text-gray-600 mt-2 max-w-2xl mx-auto">Pendekatan komprehensif untuk keamanan siber
                        dari berbagai sudut.</p>
                    <div class="mt-4 w-24 h-1 bg-blue-600 mx-auto rounded"></div>
                </div>
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-10">
                    <div class="animate-on-scroll">
                        <div
                            class="bg-white rounded-xl shadow-lg p-6 flex flex-col items-start space-y-4 hover:shadow-blue-400 hover:-translate-y-2 transition-all duration-300 border border-gray-100 h-full hover:border-blue-300">
                            <div class="mb-6"><svg class="h-8 w-8 text-blue-500" stroke-width="1.5" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                                </svg></div>
                            <h3 class="text-2xl font-bold text-gray-800 mb-4">Vulnerability Assessments</h3>
                            <ul class="space-y-3 text-gray-600 list-disc list-inside flex-grow">
                                <li>Automated scanning + manual validation.</li>
                                <li>Pemetaan CVE/CVSS, exploitability, business impact.</li>
                                <li>Rekomendasi patching/hardening yang jelas.</li>
                                <li>Opsi authenticated scan untuk cek konfigurasi internal.</li>
                            </ul>
                        </div>
                    </div>
                    <div class="animate-on-scroll">
                        <div
                            class="bg-white rounded-xl shadow-lg p-6 flex flex-col items-start space-y-4 hover:shadow-blue-400 hover:-translate-y-2 transition-all duration-300 border border-gray-100 h-full hover:border-blue-300">
                            <div class="mb-6"><svg class="h-8 w-8 text-blue-500" stroke-width="1.5" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                                </svg></div>
                            <h3 class="text-2xl font-bold text-gray-800 mb-4">Asset Inventory</h3>
                            <ul class="space-y-3 text-gray-600 list-disc list-inside flex-grow">
                                <li>Inventaris hardware, software, akun, data, & integrasi.</li>
                                <li>Tagging kritikalitas & deteksi shadow IT.</li>
                                <li>Penandaan end-of-life & unsupported software.</li>
                            </ul>
                        </div>
                    </div>
                    <div class="animate-on-scroll">
                        <div
                            class="bg-white rounded-xl shadow-lg p-6 flex flex-col items-start space-y-4 hover:shadow-blue-400 hover:-translate-y-2 transition-all duration-300 border border-gray-100 h-full hover:border-blue-300">
                            <div class="mb-6"><svg class="h-8 w-8 text-blue-500" stroke-width="1.5" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg></div>
                            <h3 class="text-2xl font-bold text-gray-800 mb-4">Security Posture Review</h3>
                            <ul class="space-y-3 text-gray-600 list-disc list-inside flex-grow">
                                <li>Policy & control review (IAM, SIEM, Backup/DR, dll).</li>
                                <li>Configuration review pada cloud/on-prem.</li>
                                <li>Verifikasi bukti via walkthrough, sampling, dan tabletop.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Methodology Section -->
        <section class="py-20 bg-gray-50">
            <div class="container mx-auto px-6">
                <div class="animate-on-scroll text-center mb-16">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-800">Metodologi Terstruktur Kami</h2>
                    <p class="text-lg text-gray-600 mt-2">Proses yang sistematis dan transparan dari awal hingga akhir.
                    </p>
                    <div class="mt-4 w-24 h-1 bg-blue-600 mx-auto rounded"></div>
                </div>
                <div class="relative max-w-2xl mx-auto">
                    <div class="absolute left-1/2 transform -translate-x-1/2 h-full w-0.5 bg-blue-200"></div>
                    <div class="animate-on-scroll mb-8 flex justify-between items-center w-full timeline-item">
                        <div class="w-1/2 pr-8 text-right timeline-content">
                            <p class="text-lg font-semibold text-gray-700">Scoping & ROE: Ruang lingkup, akses, jadwal.
                            </p>
                        </div>
                        <div class="z-10 flex items-center order-1">
                            <div
                                class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold shadow-lg">
                                1</div>
                        </div>
                    </div>
                    <div class="animate-on-scroll mb-8 flex justify-between items-center w-full timeline-item">
                        <div class="w-1/2 pl-8 text-left order-2 timeline-content">
                            <p class="text-lg font-semibold text-gray-700">Discovery & Inventory: Pemetaan aset &
                                eksposur.</p>
                        </div>
                        <div class="z-10 flex items-center order-1">
                            <div
                                class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold shadow-lg">
                                2</div>
                        </div>
                    </div>
                    <div class="animate-on-scroll mb-8 flex justify-between items-center w-full timeline-item">
                        <div class="w-1/2 pr-8 text-right timeline-content">
                            <p class="text-lg font-semibold text-gray-700">Scanning & Validation: Gabungan
                                otomatis-manual.</p>
                        </div>
                        <div class="z-10 flex items-center order-1">
                            <div
                                class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold shadow-lg">
                                3</div>
                        </div>
                    </div>
                    <div class="animate-on-scroll mb-8 flex justify-between items-center w-full timeline-item">
                        <div class="w-1/2 pl-8 text-left order-2 timeline-content">
                            <p class="text-lg font-semibold text-gray-700">Posture Assessment: Kebijakan, arsitektur,
                                konfigurasi.</p>
                        </div>
                        <div class="z-10 flex items-center order-1">
                            <div
                                class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold shadow-lg">
                                4</div>
                        </div>
                    </div>
                    <div class="animate-on-scroll mb-8 flex justify-between items-center w-full timeline-item">
                        <div class="w-1/2 pr-8 text-right timeline-content">
                            <p class="text-lg font-semibold text-gray-700">Risk Rating & Prioritization: CVSS + konteks
                                bisnis.</p>
                        </div>
                        <div class="z-10 flex items-center order-1">
                            <div
                                class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold shadow-lg">
                                5</div>
                        </div>
                    </div>
                    <div class="animate-on-scroll mb-8 flex justify-between items-center w-full timeline-item">
                        <div class="w-1/2 pl-8 text-left order-2 timeline-content">
                            <p class="text-lg font-semibold text-gray-700">Reporting & Remediation Plan: Temuan, fix
                                guides, ETA.</p>
                        </div>
                        <div class="z-10 flex items-center order-1">
                            <div
                                class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold shadow-lg">
                                6</div>
                        </div>
                    </div>
                    <div class="animate-on-scroll mb-8 flex justify-between items-center w-full timeline-item">
                        <div class="w-1/2 pr-8 text-right timeline-content">
                            <p class="text-lg font-semibold text-gray-700">Retest (opsional): Verifikasi perbaikan &
                                update risiko.</p>
                        </div>
                        <div class="z-10 flex items-center order-1">
                            <div
                                class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold shadow-lg">
                                7</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Deliverables Section -->
        <section class="py-20 bg-white">
            <div class="container mx-auto px-6">
                <div class="animate-on-scroll text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-800">Deliverables (Yang Anda Terima)</h2>
                    <p class="text-lg text-gray-600 mt-2">Laporan komprehensif yang dapat ditindaklanjuti untuk semua
                        tingkatan.</p>
                    <div class="mt-4 w-24 h-1 bg-blue-600 mx-auto rounded"></div>
                </div>
                <div class="max-w-4xl mx-auto">
                    <div class="grid sm:grid-cols-2 gap-8">
                        <div class="animate-on-scroll">
                            <div class="bg-gray-50 p-6 rounded-lg shadow-sm hover:bg-blue-50 transition-colors">
                                <p class="font-semibold text-gray-700">Executive Brief (ringkas, visual, business
                                    impact)</p>
                            </div>
                        </div>
                        <div class="animate-on-scroll">
                            <div class="bg-gray-50 p-6 rounded-lg shadow-sm hover:bg-blue-50 transition-colors">
                                <p class="font-semibold text-gray-700">Technical Report (detail temuan, bukti, langkah
                                    perbaikan)</p>
                            </div>
                        </div>
                        <div class="animate-on-scroll">
                            <div class="bg-gray-50 p-6 rounded-lg shadow-sm hover:bg-blue-50 transition-colors">
                                <p class="font-semibold text-gray-700">Asset Register (CSV/XLSX) dengan owner &
                                    klasifikasi</p>
                            </div>
                        </div>
                        <div class="animate-on-scroll">
                            <div class="bg-gray-50 p-6 rounded-lg shadow-sm hover:bg-blue-50 transition-colors">
                                <p class="font-semibold text-gray-700">Risk Heatmap & Roadmap 90–180 hari</p>
                            </div>
                        </div>
                        <div class="animate-on-scroll">
                            <div class="bg-gray-50 p-6 rounded-lg shadow-sm hover:bg-blue-50 transition-colors">
                                <p class="font-semibold text-gray-700">Retest Report (opsional): status perbaikan</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- KPIs Section -->
        <section class="py-20 bg-gray-50">
            <div class="container mx-auto px-6">
                <div class="animate-on-scroll text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-800">KPI yang Dipantau</h2>
                    <p class="text-lg text-gray-600 mt-2">Mengukur keberhasilan dan peningkatan postur keamanan Anda.
                    </p>
                    <div class="mt-4 w-24 h-1 bg-blue-600 mx-auto rounded"></div>
                </div>
                <div class="max-w-3xl mx-auto space-y-4">
                    <div class="animate-on-scroll bg-white p-4 rounded-lg shadow-md flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-500 mr-3 flex-shrink-0"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="text-gray-700">MTTR kerentanan kritikal menurun.</span>
                    </div>
                    <div class="animate-on-scroll bg-white p-4 rounded-lg shadow-md flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-500 mr-3 flex-shrink-0"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="text-gray-700">Patch compliance ≥95% untuk aset kritikal.</span>
                    </div>
                    <div class="animate-on-scroll bg-white p-4 rounded-lg shadow-md flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-500 mr-3 flex-shrink-0"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="text-gray-700">Coverage inventory ≥98% aset teridentifikasi.</span>
                    </div>
                    <div class="animate-on-scroll bg-white p-4 rounded-lg shadow-md flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-500 mr-3 flex-shrink-0"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="text-gray-700">Pengurangan external exposure (port/service tak perlu).</span>
                    </div>
                    <div class="animate-on-scroll bg-white p-4 rounded-lg shadow-md flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-500 mr-3 flex-shrink-0"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="text-gray-700">Kenaikan posture score dalam 3–6 bulan.</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Common Findings Section -->
        <section class="py-20 bg-white">
            <div class="container mx-auto px-6">
                <div class="animate-on-scroll text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-800">Contoh Temuan Umum</h2>
                    <p class="text-lg text-gray-600 mt-2">Beberapa masalah umum yang sering kami temukan dan perbaiki.
                    </p>
                    <div class="mt-4 w-24 h-1 bg-blue-600 mx-auto rounded"></div>
                </div>
                <div class="flex flex-col md:flex-row items-center gap-12">
                    <div class="md:w-1/2 w-full space-y-4">
                        <div class="animate-on-scroll flex items-start"><svg xmlns="http://www.w3.org/2000/svg"
                                class="h-6 w-6 text-blue-500 mr-3 flex-shrink-0" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg><span class="text-gray-700">Outdated/EOL software dan library.</span></div>
                        <div class="animate-on-scroll flex items-start"><svg xmlns="http://www.w3.org/2000/svg"
                                class="h-6 w-6 text-blue-500 mr-3 flex-shrink-0" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg><span class="text-gray-700">IAM lemah (tanpa MFA, privilese berlebihan).</span></div>
                        <div class="animate-on-scroll flex items-start"><svg xmlns="http://www.w3.org/2000/svg"
                                class="h-6 w-6 text-blue-500 mr-3 flex-shrink-0" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg><span class="text-gray-700">Public exposure tak perlu (portal admin, default
                                creds).</span></div>
                        <div class="animate-on-scroll flex items-start"><svg xmlns="http://www.w3.org/2000/svg"
                                class="h-6 w-6 text-blue-500 mr-3 flex-shrink-0" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg><span class="text-gray-700">Backup/DR tidak teruji; RTO/RPO tidak realistis.</span>
                        </div>
                        <div class="animate-on-scroll flex items-start"><svg xmlns="http://www.w3.org/2000/svg"
                                class="h-6 w-6 text-blue-500 mr-3 flex-shrink-0" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg><span class="text-gray-700">Logging tidak terpusat/retensi pendek.</span></div>
                    </div>
                    <div class="md:w-1/2 w-full">
                        <div class="animate-on-scroll">
                            <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?q=80&w=2070&auto=format&fit=crop"
                                alt="Dasbor Keamanan" class="rounded-lg shadow-xl w-full h-full object-cover" />
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Timeline Section -->
        <section class="py-20 bg-gray-50">
            <div class="container mx-auto px-6">
                <div class="animate-on-scroll text-center mb-16">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-800">Timeline Khas Proyek</h2>
                    <p class="text-lg text-gray-600 mt-2">Proses efisien dalam tiga minggu. Penyesuaian mungkin
                        diperlukan.</p>
                    <div class="mt-4 w-24 h-1 bg-blue-600 mx-auto rounded"></div>
                </div>
                <div class="grid md:grid-cols-3 gap-8 text-center">
                    <div class="animate-on-scroll">
                        <div class="bg-white p-8 rounded-lg shadow-lg border-t-4 border-blue-500 h-full">
                            <h3 class="text-2xl font-bold text-blue-600 mb-3">Minggu 1</h3>
                            <p class="text-gray-600">Scoping, discovery, inventory, initial scans.</p>
                        </div>
                    </div>
                    <div class="animate-on-scroll">
                        <div class="bg-white p-8 rounded-lg shadow-lg border-t-4 border-blue-500 h-full">
                            <h3 class="text-2xl font-bold text-blue-600 mb-3">Minggu 2</h3>
                            <p class="text-gray-600">Validasi manual, posture review, risk rating.</p>
                        </div>
                    </div>
                    <div class="animate-on-scroll">
                        <div class="bg-white p-8 rounded-lg shadow-lg border-t-4 border-blue-500 h-full">
                            <h3 class="text-2xl font-bold text-blue-600 mb-3">Minggu 3</h3>
                            <p class="text-gray-600">Laporan final, remediation workshop, retest ringan (opsional).</p>
                        </div>
                    </div>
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
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.1
        });

        animatedElements.forEach(el => {
            observer.observe(el);
        });
    </script>
</body>

</html>

?>