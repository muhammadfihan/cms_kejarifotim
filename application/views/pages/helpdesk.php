<!--CSS Style BG-->
<style type="text/css">
  body {
    background-image: url(theme/user/assets/img/bg2.jpg);
  }
</style>
<!--end CSS Style BG--><!-- ======= Breadcrumbs ======= -->
<section id="breadcrumbs" class="breadcrumbs">
  <div class="container">

    <ol>
      <li><a href="<?= base_url() ?>">Home</a></li>
      <li>Helpdesk</li>
    </ol>
  </div>
</section><!-- End Breadcrumbs -->

<!-- ======= Contact Section ======= -->
<section id="contact" class="contact">
  <div class="container" data-aos="fade-up">

    <div class="section-title">
      <h2>Helpdesk</h2>
      <p>Kejaksaan Negeri Flores Timur</p>
    </div>

    <div class="row" data-aos="fade-up" data-aos-delay="100">

      <div class="col-lg-12">

        <div class="row">
          <div class="col-md-12">
            <div class="info-box" style="background-color: white; border-radius: 26px">
              <div class="row mx-4 my-2" data-aos="fade-up" data-aos-delay="100">

      <div class="col-lg-6 info-box bg-danger mb-4 mb-sm-4 mb-lg-0" style="border-radius: 13px">
        <div class="row">
          <div class="col-md-12">
            <div class="mx-2 mx-md-auto" style="border-radius: 13px">
                <h2 class="text-white fw-bold">Siap Melayani Masyarakat dengan Sepenuh Hati</h2>
              <div class="text-center bg-white mx-2 mx-sm-5 my-4 shadow-lg" data-aos="fade-up" data-aos-delay="200" style="border-radius:20px">
                <img src="theme/user/assets/img/image_helpdesk.svg" class="my-4" alt="" height="300" max-width="300px" width="100%" class="img-fluid">
              </div>
              <h3 class="text-white fw-bold">Tanyakan Pada Kami !</h3>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-6">
    <form id="whatsappForm" role="form" class="ms-0 ms-lg-4">
    <span class="fw-bold mb-4">
        <h4>
            Form Pelayanan Helpdesk
        </h4>
    </span>
    <div class="col-md-12 form-group">
        <div class="text-start mb-2">
            <h6>Nama</h6>
        </div>
        <input type="text" id="nama" class="form-control" placeholder="Masukkan Nama Lengkap Anda" required>
        <small class="text-start" id="namaError" style="color: red; display: none;">Nama harus diisi.</small>
    </div>
    <div class="col-md-12 form-group mt-3">
        <div class="text-start mb-2">
            <h6>Email</h6>
        </div>
        <input type="email" id="email" class="form-control" placeholder="Masukkan Email" required>
        <small class="text-start" id="emailError" style="color: red; display: none;">Email harus diisi.</small>
    </div>
    <div class="col-md-12 form-group mt-3">
        <div class="text-start mb-2">
            <h6>Nomor Telepon</h6>
        </div>
        <input type="text" id="nomor" class="form-control" placeholder="Masukkan Nomor Telepon" required>
        <small class="text-start" id="nomorError" style="color: red; display: none;">Nomor telepon harus diisi.</small>
    </div>
    <div class="col-md-12 form-group mt-3">
        <div class="text-start mb-2">
            <h6>Jenis Pertanyaan</h6>
        </div>
        <select id="jenis_pertanyaan" class="form-control custom-select" required>
            <option value="" disabled selected>Pilih Jenis Pertanyaan</option>
            <option value="Layanan Publik">Layanan Publik</option>
            <option value="Informasi Hukum">Informasi Hukum</option>
            <option value="Restoratif Justice">Restoratif Justice</option>
            <option value="Perkara Hukum">Perkara Hukum</option>
        </select>
        <small class="text-start" id="jenisPertanyaanError" style="color: red; display: none;">Jenis pertanyaan harus dipilih.</small>
    </div>
    <div class="form-group mt-3">
        <div class="text-start mb-2">
            <h6>Deskripsi Pertanyaan</h6>
        </div>
        <textarea class="form-control" id="pesan" rows="5" placeholder="Masukkan Deskripsi Pertanyaan" required></textarea>
        <small class="text-start" id="pesanError" style="color: red; display: none;">Deskripsi pertanyaan harus diisi.</small>
    </div>
    <br>
    <div class="text-center text-white">
        <button type="button" onclick="kirimPesan()" class="btn btn-dark col-12 text-white">Kirim Pesan</button>
    </div>
    </form>
    
    <!-- Notifikasi Pesan -->
    <div id="notification" style="display: none; margin-top: 20px; color: green; font-weight: bold;">
        Pesan telah dikirim. Kami akan segera membalasnya.
    </div>
      </div>

    </div>
            </div>
          </div>
        </div>

      </div>

    </div>

  </div>
      </section><!-- End Contact Section -->
      
