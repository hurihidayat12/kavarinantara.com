<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Kavari Kreasi Nusantara</title>

    <!-- gunakan path absolut supaya ikon tidak rusak -->
    <link rel="icon" href="/kavari/assets/new-kavari.png">

    <link rel="stylesheet" href="/kavari/css/bootstrap.min.css">
    <link rel="stylesheet" href="/kavari/css/animate.css">
    <link rel="stylesheet" href="/kavari/css/owl.carousel.min.css">
    <link rel="stylesheet" href="/kavari/css/themify-icons.css">
    <link rel="stylesheet" href="/kavari/css/flaticon.css">
    <link rel="stylesheet" href="/kavari/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="/kavari/css/magnific-popup.css">
    <link rel="stylesheet" href="/kavari/css/gijgo.min.css">
    <link rel="stylesheet" href="/kavari/css/nice-select.css">
    <link rel="stylesheet" href="/kavari/css/slick.css">
    <link rel="stylesheet" href="/kavari/css/style.css">

    <style>
       /* Kavari Contact Form - Light Background */
.kv-contact{
  padding: 64px 16px;
  background: #ffffff;
}

.kv-contact-wrap{
  max-width: 980px;
  margin: 0 auto;
}

.kv-contact-card{
  border-radius: 18px;
  padding: 28px;
  background: #ffffff;
  border: 1px solid #e9eef5;
  box-shadow: 0 14px 40px rgba(16, 24, 40, 0.10);
}

.kv-contact-head h2{
  margin: 0 0 8px;
  font-size: 28px;
  letter-spacing: .2px;
  color: #0f172a;
}

.kv-contact-head p{
  margin: 0 0 18px;
  color: #475569;
  font-size: 14px;
  line-height: 1.6;
}

.kv-contact-form{
  margin-top: 8px;
}

.kv-grid{
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 14px;
}

.kv-field{
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.kv-field label{
  font-size: 13px;
  color: #334155;
}

.kv-field input,
.kv-field textarea{
  width: 100%;
  border-radius: 12px;
  padding: 12px 12px;
  background: #f8fafc;
  border: 1px solid #e2e8f0;
  color: #0f172a;
  outline: none;
  transition: .2s ease;
}

.kv-field input::placeholder,
.kv-field textarea::placeholder{
  color: #94a3b8;
}

.kv-field input:focus,
.kv-field textarea:focus{
  border-color: rgba(99, 102, 241, .75);
  box-shadow: 0 0 0 4px rgba(99, 102, 241, .18);
  background: #ffffff;
}

.kv-full{
  grid-column: 1 / -1;
}

.kv-btn{
  position: relative;
  width: 100%;
  margin-top: 14px;
  border: none;
  border-radius: 14px;
  padding: 12px 14px;
  font-weight: 700;
  color: #ffffff;
  background: linear-gradient(90deg, #7c3aed, #06b6d4);
  cursor: pointer;
  overflow: hidden;
  transition: transform .15s ease, filter .15s ease;
}

.kv-btn:hover{
  transform: translateY(-1px);
  filter: brightness(1.03);
}

.kv-btn:active{
  transform: translateY(0);
  filter: brightness(.98);
}

.kv-btn-glow{
  position: absolute;
  inset: -40%;
  background: radial-gradient(circle, rgba(255,255,255,.35) 0%, transparent 55%);
  transform: translateX(-40%);
  animation: kvGlow 2.2s ease-in-out infinite;
  pointer-events: none;
}

@keyframes kvGlow{
  0%{ transform: translateX(-55%); opacity: .35; }
  50%{ transform: translateX(10%); opacity: .75; }
  100%{ transform: translateX(55%); opacity: .35; }
}

.kv-note{
  margin-top: 10px;
  font-size: 12px;
  color: #64748b;
  line-height: 1.5;
}

@media (max-width: 720px){
  .kv-grid{ grid-template-columns: 1fr; }
  .kv-contact-card{ padding: 20px; }
  .kv-contact-head h2{ font-size: 24px; }
}
</style>
</head>

<body>
     <!-- header bagian -->
   <header class="main_menu">
     <?php include 'header.php'; ?>
    </header>

    <section class="kv-contact">
  <div class="kv-contact-wrap">
    <div class="kv-contact-card">
      <div class="kv-contact-head">
        <h2 class="text-center"><strong>Hubungi Kami</strong></h2>
        <p class="text-center">Kirim Kebutuhan Anda Terkait ISO dan Keamanan Informasi.</p>
      </div>

      <form class="kv-contact-form" action="contact_process.php" method="post">
        <div class="kv-grid">
          <div class="kv-field">
            <label>Nama</label>
            <input type="text" name="name" placeholder="Nama lengkap" required>
          </div>

          <div class="kv-field">
            <label>Email</label>
            <input type="email" name="email" placeholder="nama@email.com" required>
          </div>

          <div class="kv-field">
            <label>Nomor WhatsApp</label>
            <input type="tel" name="phone" placeholder="08xxxxxxxxxx" required>
          </div>

          <div class="kv-field">
            <label>Subjek</label>
            <input type="text" name="subject" placeholder="Contoh: Konsultasi ISO 27001" required>
          </div>

          <div class="kv-field kv-full">
            <label>Pesan</label>
            <textarea name="message" rows="6" placeholder="Tulis kebutuhan atau pertanyaan Anda..." required></textarea>
          </div>
        </div>

        <button class="kv-btn" type="submit">
          Kirim Pesan
          <span class="kv-btn-glow"></span>
        </button>

        <div class="kv-note text-center">
          Dengan mengirim form ini, Anda menyetujui kami menghubungi Anda kembali melalui email atau WhatsApp.
        </div>
      </form>
    </div>
  </div>
</section>

    <!-- contact section start -->
    <section class="contact-section">
        <div class="container">

            <div class="d-none d-sm-block mb-1 pb-1">
                <!-- HAPUS div#map kalau tidak dipakai -->
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d248.08113624074724!2d106.68462394927406!3d-6.255055896240406!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69fb007626deef%3A0x41b0373faf38b7c9!2sPT%20kavari%20Kreasi%20Nusantara!5e0!3m2!1sen!2sid!4v1772526192959!5m2!1sen!2sid"
                    width="100%"
                    height="376"
                    style="border:0;"
                    allowfullscreen
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </section>

    <!-- include footer sekali saja (TANPA wrapper footer di sini) -->
    <?php include_once __DIR__ . '/footer.php'; ?>

    <script src="/kavari/js/jquery-1.12.1.min.js"></script>
    <script src="/kavari/js/popper.min.js"></script>
    <script src="/kavari/js/bootstrap.min.js"></script>
    <script src="/kavari/js/jquery.magnific-popup.js"></script>
    <script src="/kavari/js/owl.carousel.min.js"></script>
    <script src="/kavari/js/masonry.pkgd.js"></script>
    <script src="/kavari/js/jquery.nice-select.min.js"></script>
    <script src="/kavari/js/gijgo.min.js"></script>
    <script src="/kavari/js/jquery.ajaxchimp.min.js"></script>
    <script src="/kavari/js/jquery.form.js"></script>
    <script src="/kavari/js/jquery.validate.min.js"></script>
    <script src="/kavari/js/mail-script.js"></script>
    <script src="/kavari/js/contact.js"></script>
    <script src="/kavari/js/custom.js"></script>

    

</body>
</html>