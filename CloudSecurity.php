<!php>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Cloud Security Insights</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="canonical" href="https://www.kavari.example/">
  <link rel="stylesheet" href="style/style.css">
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
  <style>
    /* A small style addition to ensure smooth scrolling for anchor links */
    html {
      scroll-behavior: smooth;
    }
  </style>
</head>

<body class="bg-slate-50 text-gray-800 font-sans">

 <!-- header bagian -->
   <header class="main_menu">
     <?php include 'header.php'; ?>
    </header>
<!-- header finish -->

  <main>
    <!-- Hero Section -->
    <section class="bg-white pt-18 pb-20">
      <div class="container mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">
        <div class="text-left">
          <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 leading-tight">
            <span class="block">Cloud Security:</span>
            <span class="block text-blue-600 mt-2">Menavigasi Tantangan Baru</span>
          </h2>
          <p class="mt-6 text-lg text-gray-700 max-w-xl">
            Di era digital, mengamankan infrastruktur cloud adalah prioritas utama. Pelajari tantangan terbesar, kelola
            risiko lingkungan multi-tenant, dan temukan solusi efektif untuk melindungi aset digital Anda.
          </p>
          <div class="mt-8">
            <a href="#challenges"
              class="bg-blue-600 text-white px-8 py-3 rounded-full text-lg font-semibold hover:bg-blue-700 transform hover:scale-105 transition-all duration-300 shadow-lg inline-block">

            </a>
          </div>
        </div>
        <div class="hidden md:block">
          <img src="assets/cld.jpg" alt="Cloud security concept with code and lock" class="rounded-xl shadow-2xl" />
        </div>
      </div>
    </section>

    <!-- Challenges Section -->
    <section id="challenges" class="py-20 bg-white">
      <div class="container mx-auto px-6">
        <div class="text-center mb-12">
          <h2 class="text-3xl md:text-4xl font-bold text-gray-900">Tantangan Utama Keamanan Cloud</h2>
          <p class="mt-4 text-lg text-gray-600 max-w-3xl mx-auto">Memahami risiko adalah langkah pertama untuk membangun
            pertahanan yang kuat dan tangguh.</p>
          <div class="mt-4 w-24 h-1 bg-blue-600 mx-auto rounded-full"></div>
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
          <!-- Card 1 -->
          <div
            class="bg-white rounded-xl shadow-lg p-6 flex flex-col items-start space-y-4 hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 border border-gray-100 h-full">
            <div class="bg-blue-100 text-blue-600 p-3 rounded-full">
              <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M4.5 12a7.5 7.5 0 0 0 15 0m-15 0a7.5 7.5 0 1 1 15 0m-15 0H3m18 0h-1.5m-15 0H3m18 0h-1.5m-15 0H3m18 0h-1.5M12 4.5v1.5m0 12v1.5m-6.75-6.75.02.02m11.96 0-.02.02M4.5 4.5l.02.02m11.96 0-.02.02" />
              </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900">Ancaman Keamanan Cloud</h3>
            <p class="text-gray-600 text-base leading-relaxed flex-grow">Infrastruktur cloud menghadapi ancaman yang
              terus berkembang, mulai dari kesalahan konfigurasi, pelanggaran data, hingga serangan siber yang canggih.
              Mengamankan aset digital di cloud memerlukan pendekatan proaktif dan berlapis.</p>
          </div>
          <!-- Card 2 -->
          <div
            class="bg-white rounded-xl shadow-lg p-6 flex flex-col items-start space-y-4 hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 border border-gray-100 h-full">
            <div class="bg-blue-100 text-blue-600 p-3 rounded-full">
              <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-4.663M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Z" />
              </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900">Risiko Lingkungan Multi-Tenant</h3>
            <p class="text-gray-600 text-base leading-relaxed flex-grow">Dalam lingkungan multi-tenant, sumber daya
              komputasi digunakan bersama oleh beberapa pelanggan. Isolasi yang tidak memadai dapat membuka celah bagi
              satu penyewa untuk mengakses atau memengaruhi data penyewa lain.</p>
          </div>
          <!-- Card 3 -->
          <div
            class="bg-white rounded-xl shadow-lg p-6 flex flex-col items-start space-y-4 hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 border border-gray-100 h-full">
            <div class="bg-blue-100 text-blue-600 p-3 rounded-full">
              <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M15.75 5.25a3 3 0 0 1 3 3m3 0a6 6 0 0 1-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1 1 21.75 8.25Z" />
              </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900">Kerentanan API</h3>
            <p class="text-gray-600 text-base leading-relaxed flex-grow">API adalah tulang punggung layanan cloud, namun
              seringkali menjadi target utama penyerang. API yang tidak aman dapat dieksploitasi untuk mendapatkan akses
              tidak sah ke data dan layanan sensitif.</p>
          </div>
          <!-- Card 4 -->
          <div
            class="bg-white rounded-xl shadow-lg p-6 flex flex-col items-start space-y-4 hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 border border-gray-100 h-full">
            <div class="bg-blue-100 text-blue-600 p-3 rounded-full">
              <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M9 12h6m-6 4h6m2 5H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5.586a1 1 0 0 1 .707.293l5.414 5.414a1 1 0 0 1 .293.707V19a2 2 0 0 1-2 2Z" />
              </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900">Kepatuhan dan Tata Kelola Data</h3>
            <p class="text-gray-600 text-base leading-relaxed flex-grow">Memastikan kepatuhan terhadap peraturan seperti
              GDPR, HIPAA, atau PCI DSS di cloud sangat kompleks. Organisasi harus mempertahankan kontrol dan
              visibilitas atas data mereka untuk memenuhi persyaratan hukum.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Solutions Section -->
    <section id="solutions" class="py-20 bg-slate-50">
      <div class="container mx-auto px-6">
        <div class="text-center mb-12">
          <h2 class="text-3xl md:text-4xl font-bold text-gray-900">Solusi dan Praktik Terbaik</h2>
          <p class="mt-4 text-lg text-gray-600 max-w-3xl mx-auto">Terapkan strategi dan teknologi modern untuk mitigasi
            risiko dan memperkuat keamanan cloud Anda.</p>
          <div class="mt-4 w-24 h-1 bg-blue-600 mx-auto rounded-full"></div>
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
          <!-- Card 1 -->
          <div
            class="bg-white rounded-xl shadow-lg p-6 flex flex-col items-start space-y-4 hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 border border-gray-100 h-full">
            <div class="bg-blue-100 text-blue-600 p-3 rounded-full">
              <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.286Zm0 13.036h.008v.008h-.008v-.008Z" />
              </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900">Manajemen Postur Keamanan Cloud (CSPM)</h3>
            <p class="text-gray-600 text-base leading-relaxed flex-grow">Alat CSPM secara otomatis mengidentifikasi dan
              memperbaiki risiko kesalahan konfigurasi di seluruh infrastruktur cloud, memastikan kepatuhan
              berkelanjutan, dan memperkuat postur keamanan secara keseluruhan.</p>
          </div>
          <!-- Card 2 -->
          <div
            class="bg-white rounded-xl shadow-lg p-6 flex flex-col items-start space-y-4 hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 border border-gray-100 h-full">
            <div class="bg-blue-100 text-blue-600 p-3 rounded-full">
              <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
              </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900">Manajemen Identitas dan Akses (IAM)</h3>
            <p class="text-gray-600 text-base leading-relaxed flex-grow">Terapkan kebijakan IAM yang ketat dengan
              prinsip hak istimewa terkecil. Gunakan otentikasi multi-faktor (MFA) untuk melindungi akun dari akses yang
              tidak sah.</p>
          </div>
          <!-- Card 3 -->
          <div
            class="bg-white rounded-xl shadow-lg p-6 flex flex-col items-start space-y-4 hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 border border-gray-100 h-full">
            <div class="bg-blue-100 text-blue-600 p-3 rounded-full">
              <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M12 3v17.25m0 0c-1.472 0-2.882.265-4.185.75M12 20.25c1.472 0 2.882.265 4.185.75M18.75 4.97A48.416 48.416 0 0 0 12 4.5c-2.291 0-4.545.16-6.75.47m13.5 0c1.01.143 2.01.317 3 .52m-19.5 0c.99-.203 1.99-.377 3-.52M6.75 7.5h10.5M6.75 7.5c-1.01.143-2.01.317-3 .52m13.5 0c-.99-.203-1.99-.377-3-.52M3.75 12h16.5m-16.5 0a9.002 9.002 0 0 1-2.25.52m19.5 0c-.99.203-1.99.377-3 .52m-13.5 0a9.002 9.002 0 0 0-2.25.52" />
              </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900">Enkripsi Data</h3>
            <p class="text-gray-600 text-base leading-relaxed flex-grow">Enkripsi data baik saat transit (in-transit)
              maupun saat disimpan (at-rest). Ini memberikan lapisan perlindungan penting yang memastikan data tetap
              rahasia bahkan jika terjadi pelanggaran akses.</p>
          </div>
          <!-- Card 4 -->
          <div
            class="bg-white rounded-xl shadow-lg p-6 flex flex-col items-start space-y-4 hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 border border-gray-100 h-full">
            <div class="bg-blue-100 text-blue-600 p-3 rounded-full">
              <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
              </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900">Automasi Keamanan dan DevSecOps</h3>
            <p class="text-gray-600 text-base leading-relaxed flex-grow">Integrasikan keamanan ke dalam siklus hidup
              pengembangan (DevSecOps). Manfaatkan otomatisasi untuk pemindaian kerentanan, pengujian keamanan, dan
              pemantauan ancaman secara real-time.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Future Section -->
    <section id="future" class="py-20 bg-white">
      <div class="container mx-auto px-6">
        <div class="text-center mb-12">
          <h2 class="text-3xl md:text-4xl font-bold text-gray-900">Masa Depan Keamanan Cloud</h2>
          <p class="mt-4 text-lg text-gray-600 max-w-3xl mx-auto">
            Tren teknologi membentuk lanskap keamanan cloud berikutnya, menuntut inovasi dan adaptasi yang
            berkelanjutan.
          </p>
          <div class="mt-4 w-24 h-1 bg-blue-600 mx-auto rounded-full"></div>
        </div>
        <div class="grid md:grid-cols-1 lg:grid-cols-3 gap-8 max-w-5xl mx-auto">
          <!-- Card 1 -->
          <div
            class="bg-white rounded-xl shadow-lg p-6 flex flex-col items-start space-y-4 hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 border border-gray-100 h-full">
            <div class="bg-blue-100 text-blue-600 p-3 rounded-full">
              <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09ZM18.259 8.715 18 9.75l-.259-1.035a3.375 3.375 0 0 0-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 0 0 2.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 0 0 2.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 0 0-2.456 2.456Z" />
              </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900">AI & Machine Learning</h3>
            <p class="text-gray-600 text-base leading-relaxed flex-grow">Kecerdasan buatan akan menjadi inti dari
              pertahanan siber, memungkinkan deteksi ancaman anomali secara real-time dan respons insiden yang
              terotomatisasi untuk mengurangi waktu henti.</p>
          </div>
          <!-- Card 2 -->
          <div
            class="bg-white rounded-xl shadow-lg p-6 flex flex-col items-start space-y-4 hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 border border-gray-100 h-full">
            <div class="bg-blue-100 text-blue-600 p-3 rounded-full">
              <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.008v.008H12v-.008Z" />
              </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900">Arsitektur Zero-Trust</h3>
            <p class="text-gray-600 text-base leading-relaxed flex-grow">Prinsip 'jangan pernah percaya, selalu
              verifikasi' akan menjadi standar. Setiap permintaan akses akan diautentikasi dan diotorisasi secara ketat,
              terlepas dari asalnya.</p>
          </div>
          <!-- Card 3 -->
          <div
            class="bg-white rounded-xl shadow-lg p-6 flex flex-col items-start space-y-4 hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 border border-gray-100 h-full">
            <div class="bg-blue-100 text-blue-600 p-3 rounded-full">
              <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round"
                  d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
              </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900">Komputasi Rahasia & Kuantum</h3>
            <p class="text-gray-600 text-base leading-relaxed flex-grow">Melindungi data saat digunakan (in-use) melalui
              secure enclaves akan menjadi hal biasa. Persiapan menghadapi ancaman kriptografi dari komputasi kuantum
              juga akan menjadi prioritas.</p>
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

</body>

</html>

?>