<script>
        function kirimPesan() {
        // Ambil data dari form
        const nama = document.getElementById("nama").value;
        const email = document.getElementById("email").value;
        const nomor = document.getElementById("nomor").value;
        const jenisPertanyaan = document.getElementById("jenis_pertanyaan").value;
        const pesan = document.getElementById("pesan").value;

        // Reset pesan error
        document.getElementById("namaError").style.display = "none";
        document.getElementById("emailError").style.display = "none";
        document.getElementById("nomorError").style.display = "none";
        document.getElementById("jenisPertanyaanError").style.display = "none";
        document.getElementById("pesanError").style.display = "none";

        // Validasi input
        let valid = true;
        if (!nama) {
            document.getElementById("namaError").style.display = "block";
            valid = false;
        }
        if (!email) {
            document.getElementById("emailError").style.display = "block";
            valid = false;
        }
        if (!nomor) {
            document.getElementById("nomorError").style.display = "block";
            valid = false;
        }
        if (!jenisPertanyaan) {
            document.getElementById("jenisPertanyaanError").style.display = "block";
            valid = false;
        }
        if (!pesan) {
            document.getElementById("pesanError").style.display = "block";
            valid = false;
        }

        // Jika validasi gagal, hentikan proses kirim
        if (!valid) return;

        // Nomor tujuan WhatsApp (sesuaikan nomor ini)
        const nomorWhatsApp = "6281222318811"; // Ganti dengan nomor tujuan

        // Template pesan yang akan dikirim ke WhatsApp
        const templatePesan = `Halo, saya ${nama}
Email: ${email}
Nomor Telepon: ${nomor}
Jenis Pertanyaan: ${jenisPertanyaan}
Deskripsi Pertanyaan: ${pesan}`;

        // Membuat URL WhatsApp dengan template pesan
        const urlWhatsApp = `https://wa.me/${nomorWhatsApp}?text=${encodeURIComponent(templatePesan)}`;

        // Menampilkan notifikasi pesan terkirim
        document.getElementById("notification").style.display = "block";

        // Arahkan pengguna ke WhatsApp dengan pesan template
        window.open(urlWhatsApp, "_blank");

        // Mengosongkan form setelah pengiriman
        document.getElementById("whatsappForm").reset();

        // Sembunyikan notifikasi setelah beberapa detik (opsional)
        setTimeout(() => {
            document.getElementById("notification").style.display = "none";
        }, 3000); // Notifikasi akan hilang setelah 5 detik
    }
</script>      
      
<style>
    .custom-select {
    appearance: none; /* Menghapus dropdown default pada beberapa browser */
    -webkit-appearance: none;
    -moz-appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3E%3Cpath fill='gray' d='M1.5 3.5l6 6 6-6h-12z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 10px center;
    background-size: 16px 16px;
    padding-right: 30px; /* Memberi ruang untuk ikon */
}
</style>