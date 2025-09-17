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
      <li>Contact</li>
    </ol>
  </div>
</section><!-- End Breadcrumbs -->

<!-- ======= Contact Section ======= -->
<section id="contact" class="contact">
  <div class="container" data-aos="fade-up">

    <div class="section-title">
      <h2>Hubungi Kami</h2>
      <p>Kejaksaan Negeri Flores Timur</p>
    </div>

    <div class="row" data-aos="fade-up" data-aos-delay="100">

      <div class="col-lg-6">

        <div class="row">
          <div class="col-md-12">
            <div class="info-box" style="background-color: white;">
              <i class="bx bx-map"></i>
              <h3>Alamat</h3>
              <p>Jl. Jend. Sudirman No.50, Sarotari, Kec. Larantuka,<br> Kabupaten Flores Timur, Nusa Tenggara Timur.</p>
            </div>
          </div>
          <div class="col-md-6">
            <div class="info-box mt-4" style="background-color: white;">
              <i class="bx bx-envelope"></i>
              <h3>Email</h3>
              <p>kejariflotim11@gmail.com</p>
            </div>
          </div>
          <div class="col-md-6">
            <div class="info-box mt-4" style="background-color: white;">
              <i class="bx bx-phone-call"></i>
              <h3>Official Phone</h3>
              <p>+62812-2231-8811</p>
            </div>
          </div>
        </div>

      </div>

      <div class="col-lg-6">
        <form method="post" action="<?php echo base_url().'contact/kirim_pesan'?>" role="form" class="">
          <div class="row">
            <div class="col-md-6 form-group">
              <input type="text" name="nama" class="form-control" placeholder="Nama" required>
            </div>
            <div class="col-md-6 form-group mt-3 mt-md-0">
              <input type="email" class="form-control" name="email" placeholder="Email" required>
            </div>
          </div>
          <div class="form-group mt-3">
            <textarea class="form-control" name="pesan" id="" rows="5" placeholder="Message" required></textarea>
          </div>
          <br>
          <div class="my-3">
            <div class="sent-message"><?php echo $this->session->flashdata('msg');?></div>
          </div>
          <div class="text-center"><input value="Kirim Pesan" class="btn btn-danger" type="submit"></div>
        </form>
      </div>

    </div>

  </div>
      </section><!-- End Contact Section -->