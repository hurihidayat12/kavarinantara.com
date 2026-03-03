<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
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
   <!-- HEADER -->
  <header class="bg-white/60 backdrop-blur sticky top-0 z-50 shadow-sm">
    <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
      <a href="/kavari/index.php" class="flex items-center gap-3">
        <img src="/kavari/assets/new-kavari.png" alt="Kavari logo for website header" class="h-10 w-10 object-contain" loading="lazy">
        <span class="font-semibold text-lg text-gray-800">Kavari</span>
      </a>

      <!-- Desktop Nav -->
      <nav class="hidden md:flex gap-6 items-center text-sm">
        <a href="/kavari/index.php" class="text-gray-700 hover:text-indigo-600">Home</a>

        <!-- Company dropdown (desktop) -->
        <div class="relative group">
          <button class="flex items-center gap-2 text-gray-700 hover:text-indigo-600">
            Company
            <svg xmlns="http://www.w3.org/2000/svg"
              class="h-4 w-4 text-gray-500 group-hover:text-indigo-600 transition-transform" viewBox="0 0 24 24"
              fill="none" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
          </button>
          <div
            class="absolute left-0 mt-2 w-48 bg-white shadow-lg rounded-lg border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transform scale-95 group-hover:scale-100 transition-all duration-200 z-50">
            <a href="/kavari/about.php"
              class="block px-4 py-2 text-gray-700 hover:bg-indigo-50 hover:text-indigo-600">About</a>
            <a href="/kavari/careers.php"
              class="block px-4 py-2 text-gray-700 hover:bg-indigo-50 hover:text-indigo-600">Careers</a>
            <a href="/kavari/investor.php"
              class="block px-4 py-2 text-gray-700 hover:bg-indigo-50 hover:text-indigo-600">Investor Relations</a>
          </div>
        </div>

        <a href="/kavari/news.php" class="text-gray-700 hover:text-indigo-600">News</a>
        <a href="/kavari/services.php" class="text-gray-700 hover:text-indigo-600">Services</a>
        <a href="/kavari/event.php" class="text-gray-700 hover:text-indigo-600">Event</a>
        <a href="/kavari/contact.php"
          class="bg-indigo-600 text-white px-4 py-2 rounded-md shadow-sm hover:bg-indigo-700">Contact</a>
      </nav>

      <!-- Mobile Nav Button -->
      <div class="md:hidden flex items-center gap-3">
        <button id="menuButton" aria-label="Open menu" class="p-2 text-2xl">☰</button>
      </div>
    </div>

    <!-- Mobile Menu -->
    <nav id="mobileMenu" class="hidden md:hidden bg-white border-t border-gray-200 shadow-md">
      <ul class="flex flex-col text-sm p-4 space-y-2">
        <li><a href="/kavari/index.php" class="block py-2 hover:text-indigo-600">Home</a></li>

        <!-- mobile company accordion -->
        <li>
          <button id="companyToggle"
            class="w-full flex justify-between items-center py-2 text-left hover:text-indigo-600">
            Company
            <svg id="companyArrow" xmlns="http://www.w3.org/2000/svg"
              class="h-4 w-4 transform transition-transform duration-200" viewBox="0 0 24 24" fill="none"
              stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
          </button>
          <ul id="companyMenu" class="hidden flex-col pl-4 border-l border-gray-100">
            <li><a href="/kavari/about.php" class="block py-2 text-gray-700 hover:text-indigo-600">About</a></li>
            <li><a href="/kavari/careers.php" class="block py-2 text-gray-700 hover:text-indigo-600">Careers</a></li>
            <li><a href="/kavari/investor.php" class="block py-2 text-gray-700 hover:text-indigo-600">Investor Relations</a>
            </li>
          </ul>
        </li>

        <li><a href="/kavari/news.php" class="block py-2 hover:text-indigo-600">News</a></li>
        <li><a href="/kavari/services.php" class="block py-2 hover:text-indigo-600">Services</a></li>
        <li><a href="/kavari/event.php" class="block py-2 hover:text-indigo-600">Event</a></li>
        <li><a href="/kavari/contact.php" class="block py-2 text-indigo-600 font-semibold">Contact</a></li>
      </ul>
    </nav>
  </header>
</body>
</html>
 