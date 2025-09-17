<!--CSS Style BG-->
<style type="text/css">
  body {
    background-image: url(theme/user/assets/img/bg2.jpg);
  }
</style>
<!--end CSS Style BG-->
<!-- ======= Breadcrumbs ======= -->
<section id="breadcrumbs" class="breadcrumbs">
  <div class="container">

    <ol>
      <li><a href="<?= base_url() ?>">Home</a></li>
      <li>galeri Kegiatan</li>
    </ol>
  </div>
</section><!-- End Breadcrumbs -->

<br>
<!-- ======= Portfolio Section ======= -->
<section id="portfolio" class="portfolio">
  <div class="container" data-aos="fade-up">

    <div class="section-title">
      <h2>Galeri Kegiatan</h2>
      <p>Kejaksaan Negeri Flores Timur</p>
    </div>
    <div class="row portfolio-container" data-aos="fade-up" data-aos-delay="200">
      <?php foreach ($data->result() as $row) : ?>
        <div class="col-lg-4 col-md-6 portfolio-item filter-app">
          <div class="portfolio-wrap">
            <img src="<?php echo base_url().'assets/images/'.$row->galeri_gambar;?>" class="img-fluid" alt="">
            <div class="portfolio-info">
              <h4><?php echo $row->galeri_judul;?></h4>
              <p></p>
              <div class="portfolio-links">
                <a href="<?php echo base_url().'assets/images/'.$row->galeri_gambar;?>" data-gallery="portfolioGallery" class="portfolio-lightbox" title="<?php echo $row->galeri_judul;?>"><i class="bx bx-plus"></i></a>
                <!--<a href="#" title="More Details"><i class="bx bx-link"></i></a>-->
              </div>
            </div>
          </div>
        </div>
      <?php endforeach;?>
    </div>

  </div>
    </section><!-- End Portfolio Section -->