<!--CSS Style BG-->
<style type="text/css">
  body {
    background-image: url(theme/user/assets/img/bg2.jpg);
  }
</style>
<style>
  .text-justify {
    text-align: justify;
  }
</style>
<!--end CSS Style BG-->
<!-- ======= Breadcrumbs ======= -->
<section id="breadcrumbs" class="breadcrumbs">
  <div class="container">

    <ol>
      <li><a href="<?= base_url() ?>">Home</a></li>
      <li>Bidang Pidum</li>
    </ol>
  </div>
</section><!-- End Breadcrumbs -->

<br>
<!-- ======= Portfolio Section ======= -->
<section id="portfolio" class="portfolio">
  <div class="container" data-aos="fade-up">
    <div class="section-title">
      <h2>Bidang Pidana Umum</h2>
      <p>Kejaksaan Negeri Flores Timur</p>
    </div>
  </div>
</section><!-- End Portfolio Section -->

<!-- ======= Blog Section ======= -->
<section id="blog" class="blog" style="background-color: white;">
  <div class="container" data-aos="fade-up">

    <div class="row" >

      <div class="col-lg-8 entries" >
        <article class="entry">
          <div class="content text-justify">
            <div class="blog-pagination">
                <!--
              <ul class="justify-content-center">
                <div class="post-img">
                  <img src="<?php echo base_url().'theme/user/assets/img/struktur/PIDUM-min.jpg'?>" alt="image"  class="img-fluid" alt="">
                </div>
              </ul> -->
            </div>
            <h2 class="title">BIDANG TINDAK PIDANA UMUM</h2>
            <p>
              Seksi Tindak Pidana Umum mempunyai tugas melaksanakan pengendalian, prapenuntutan, pemeriksaan tambahan, penuntutan, penetapan hakim dan putusan pengadilan, pengawasan terhadap pelaksanaan pidana bersyarat, pidana pengawasan, pengawasan terhadap pelaksanaan putusan lepas bersyarat dan tindakan hukum lainnya dalam perkara tindak pidana umum.
            </p>
            <blockquote>
              <table class="table">
                <thead>
                </thead>
                <tbody>
                 <tr>
                  <th scope="row"></th>
                  <td>Dalam melaksanakan tugasnya, Seksi Tindak Pidana Umum menyelenggarakan fungsi :</td>
                </tr>
                <tr> 
                  <th scope="row"></th>
                  <td>
                    <p>Penyiapan rumusan kebijaksanaan teknis kegiatan yustisial pidana umum di bidang tindak pidana umum berupa pemberian bimbingan, pembinaan dan pengamanan teknis.</p>
                    <p>Perencanaan, pelaksanaan dan pengendalian kegiatan prapenuntutan, pemeriksaan tambahan, penuntutan dalam perkara tindak pidana terhadap keamanan negara dan ketertiban umum, tindak pidana terhadap orang dan harta benda serta tindak pidana umum yang diatur diluar kitab undang-undang hukum pidana.</p>
                    <p>Pengendalian dan pelaksanaan penetapan hakim serta putusan pengadilan, pengawasan terhadap pelaksanaan pidana bersyarat, pidana pengawasan, pengawasan terhadap pelaksanaan putusan lepas bersyarat dan tindakan hukum lain dalam perkara tindak pidana umum serta pengadmintrasiannya.</p>
                    <p>Pembinaan kerjasama dan koordinasi dengan instansi serta pemberi bimbingan dan petunjuk teknis dalam penanganan perkara tindak pidana umum kepada penyidik.</p>
                    <p>Penyiapan saran, konsepsi tentang pendapat dan pertimbangan hukum Jaksa Agung mengenai perkara tindak pidana umum dan masalah hukum lainnya dalam kebijaksanaan penegakan hukum.</p>
                    <p>Pembinaan dan peningkatan kemampuan, keterampilan dan integritas kepribadian aparat tindak pidana umum daerah hukum kejaksaan negeri yang bersangkutan.</p>
                    <p>Pengamanan teknis atas pelaksanaan tugas dan wewenang kejaksaan di bidang tindak pidana umum.</p>
                    <p>Pengadministrasian dan pembuatan laporan di daerah hukum kejaksaan negeri yang bersangkutan.</p>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </article>
        <!-- End post article -->
      </div><!-- End blog entries list -->

      <div class="col-lg-4">
        <div class="sidebar">
          <div class="row">
           <div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
              <div class="carousel-item active">
                <img src="<?php echo base_url().'theme/user/assets/img/alur5.jpeg'?>" class="d-block w-100" alt="...">
              </div>
              <div class="carousel-item">
                <img src="<?php echo base_url().'theme/user/assets/img/alur6.jpeg'?>" class="d-block w-100" alt="...">
              </div>
              <div class="carousel-item">
                <img src="<?php echo base_url().'theme/user/assets/img/alur4.jpeg'?>" class="d-block w-100" alt="...">
              </div>
              <div class="carousel-item">
                <img src="<?php echo base_url().'theme/user/assets/img/alurptsp.jpg'?>" class="d-block w-100" alt="...">
              </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="prev">
              <span class="carousel-control-prev-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="next">
              <span class="carousel-control-next-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Next</span>
            </button>
          </div>
        </div>
        <!-- sidebar search formn-->
        <br>
        <div class="sidebar-item search-form">
          <form class="search_form" action="<?php echo base_url().'berita/search'?>" method="post">
            <input type="text" name="xfilter" class="form-control" placeholder="Search" required>
            <button type="submit" id="btncari"><i class="bi bi-search"></i></button>
          </form>
        </div>
        <!-- End sidebar search formn-->

        <!-- sidebar recent posts-->
        <h3 class="sidebar-title">Post Populer</h3>
        <div class="sidebar-item recent-posts">
          <?php foreach ($populer->result() as $row) : ?>
            <div class="post-item clearfix">
              <img src="<?php echo base_url().'assets/images/'.$row->tulisan_gambar;?>" alt="">
              <h4><a href="<?php echo base_url().'artikel/'.$row->tulisan_slug;?>"><?php echo $row->tulisan_judul;?></a></h4>
              <time datetime="2020-01-01"><i>by: <?php echo $row->tulisan_author;?> | <?php echo $row->tanggal;?></i></time>
            </div>
          <?php endforeach;?>
        </div>
        <!-- End sidebar recent posts-->

      </div><!-- End sidebar -->
    </div><!-- End blog sidebar -->

  </div>
</div>
    </section><!-- End Blog Section -->