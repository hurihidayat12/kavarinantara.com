<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Risiko Siber di Era AI - Kavari</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        primary: {
                            50: '#eef2ff',
                            100: '#e0e7ff',
                            200: '#c7d2fe',
                            300: '#a5b4fc',
                            400: '#818cf8',
                            500: '#6366f1', // Indigo-500
                            600: '#4f46e5', // Indigo-600
                            700: '#4338ca',
                            800: '#3730a3',
                            900: '#312e81',
                        }
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'fade-in-up': 'fadeInUp 0.8s ease-out forwards',
                        'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-20px)' },
                        },
                        fadeInUp: {
                            '0%': { opacity: '0', transform: 'translateY(20px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: #a5b4fc;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #4f46e5;
        }
    </style>
    <script type="importmap">
{
  "imports": {
    "lucide-react": "https://aistudiocdn.com/lucide-react@^0.554.0",
    "react": "https://aistudiocdn.com/react@^19.2.0",
    "react/": "https://aistudiocdn.com/react@^19.2.0/"
  }
}
</script>
</head>

<body class="bg-white text-slate-800">
        <!-- header bagian -->
        <header class="main_menu">
        <?php include 'header.php'; ?>
        </header>
        <!-- header finish -->
    
<main>
    <!-- Hero Section -->
    <section class="relative py-10 md:py-10 overflow-hidden bg-gradient-to-b from-white via-indigo-50/40 to-white">
        <!-- Blobs -->
        <div
            class="absolute top-20 right-0 w-[500px] h-[500px] bg-indigo-100 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-float">
        </div>
        <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-blue-100 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-float"
            style="animation-delay: 2s;"></div>

        <!-- Wider Container -->
        <div class="w-full max-w-[95%] mx-auto px-4 lg:px-8 grid md:grid-cols-2 gap-16 items-center relative z-10">
            <!-- Text Content -->
            <div class="space-y-8 animate-fade-in-up order-2 md:order-1">
                <div
                    class="inline-flex items-center gap-2 px-3 py-1 rounded-sm bg-indigo-50 border border-indigo-100 text-indigo-700 text-xs font-mono uppercase tracking-wider">
                    <span class="relative flex h-2 w-2">
                        <span
                            class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-indigo-500"></span>
                    </span>
                    AI Security Insight v1.0
                </div>

                <h1 class="text-5xl md:text-6xl lg:text-7xl font-extrabold text-slate-900 leading-[1.1]">
                    Mengelola Risiko <br />
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-blue-500">
                        Siber di Era AI
                    </span>
                </h1>

                <p class="text-xl text-slate-600 max-w-2xl leading-relaxed border-l-4 border-indigo-500 pl-6">
                    Otomatisasi dan efisiensi AI membawa ancaman baru. Pahami cara melindungi organisasi dari manipulasi
                    data, deepfake, dan serangan adversarial.
                </p>

                <div class="flex flex-wrap gap-4 pt-4">
                    <a href="#risks"
                        class="flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-4 rounded-lg font-semibold transition-all shadow-lg shadow-indigo-200 hover:shadow-indigo-300 transform hover:-translate-y-1">
                        Pelajari Risikonya
                        <i data-lucide="chevron-down" class="w-5 h-5"></i>
                    </a>
                </div>
            </div>

            <!-- Image Content (Small & Contained) -->
            <div class="order-1 md:order-2 relative flex items-center justify-center animate-fade-in-up"
                style="animation-delay: 0.2s;">
                <div
                    class="relative w-full max-w-sm aspect-square rounded-2xl overflow-hidden shadow-2xl ring-1 ring-slate-900/5 transform rotate-2 hover:rotate-0 transition-transform duration-500 bg-slate-900 group">
                    <!-- Abstract Visual -->
                    <div class="absolute inset-0 bg-slate-950 flex items-center justify-center">
                        <div
                            class="absolute inset-0 opacity-20 bg-[radial-gradient(ellipse_at_center,_var(--tw-gradient-stops))] from-indigo-900 via-slate-900 to-black">
                        </div>

                        <!-- Neural Network Animation -->
                        <div class="relative grid grid-cols-3 gap-6 opacity-80">
                            <div
                                class="w-12 h-12 rounded-full bg-indigo-500/20 border border-indigo-500/50 flex items-center justify-center animate-pulse">
                                <i data-lucide="brain" class="text-indigo-400 w-6 h-6"></i>
                            </div>
                            <div
                                class="w-12 h-12 rounded-full bg-blue-500/20 border border-blue-500/50 flex items-center justify-center animate-pulse delay-75">
                                <i data-lucide="network" class="text-blue-400 w-6 h-6"></i>
                            </div>
                            <div
                                class="w-12 h-12 rounded-full bg-red-500/20 border border-red-500/50 flex items-center justify-center animate-pulse delay-150">
                                <i data-lucide="shield-alert" class="text-red-400 w-6 h-6"></i>
                            </div>
                            <!-- Connecting lines simulated -->
                            <div class="absolute top-1/2 left-0 w-full h-0.5 bg-indigo-500/20 -z-10"></div>
                            <div class="absolute left-1/2 top-0 w-0.5 h-full bg-indigo-500/20 -z-10"></div>
                        </div>
                    </div>

                    <div
                        class="absolute bottom-6 left-6 right-6 bg-white/10 backdrop-blur-md border border-white/10 p-4 rounded-lg text-white">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-mono text-indigo-200">System Status</span>
                            <span class="flex h-2 w-2 rounded-full bg-green-400"></span>
                        </div>
                        <div class="text-sm font-bold">Monitoring AI Models...</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Context/Intro Section -->
    <section class="py-16 bg-white border-b border-slate-100">
        <div class="w-full max-w-[95%] mx-auto px-4 lg:px-8">
            <div class="max-w-5xl">
                <h2 class="text-3xl font-semibold text-slate-800 mb-6">Peluang vs Ancaman</h2>
                <p class="text-slate-600 leading-relaxed text-xl font-light">
                    Era kecerdasan buatan (AI) membawa banyak peluang—otomatisasi, analitik cepat, peningkatan
                    efisiensi, dan pengambilan keputusan yang lebih cerdas. Namun, seiring meningkatnya adopsi AI,
                    muncul pula <span class="text-indigo-600 font-bold">risiko siber baru yang jauh lebih
                        kompleks</span> dibanding sebelumnya.
                </p>
            </div>
        </div>
    </section>

    <!-- 5 Major Risks Grid (Full Width Feel) -->
    <section id="risks" class="py-24 bg-slate-50">
        <div class="w-full max-w-[95%] mx-auto px-4 lg:px-8">
            <div class="mb-16">
                <span class="text-indigo-600 font-bold tracking-wide text-sm uppercase mb-2 block">Identifikasi
                    Ancaman</span>
                <h2 class="text-4xl font-bold text-slate-900 mb-4">5 Risiko Utama di Era AI</h2>
                <p class="text-slate-600 text-lg max-w-3xl">
                    Memahami vektor serangan baru yang menargetkan integritas model dan data pelatihan.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-6">
                <!-- Risk 1 -->
                <div
                    class="bg-white rounded-xl p-6 border border-slate-200 hover:border-indigo-400 hover:shadow-xl transition-all group flex flex-col">
                    <div
                        class="w-12 h-12 bg-red-50 rounded-lg flex items-center justify-center text-red-600 mb-6 group-hover:scale-110 transition-transform">
                        <i data-lucide="database-zap" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-3">1. Data Poisoning</h3>
                    <p class="text-slate-600 text-sm mb-4 leading-relaxed flex-grow">
                        Penyerang memasukkan data palsu ke dataset pelatihan, menyebabkan model menjadi bias atau output
                        keliru.
                    </p>
                    <div class="mt-auto pt-4 border-t border-slate-50 text-xs text-red-500 font-medium">
                        Dampak: Keputusan tidak akurat.
                    </div>
                </div>

                <!-- Risk 2 -->
                <div
                    class="bg-white rounded-xl p-6 border border-slate-200 hover:border-indigo-400 hover:shadow-xl transition-all group flex flex-col">
                    <div
                        class="w-12 h-12 bg-orange-50 rounded-lg flex items-center justify-center text-orange-600 mb-6 group-hover:scale-110 transition-transform">
                        <i data-lucide="bot" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-3">2. Gen-AI Abuse</h3>
                    <p class="text-slate-600 text-sm mb-4 leading-relaxed flex-grow">
                        Phishing realistis, deepfake identitas, atau malware otomatis via prompt engineering.
                    </p>
                    <div class="mt-auto pt-4 border-t border-slate-50 text-xs text-orange-500 font-medium">
                        Dampak: Eskalasi serangan.
                    </div>
                </div>

                <!-- Risk 3 -->
                <div
                    class="bg-white rounded-xl p-6 border border-slate-200 hover:border-indigo-400 hover:shadow-xl transition-all group flex flex-col">
                    <div
                        class="w-12 h-12 bg-yellow-50 rounded-lg flex items-center justify-center text-yellow-600 mb-6 group-hover:scale-110 transition-transform">
                        <i data-lucide="lock-open" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-3">3. Data Leakage</h3>
                    <p class="text-slate-600 text-sm mb-4 leading-relaxed flex-grow">
                        Data sensitif bocor saat pelatihan atau melalui <em>inference attack</em> menebak data asli dari
                        output.
                    </p>
                    <div class="mt-auto pt-4 border-t border-slate-50 text-xs text-yellow-500 font-medium">
                        Dampak: Pelanggaran privasi.
                    </div>
                </div>

                <!-- Risk 4 -->
                <div
                    class="bg-white rounded-xl p-6 border border-slate-200 hover:border-indigo-400 hover:shadow-xl transition-all group flex flex-col">
                    <div
                        class="w-12 h-12 bg-purple-50 rounded-lg flex items-center justify-center text-purple-600 mb-6 group-hover:scale-110 transition-transform">
                        <i data-lucide="code-2" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-3">4. Model Hacking</h3>
                    <p class="text-slate-600 text-sm mb-4 leading-relaxed flex-grow">
                        Manipulasi input yang tampak normal (adversarial attack) untuk mengelabui deteksi model.
                    </p>
                    <div class="mt-auto pt-4 border-t border-slate-50 text-xs text-purple-500 font-medium">
                        Dampak: Kegagalan sistem.
                    </div>
                </div>

                <!-- Risk 5 -->
                <div
                    class="bg-white rounded-xl p-6 border border-slate-200 hover:border-indigo-400 hover:shadow-xl transition-all group flex flex-col">
                    <div
                        class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center text-blue-600 mb-6 group-hover:scale-110 transition-transform">
                        <i data-lucide="activity" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-3">5. Risiko Operasional</h3>
                    <p class="text-slate-600 text-sm mb-4 leading-relaxed flex-grow">
                        Ketergantungan berlebihan, downtime model, dan kerentanan pada rantai pasokan AI.
                    </p>
                    <div class="mt-auto pt-4 border-t border-slate-50 text-xs text-blue-500 font-medium">
                        Dampak: Gangguan layanan.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Strategies Section (Wide Layout - Grid adapted to full width) -->
    <section id="strategies" class="py-24 bg-white">
        <div class="w-full max-w-[95%] mx-auto px-4 lg:px-8">
            <div class="mb-12">
                <h2 class="text-4xl font-bold text-slate-900 mb-6">Strategi Mengelola Risiko</h2>
                <p class="text-slate-600 leading-relaxed text-lg max-w-4xl">
                    Organisasi tidak bisa hanya mengandalkan keamanan tradisional. Diperlukan pendekatan spesifik untuk
                    mengamankan siklus hidup AI (AI Lifecycle). Berikut 5 strategi kunci yang harus diterapkan.
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Strategy 1 -->
                <div
                    class="flex flex-col gap-4 p-6 rounded-2xl bg-indigo-50/50 hover:bg-indigo-50 transition-colors border border-indigo-50 hover:border-indigo-100">
                    <div
                        class="w-14 h-14 rounded-2xl bg-white shadow-sm flex items-center justify-center text-indigo-600 flex-shrink-0">
                        <i data-lucide="file-check" class="w-7 h-7"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-900 text-xl mb-2">Governance & Kebijakan</h4>
                        <p class="text-slate-600">Tetapkan kebijakan penggunaan AI, proses evaluasi risiko model, dan
                            standar etika yang jelas untuk kepatuhan.</p>
                    </div>
                </div>

                <!-- Strategy 2 -->
                <div
                    class="flex flex-col gap-4 p-6 rounded-2xl bg-indigo-50/50 hover:bg-indigo-50 transition-colors border border-indigo-50 hover:border-indigo-100">
                    <div
                        class="w-14 h-14 rounded-2xl bg-white shadow-sm flex items-center justify-center text-indigo-600 flex-shrink-0">
                        <i data-lucide="shield-check" class="w-7 h-7"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-900 text-xl mb-2">Keamanan Data</h4>
                        <p class="text-slate-600">Enkripsi data pelatihan, masking/pseudonimisasi data sensitif, dan
                            terapkan RBAC yang ketat.</p>
                    </div>
                </div>

                <!-- Strategy 3 -->
                <div
                    class="flex flex-col gap-4 p-6 rounded-2xl bg-indigo-50/50 hover:bg-indigo-50 transition-colors border border-indigo-50 hover:border-indigo-100">
                    <div
                        class="w-14 h-14 rounded-2xl bg-white shadow-sm flex items-center justify-center text-indigo-600 flex-shrink-0">
                        <i data-lucide="sword" class="w-7 h-7"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-900 text-xl mb-2">Adversarial Testing</h4>
                        <p class="text-slate-600">Rutin uji ketahanan model terhadap poisoning, prompt attack, dan
                            manipulasi input (Red Teaming for AI).</p>
                    </div>
                </div>

                <!-- Strategy 4 -->
                <div
                    class="flex flex-col gap-4 p-6 rounded-2xl bg-indigo-50/50 hover:bg-indigo-50 transition-colors border border-indigo-50 hover:border-indigo-100">
                    <div
                        class="w-14 h-14 rounded-2xl bg-white shadow-sm flex items-center justify-center text-indigo-600 flex-shrink-0">
                        <i data-lucide="monitor-check" class="w-7 h-7"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-900 text-xl mb-2">Monitoring Berkelanjutan</h4>
                        <p class="text-slate-600">Pantau performa model, logging aktivitas API, dan deteksi anomali pada
                            output AI secara real-time.</p>
                    </div>
                </div>

                <!-- Strategy 5 -->
                <div
                    class="flex flex-col gap-4 p-6 rounded-2xl bg-indigo-50/50 hover:bg-indigo-50 transition-colors border border-indigo-50 hover:border-indigo-100">
                    <div
                        class="w-14 h-14 rounded-2xl bg-white shadow-sm flex items-center justify-center text-indigo-600 flex-shrink-0">
                        <i data-lucide="users-round" class="w-7 h-7"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-900 text-xl mb-2">Human-in-the-Loop</h4>
                        <p class="text-slate-600">Manusia harus tetap mengawasi keputusan krusial (finansial, keamanan)
                            untuk mencegah kesalahan fatal otomatisasi.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

        <!-- footer part start-->
        <footer class="footer-area">
        <?php include 'footer.php'; ?>
        </footer>
        <!-- footer part end-->
    
        <!-- Interactive Scripts -->

    <script>
        // Initialize Icons
        lucide.createIcons();

        // Mobile Menu Logic
        const menuButton = document.getElementById('menuButton');
        const mobileMenu = document.getElementById('mobileMenu');

        if (menuButton && mobileMenu) {
            menuButton.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
            });
        }

        // Company Accordion Logic (Mobile)
        const companyToggle = document.getElementById('companyToggle');
        const companyMenu = document.getElementById('companyMenu');
        const companyArrow = document.getElementById('companyArrow');

        if (companyToggle && companyMenu && companyArrow) {
            companyToggle.addEventListener('click', () => {
                companyMenu.classList.toggle('hidden');
                companyMenu.classList.toggle('flex');
                companyArrow.classList.toggle('rotate-180');
            });
        }
    </script>
</body>

</html>