 <!--Counter Inbox-->
 <?php 
 $query=$this->db->query("SELECT * FROM tbl_inbox WHERE inbox_status='1'");
 $jum_pesan=$query->num_rows();
 $query1=$this->db->query("SELECT * FROM tbl_komentar WHERE komentar_status='0'");
 $jum_komentar=$query1->num_rows();
 ?>   

 <?php 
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
      <li>Bidang Pembinaan</li>
    </ol>
  </div>
</section><!-- End Breadcrumbs -->

<br>
<!-- ======= Portfolio Section ======= -->
<section id="portfolio" class="portfolio">
  <div class="container" data-aos="fade-up">

    <div class="section-title">
      <h2>Bidang Pembinaan</h2>
      <p>Kejaksaan Negeri Flores Timur</p>
    </div>
  </div>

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
                    <img src="<?php echo base_url().'theme/user/assets/img/struktur/PEMBINAAN-min.jpg'?>" alt="image"  class="img-fluid" alt="">
                  </div>
                </ul> -->
              </div>
              <h2 class="title">BIDANG PEMBINAAN</h2>
              <p>
                Subbagian Pembinaan mempunyai tugas melakukan perencanaan program kerja dan anggaran, pengelolaan ketatausahaan kepegawaian, kesejahteraan pegawaian,keuangan, perlengkapan, organisasi dan tata laksana, pengelolaan teknis atas barang milik negara, pengelolaan data dan statistik kriminal, pelaksanaan evaluasi dan penguatan program reformasi birokrasi serta pemberian dukungan pelayanan teknis dan administrasi bagi seluruh satuan kerja di Lingkungan Kejaksaan Negeri yang bersangkutan dalam rangka memperlancar pelaksanaan tugas.
              </p>
              <blockquote> <br> <br>
                <table class="table">
                  <thead>
                  </thead>
                  <tbody>
                    <tr>
                      <p>Dalam melaksanakan tugas, Subbagian Pembinaan menyelenggarakan fungsi:</p>
                      <th scope="row">1</th>
                      <td>melakukan koordinasi, integrasi dan sinkronisasi serta membina kerja sama seluruh satuan kerja di Lingkungan Kejaksaan Negeri di bidang administrasi.</td>
                    </tr>
                    <tr>
                      <th scope="row">2</th>
                      <td>melakukan pembinaan organisasi dan tata laksana urusan ketatausahaan dan mengelola keuangan, kepegawaian, perlengkapan dan milik negara yang menjadi tanggung jawabnya.</td>
                    </tr>
                    <tr>
                      <th scope="row">3</th>
                      <td>melakukan pembinaan dan peningkatan kemampuan, keterampilan dan integritas kepribadian aparat Kejaksaan di daerah hukumnya.</td>
                    </tr>
                    <tr>
                      <th scope="row">4</th>
                      <td>melaksanakan pengelolaan data dan statistik kriminal serta penerapan dan pengembangan teknologi informasi di Lingkungan Kejaksaan Negeri.</td>
                    </tr>
                    <tr>
                      <th scope="row">5</th>
                      <td>pelaksanaan program reformasi birokrasi.</td>
                    </tr>
                  </tbody>
                </table>

                <table class="table">
                  <thead>
                  </thead>
                  <tbody>
                   <tr>
                    <p>Subbagian Pembinaan terdiri atas:</p>
                    <th scope="row">1</th>
                    <td>Urusan Kepegawaian.</td>
                  </tr>
                  <tr>
                    <th scope="row">2</th>
                    <td>Urusan Keuangan dan Penerimaan Negara Bukan Pajak.</td>
                  </tr>
                  <tr>
                    <th scope="row">3</th>
                    <td>Urusan Perlengkapan.</td>
                  </tr>
                  <tr>
                    <th scope="row">4</th>
                    <td>Urusan Tata Usaha & Perpustakaan.</td>
                  </tr>
                  <tr>
                    <th scope="row">5</th>
                    <td>Urusan Data Statistik Kriminal dan Teknologi Informasi.</td>
                  </tr>
                </tbody>
              </table>
              <table class="table">
                <thead>
                </thead>
                <tbody>
                 <tr>
                  <th scope="row"></th>
                  <td><p>URUSAN  KEPEGAWAIAN</p>Urusan Kepegawaian mempunyai tugas melakukan urusan kepegawaian, peningkatan integritas dan kepribadian serta kesejahteraan pegawai.</td>
                </tr>
                <tr> 
                  <th scope="row"></th>
                  <td><p>URUSAN KEUANGAN DAN PENERIMAAN NEGARA BUKAN PAJAK</p>Urusan Keuangan dan Penerimaan Negara Bukan Pajak mempunyai tugas melakukan urusan keuangan dan pengelolaan Penerimaan Negara Bukan Pajak.</td>
                </tr>
                <tr>
                  <th scope="row"></th>
                  <td> <p>URUSAN PERLENGKAPAN</p>Urusan Perlengkapan mempunyai tugas melakukan urusan perlengkapan dan kerumahtanggaan.</td>
                </tr>
                <tr>

                  <th scope="row"></th>
                  <td><p>URUSAN TATA USAHA & PERPUSTAKAAN </p>Urusan Tata Usaha dan Perpustakaan mempunyai tugas melakukan urusan ketatausahaan, perpustakaan dan dokumentasi hukum</td>
                </tr>
                <tr>

                  <th scope="row"></th>
                  <td><p>URUSAN DATA STATISTIK KRIMINAL DAN TEKNOLOGI INFORMASI </p>Urusan Data Statistik Kriminal dan Teknologi Informasi mempunyai tugas melakukan urusan pengelolaan data statistik kriminal dan penerapan dan pengembangan tehnologi informasi.</td>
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