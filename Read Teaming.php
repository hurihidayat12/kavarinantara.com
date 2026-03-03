<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Red Teaming Best Practice - Kavari</title>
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
                        // Mapping 'primary' to 'indigo' to match the new Header/Footer with existing content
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

<body class="bg-white text-slate-900 antialiased selection:bg-indigo-100 selection:text-indigo-900">

    <!-- header bagian -->
   <header class="main_menu">
     <?php include 'header.php'; ?>
    </header>
    <!-- header finish -->

    <!-- Hero Section (Red Teaming Content) -->
    <section class="relative py-10 md:py-10 overflow-hidden bg-gradient-to-b from-white via-indigo-50/30 to-white">
        <!-- Blobs -->
        <div
            class="absolute top-20 right-0 w-[400px] h-[400px] bg-indigo-100 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-float">
        </div>
        <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-blue-100 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-float"
            style="animation-delay: 2s;"></div>

        <div class="max-w-7xl mx-auto px-6 w-full grid md:grid-cols-2 gap-12 items-center relative z-10">
            <div class="space-y-8 animate-fade-in-up order-2 md:order-1">
                <div
                    class="inline-flex items-center gap-2 px-3 py-1 rounded-sm bg-indigo-50 border border-indigo-100 text-indigo-700 text-xs font-mono uppercase tracking-wider">
                    <span class="relative flex h-2 w-2">
                        <span
                            class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-indigo-500"></span>
                    </span>
                    Cyber Security Assurance
                </div>

                <h1 class="text-5xl md:text-6xl lg:text-7xl font-extrabold text-slate-900 leading-[1.1]">
                    Red Teaming <br />
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-blue-500">
                        Best Practice
                    </span>
                </h1>

                <p class="text-lg text-slate-600 max-w-lg leading-relaxed border-l-4 border-indigo-500 pl-6">
                    Pendekatan modern dalam simulasi serangan untuk menguji ketahanan keamanan Anda.
                    Melampaui penetration testing biasa dengan strategi adversary sungguhan.
                </p>

                <div class="flex flex-wrap gap-4">
                    <a href="#practices"
                        class="flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-3.5 rounded-lg font-semibold transition-all shadow-lg shadow-indigo-200 hover:shadow-indigo-300 transform hover:-translate-y-1">
                        Pelajari Strategi
                        <i data-lucide="chevron-down" class="w-5 h-5"></i>
                    </a>
                </div>
            </div>

            <div class="order-1 md:order-2 relative flex items-center justify-center animate-fade-in-up"
                style="animation-delay: 0.2s;">
                <!-- Resized Image Container -->
                <div
                    class="relative w-full max-w-md h-[300px] md:h-[350px] rounded-xl overflow-hidden shadow-2xl ring-1 ring-slate-900/5 transform rotate-2 hover:rotate-0 transition-transform duration-500">
                    <img src="assets/red teaming.png" alt="Cyber Security Operations"
                        class="w-full h-full object-cover">
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-indigo-900/80 to-transparent flex flex-col justify-end p-6">
                        <div class="bg-white/10 backdrop-blur-md border border-white/20 p-3 rounded-lg text-white">
                            <div class="flex items-center gap-2 mb-2">
                                <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
                                <p class="font-mono text-xs text-indigo-200">System Status: Compromised</p>
                            </div>
                            <div class="w-full bg-white/20 h-1 rounded-full overflow-hidden">
                                <div class="bg-indigo-400 h-full w-3/4"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Decorative dots -->
                <div class="absolute -bottom-6 -right-6 w-24 h-24 opacity-50">
                    <div class="grid grid-cols-6 gap-2">
                        <div class="w-1 h-1 bg-indigo-400 rounded-full"></div>
                        <div class="w-1 h-1 bg-indigo-400 rounded-full"></div>
                        <div class="w-1 h-1 bg-indigo-400 rounded-full"></div>
                        <div class="w-1 h-1 bg-indigo-400 rounded-full"></div>
                        <div class="w-1 h-1 bg-indigo-400 rounded-full"></div>
                        <div class="w-1 h-1 bg-indigo-400 rounded-full"></div>
                        <div class="w-1 h-1 bg-indigo-400 rounded-full"></div>
                        <div class="w-1 h-1 bg-indigo-400 rounded-full"></div>
                        <div class="w-1 h-1 bg-indigo-400 rounded-full"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Info Section -->
    <section id="about" class="py-20 bg-white relative">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid md:grid-cols-2 gap-16 items-center">
                <div class="order-2 md:order-1">
                    <h2 class="text-3xl font-bold text-slate-900 mb-6 flex items-center gap-3">
                        <div class="p-2 bg-indigo-50 rounded-lg">
                            <i data-lucide="shield-alert" class="text-indigo-600 w-6 h-6"></i>
                        </div>
                        Apa itu Red Teaming?
                    </h2>
                    <div class="space-y-4 text-slate-600 leading-relaxed text-base">
                        <p>
                            Red Teaming adalah metode pengujian keamanan tingkat lanjut yang mensimulasikan serangan
                            dunia nyata untuk menilai seberapa siap organisasi menghadapi ancaman siber.
                        </p>
                        <p>
                            Berbeda dari penetration testing biasa yang seringkali berfokus pada penemuan kerentanan
                            sebanyak mungkin dalam waktu singkat, Red Teaming berfokus pada <span
                                class="font-semibold text-indigo-600">strategi, taktik, dan tujuan</span> seperti yang
                            dilakukan adversary (musuh) sungguhan.
                        </p>
                        <div class="mt-8 p-6 bg-slate-50 border-l-4 border-indigo-500 rounded-r-lg">
                            <h3 class="font-semibold text-slate-900 mb-2">Tujuan Utama</h3>
                            <p class="text-sm text-slate-600">
                                Menguji efektivitas orang, proses, dan teknologi dalam mendeteksi dan merespons serangan
                                siber yang canggih.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="order-1 md:order-2 grid grid-cols-2 gap-4">
                    <div class="space-y-4 mt-8">
                        <div
                            class="bg-white p-5 rounded-xl shadow-md border border-slate-100 flex flex-col items-center text-center hover:-translate-y-1 transition-transform duration-300">
                            <i data-lucide="target" class="text-red-500 w-8 h-8 mb-2"></i>
                            <h4 class="font-bold text-slate-900 text-sm">Offensive</h4>
                            <p class="text-xs text-slate-500">Simulasi serangan</p>
                        </div>
                        <div
                            class="bg-indigo-600 p-5 rounded-xl shadow-md flex flex-col items-center text-center text-white transform hover:-translate-y-1 transition-transform duration-300">
                            <span class="text-2xl font-bold mb-1">100%</span>
                            <p class="text-xs text-indigo-100">Realistic</p>
                        </div>
                    </div>
                    <div class="space-y-4">
                        <div
                            class="bg-slate-900 p-5 rounded-xl shadow-md flex flex-col items-center text-center text-white transform hover:-translate-y-1 transition-transform duration-300">
                            <span class="text-2xl font-bold mb-1">24/7</span>
                            <p class="text-xs text-slate-400">Monitoring</p>
                        </div>
                        <div
                            class="bg-white p-5 rounded-xl shadow-md border border-slate-100 flex flex-col items-center text-center hover:-translate-y-1 transition-transform duration-300">
                            <i data-lucide="users" class="text-slate-700 w-8 h-8 mb-2"></i>
                            <h4 class="font-bold text-slate-900 text-sm">Experts</h4>
                            <p class="text-xs text-slate-500">Certified Pros</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Practices Grid -->
    <section id="practices" class="py-20 bg-slate-50">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16 max-w-3xl mx-auto">
                <h2 class="text-3xl md:text-4xl font-bold text-slate-900 mb-4">
                    8 Pilar Strategi Red Teaming
                </h2>
                <p class="text-slate-600 text-lg">
                    Panduan komprehensif untuk memastikan program simulasi serangan Anda berjalan efektif dan memberikan
                    ROI maksimal bagi keamanan organisasi.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Item 1 -->
                <div
                    class="group relative bg-white rounded-xl p-6 border border-slate-100 hover:border-indigo-100 shadow-sm hover:shadow-lg hover:shadow-indigo-900/5 transition-all duration-300 flex flex-col h-full">
                    <div
                        class="absolute top-0 right-0 p-4 text-slate-100 font-black text-5xl opacity-30 pointer-events-none select-none group-hover:text-indigo-50 transition-colors">
                        1</div>
                    <div
                        class="w-12 h-12 bg-indigo-50 rounded-lg flex items-center justify-center text-indigo-600 mb-4 group-hover:bg-indigo-600 group-hover:text-white transition-colors duration-300">
                        <i data-lucide="target" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2 group-hover:text-indigo-600 transition-colors">
                        Tujuan Bisnis</h3>
                    <p class="text-slate-600 mb-4 text-sm leading-relaxed flex-grow">Menentukan tujuan jelas agar
                        simulasi relevan dengan bisnis.</p>
                    <div class="mt-auto pt-4 border-t border-slate-100">
                        <p class="text-xs font-semibold text-indigo-700 uppercase tracking-wider">Fokus: <span
                                class="text-slate-500 font-normal normal-case">Area Kritis</span></p>
                    </div>
                </div>

                <!-- Item 2 -->
                <div
                    class="group relative bg-white rounded-xl p-6 border border-slate-100 hover:border-indigo-100 shadow-sm hover:shadow-lg hover:shadow-indigo-900/5 transition-all duration-300 flex flex-col h-full">
                    <div
                        class="absolute top-0 right-0 p-4 text-slate-100 font-black text-5xl opacity-30 pointer-events-none select-none group-hover:text-indigo-50 transition-colors">
                        2</div>
                    <div
                        class="w-12 h-12 bg-indigo-50 rounded-lg flex items-center justify-center text-indigo-600 mb-4 group-hover:bg-indigo-600 group-hover:text-white transition-colors duration-300">
                        <i data-lucide="file-text" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2 group-hover:text-indigo-600 transition-colors">
                        Rules (RoE)</h3>
                    <p class="text-slate-600 mb-4 text-sm leading-relaxed flex-grow">Kesepakatan batasan serangan demi
                        keselamatan operasional.</p>
                    <div class="mt-auto pt-4 border-t border-slate-100">
                        <p class="text-xs font-semibold text-indigo-700 uppercase tracking-wider">Fokus: <span
                                class="text-slate-500 font-normal normal-case">Keamanan Ops</span></p>
                    </div>
                </div>

                <!-- Item 3 -->
                <div
                    class="group relative bg-white rounded-xl p-6 border border-slate-100 hover:border-indigo-100 shadow-sm hover:shadow-lg hover:shadow-indigo-900/5 transition-all duration-300 flex flex-col h-full">
                    <div
                        class="absolute top-0 right-0 p-4 text-slate-100 font-black text-5xl opacity-30 pointer-events-none select-none group-hover:text-indigo-50 transition-colors">
                        3</div>
                    <div
                        class="w-12 h-12 bg-indigo-50 rounded-lg flex items-center justify-center text-indigo-600 mb-4 group-hover:bg-indigo-600 group-hover:text-white transition-colors duration-300">
                        <i data-lucide="swords" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2 group-hover:text-indigo-600 transition-colors">
                        Adversary Emulation</h3>
                    <p class="text-slate-600 mb-4 text-sm leading-relaxed flex-grow">Meniru TTP aktor ancaman nyata agar
                        serangan realistis.</p>
                    <div class="mt-auto pt-4 border-t border-slate-100">
                        <p class="text-xs font-semibold text-indigo-700 uppercase tracking-wider">Fokus: <span
                                class="text-slate-500 font-normal normal-case">Realism</span></p>
                    </div>
                </div>

                <!-- Item 4 -->
                <div
                    class="group relative bg-white rounded-xl p-6 border border-slate-100 hover:border-indigo-100 shadow-sm hover:shadow-lg hover:shadow-indigo-900/5 transition-all duration-300 flex flex-col h-full">
                    <div
                        class="absolute top-0 right-0 p-4 text-slate-100 font-black text-5xl opacity-30 pointer-events-none select-none group-hover:text-indigo-50 transition-colors">
                        4</div>
                    <div
                        class="w-12 h-12 bg-indigo-50 rounded-lg flex items-center justify-center text-indigo-600 mb-4 group-hover:bg-indigo-600 group-hover:text-white transition-colors duration-300">
                        <i data-lucide="git-commit" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2 group-hover:text-indigo-600 transition-colors">Full
                        Attack Chain</h3>
                    <p class="text-slate-600 mb-4 text-sm leading-relaxed flex-grow">Simulasi siklus serangan
                        end-to-end, bukan hanya perimeter.</p>
                    <div class="mt-auto pt-4 border-t border-slate-100">
                        <p class="text-xs font-semibold text-indigo-700 uppercase tracking-wider">Fokus: <span
                                class="text-slate-500 font-normal normal-case">End-to-End</span></p>
                    </div>
                </div>

                <!-- Item 5 -->
                <div
                    class="group relative bg-white rounded-xl p-6 border border-slate-100 hover:border-indigo-100 shadow-sm hover:shadow-lg hover:shadow-indigo-900/5 transition-all duration-300 flex flex-col h-full">
                    <div
                        class="absolute top-0 right-0 p-4 text-slate-100 font-black text-5xl opacity-30 pointer-events-none select-none group-hover:text-indigo-50 transition-colors">
                        5</div>
                    <div
                        class="w-12 h-12 bg-indigo-50 rounded-lg flex items-center justify-center text-indigo-600 mb-4 group-hover:bg-indigo-600 group-hover:text-white transition-colors duration-300">
                        <i data-lucide="eye-off" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2 group-hover:text-indigo-600 transition-colors">
                        Stealth Mode</h3>
                    <p class="text-slate-600 mb-4 text-sm leading-relaxed flex-grow">Berperilaku senyap untuk menguji
                        kemampuan deteksi SOC.</p>
                    <div class="mt-auto pt-4 border-t border-slate-100">
                        <p class="text-xs font-semibold text-indigo-700 uppercase tracking-wider">Fokus: <span
                                class="text-slate-500 font-normal normal-case">Detection</span></p>
                    </div>
                </div>

                <!-- Item 6 -->
                <div
                    class="group relative bg-white rounded-xl p-6 border border-slate-100 hover:border-indigo-100 shadow-sm hover:shadow-lg hover:shadow-indigo-900/5 transition-all duration-300 flex flex-col h-full">
                    <div
                        class="absolute top-0 right-0 p-4 text-slate-100 font-black text-5xl opacity-30 pointer-events-none select-none group-hover:text-indigo-50 transition-colors">
                        6</div>
                    <div
                        class="w-12 h-12 bg-indigo-50 rounded-lg flex items-center justify-center text-indigo-600 mb-4 group-hover:bg-indigo-600 group-hover:text-white transition-colors duration-300">
                        <i data-lucide="clipboard-list" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2 group-hover:text-indigo-600 transition-colors">
                        Dokumentasi</h3>
                    <p class="text-slate-600 mb-4 text-sm leading-relaxed flex-grow">Mencatat seluruh bukti, log, dan
                        teknik untuk evaluasi.</p>
                    <div class="mt-auto pt-4 border-t border-slate-100">
                        <p class="text-xs font-semibold text-indigo-700 uppercase tracking-wider">Fokus: <span
                                class="text-slate-500 font-normal normal-case">Reporting</span></p>
                    </div>
                </div>

                <!-- Item 7 -->
                <div
                    class="group relative bg-white rounded-xl p-6 border border-slate-100 hover:border-indigo-100 shadow-sm hover:shadow-lg hover:shadow-indigo-900/5 transition-all duration-300 flex flex-col h-full">
                    <div
                        class="absolute top-0 right-0 p-4 text-slate-100 font-black text-5xl opacity-30 pointer-events-none select-none group-hover:text-indigo-50 transition-colors">
                        7</div>
                    <div
                        class="w-12 h-12 bg-indigo-50 rounded-lg flex items-center justify-center text-indigo-600 mb-4 group-hover:bg-indigo-600 group-hover:text-white transition-colors duration-300">
                        <i data-lucide="users" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2 group-hover:text-indigo-600 transition-colors">
                        Purple Teaming</h3>
                    <p class="text-slate-600 mb-4 text-sm leading-relaxed flex-grow">Kolaborasi Red dan Blue team untuk
                        transfer knowledge.</p>
                    <div class="mt-auto pt-4 border-t border-slate-100">
                        <p class="text-xs font-semibold text-indigo-700 uppercase tracking-wider">Fokus: <span
                                class="text-slate-500 font-normal normal-case">Collaboration</span></p>
                    </div>
                </div>

                <!-- Item 8 -->
                <div
                    class="group relative bg-white rounded-xl p-6 border border-slate-100 hover:border-indigo-100 shadow-sm hover:shadow-lg hover:shadow-indigo-900/5 transition-all duration-300 flex flex-col h-full">
                    <div
                        class="absolute top-0 right-0 p-4 text-slate-100 font-black text-5xl opacity-30 pointer-events-none select-none group-hover:text-indigo-50 transition-colors">
                        8</div>
                    <div
                        class="w-12 h-12 bg-indigo-50 rounded-lg flex items-center justify-center text-indigo-600 mb-4 group-hover:bg-indigo-600 group-hover:text-white transition-colors duration-300">
                        <i data-lucide="trending-up" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2 group-hover:text-indigo-600 transition-colors">
                        Evaluasi</h3>
                    <p class="text-slate-600 mb-4 text-sm leading-relaxed flex-grow">Perbaikan berkelanjutan dan
                        retesting untuk validasi.</p>
                    <div class="mt-auto pt-4 border-t border-slate-100">
                        <p class="text-xs font-semibold text-indigo-700 uppercase tracking-wider">Fokus: <span
                                class="text-slate-500 font-normal normal-case">Improvement</span></p>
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