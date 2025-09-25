<!-- <body oncontextmenu="return false" onselectstart="return false" ondragstart="return false"> -->

<body>
  <!-- ======= Header ======= -->
  <header id="header" class="fixed-top d-flex align-items-center">
    <div class="container d-flex align-items-center">
      <a class="logo" href="<?= base_url() ?>">

        <?php if (!empty($header->logo)): ?>
          <img src="<?= base_url('uploads/' . $header->logo); ?>" alt="Logo">
        <?php else: ?>
          <img src="<?= base_url('theme/user/assets/img/default.png'); ?>" alt="Default Logo">
        <?php endif; ?> &nbsp;
        <!-- <img src="<?= base_url('uploads/' . $header->logo); ?>" alt="Logo"> &nbsp; -->
        <h1 class="logo me-auto"><a id="namaInstansi"><?= !empty($header->nama_instansi) ? $header->nama_instansi : 'Nama Instansi'; ?></a></h1>
        <!-- Uncomment below if you prefer to use an image logo -->
        <!-- <a href="index.html" class="logo me-auto"><img src="assets/img/logo.png" alt=""></a>-->

        <nav id="navbar" class="navbar order-last order-lg-0">
          <ul>
            <li><a class="nav-link scrollto" href="<?= base_url() ?>">Home</a></li>
            <li class="dropdown"><a href="#"><span>Profile</span> <i class="bi bi-chevron-down"></i></a>
              <ul>
                <li><a href="<?= base_url("struktur") ?>">Struktur Organisasi</a></li>
                <li><a href="<?= base_url("visimisi") ?>">Visi Misi</a></li>
                <li><a href="<?= base_url("gallery") ?>">Galeri</a></li>
              </ul>
            </li>
            <li><a class="nav-link scrollto" href="<?= base_url("berita") ?>">Berita</a></li>
            <li class="dropdown"><a href="#"><span>Bidang</span> <i class="bi bi-chevron-down"></i></a>
              <ul>
                <li><a href="<?= base_url("pembinaan") ?>">Pembinaan</a></li>
                <li><a href="<?= base_url("intelijen") ?>">Intelijen</a></li>
                <li><a href="<?= base_url("pidanaumum") ?>">Pidana Umum</a></li>
                <li><a href="<?= base_url("pidanakhusus") ?>">Pidana Khusus</a></li>
                <li><a href="<?= base_url("datun") ?>">Perdata dan Tata Usaha Negara</a></li>
                <li><a href="<?= base_url("barangbukti") ?>">Barang Bukti & Barang Rampasan</a></li>
              </ul>
            </li>
            <li><a class="nav-link scrollto" href="https://ppid.kejaksaan.go.id/satker/kn-flores-timur" target="_blank">Informasi Publik</a></li>
            <li><a class="nav-link scrollto" href="<?= base_url("contact") ?>">Kontak</a></li>
            <li><a class="nav-link scrollto" href="<?= base_url("helpdesk") ?>">Helpdesk</a></li>
          </ul>
          <i class="bi bi-list mobile-nav-toggle"></i>
        </nav><!-- .navbar -->
    </div>
  </header><!-- End Header -->

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      var currentUrl = window.location.href;
      var navLinks = document.querySelectorAll('#navbar a.nav-link, #navbar .dropdown > a');

      navLinks.forEach(function(link) {
        if (link.href === currentUrl) {
          link.classList.add('active');
        }
      });

      var dropdowns = document.querySelectorAll('#navbar .dropdown');
      dropdowns.forEach(function(dropdown) {
        var links = dropdown.querySelectorAll('ul a');
        links.forEach(function(link) {
          if (link.href === currentUrl) {
            dropdown.querySelector('a').classList.add('active');
          }
        });
      });
    });

    document.addEventListener("DOMContentLoaded", function() {
      let el = document.getElementById("namaInstansi");
      let text = el.textContent.trim();
      let words = text.split(" ");

      if (words.length >= 2) {
        let before = words.slice(0, -2).join(" ");
        let lastTwo = words.slice(-2).join(" ");
        el.innerHTML = before + ' <span style="color:#e03a3c;">' + lastTwo + '</span>';
      } else {
        // kalau cuma 1 kata, biarkan apa adanya
        el.textContent = text;
      }
    });
  </script>
</body>