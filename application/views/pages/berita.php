  <?php
  error_reporting(0);
  function limit_words($string, $word_limit){
    $words = explode(" ",$string);
    return implode(" ",array_splice($words,0,$word_limit));
  }
  ?>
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
        <li>Berita</li>
      </ol>
    </div>
  </section>
  <!-- End Breadcrumbs -->

  <br>
  <div class="container" data-aos="fade-up">
    <div class="section-title">
      <h2>ARTIKEL TERBARU</h2>
      <p>Kejaksaan Negeri Flores Timur</p>
    </div>
  </div>

  <!-- ======= Team Section ======= -->
  <section id="team" class="team">
    <div class="container">
      <div class="row">
        <?php
        foreach ($data->result_array() as $j) :
          $post_id=$j['tulisan_id'];
          $post_judul=$j['tulisan_judul'];
          $post_isi=$j['tulisan_isi'];
          $post_author=$j['tulisan_author'];
          $post_image=$j['tulisan_gambar'];
          $post_tglpost=$j['tanggal'];
          $post_slug=$j['tulisan_slug'];
          ?>
          <div class="col-lg-3 col-md-6 d-flex align-items-stretch">
            <div class="member">
              <div class="member-img">
                <img src="<?php echo base_url().'assets/images/'.$post_image;?>" class="img-fluid" alt="">
              </div>
              <div class="member-info">
                <h5><a href="<?php echo base_url().'artikel/'.$post_slug;?>"><?php echo $post_judul;?></a></h5>
                <span><?php echo $post_tglpost.' | '.$post_author;?></span>
                <p><?php echo limit_words($post_isi,10).'...';?></em></p>
                <p><a href="<?php echo base_url().'artikel/'.$post_slug;?>" class="btn btn-danger with-arrow">Selengkapnya <i class="icon-arrow-right"></i></a></p>
              </div>
            </div>
          </div>
        <?php endforeach;?>
      </div>
    </div>
    <center><?php echo $page;?></center>
  </section><!-- End Team Section -->
