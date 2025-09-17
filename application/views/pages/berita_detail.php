<!-- ======= Breadcrumbs ======= -->
<?php
error_reporting(0);
$b=$data->row_array();
$url=base_url().'artikel/'.$b['tulisan_slug'];
$img=base_url().'assets/images/'.$b['tulisan_gambar'];
$title=$b['tulisan_judul'];
$author=$b['tulisan_author'];
$date=$b['tanggal'];
$kategori=$b['tulisan_kategori_nama'];
$deskripsi=strip_tags($b['tulisan_isi']);
$isi=$b['tulisan_isi'];
$views=$b['tulisan_views'];
$rating=$b['tulisan_rating'];
?> 

<!--end CSS Style BG-->
<section id="breadcrumbs" class="breadcrumbs">
  <div class="container">

    <ol>
      <li><a href="<?= base_url() ?>">Home</a></li>
      <li>Berita</li>
    </ol>
  </div>
</section><!-- End Breadcrumbs -->
<!--CSS Style BG-->
<style type="text/css">
  body {
    background-image: url(theme/user/assets/img/bg2.jpg);
  };
</style>
<style>
  .text-justify {
    text-align: justify;
  }
</style>
<!-- ======= Berita Section ======= -->
<section id="berita" class="blog">
  <div class="container" data-aos="fade-up">

    <div class="row">

      <div class="col-lg-8 entries">

        <article class="entry">



          <h2 class="entry-title"><a href="<?php echo $url;?>"><?php echo $title;?></a>
          </h2>
          <div class="entry-meta">
            <ul>
              <li class="d-flex align-items-center"><i class="bi bi-person"></i><a href="#"><?php echo $author;?></a></li>
              <li class="d-flex align-items-center"><i class="bi bi-clock"></i><a href="#"><time datetime="2020-01-01"><?php echo $date;?></time></a></li>
              <li class="d-flex align-items-center"><i class="bi bi-chat-dots"></i> <a href="#">Kategori: <?php echo $kategori;?></a></li>
              <li class="d-flex align-items-center"><i class="bi bi-chat-dots"></i> <a href="#"><?php echo $views;?> kali dibaca</a></li>
              <li class="d-flex align-items-center"><i class="bi bi-chat-dots"></i> <a href="#">Rating: <?php echo $rating;?></a></li>
            </ul>
          </div>
          <br>
        <div class="entry-img align-items-center">
          <img src="<?php echo $img;?>" alt="<?php echo $title;?>" class="img-fluid" style="max-height: 500px; object-fit: contain; width: 100%;">
        </div>


          <div class="entry-content">
            <div class="text-justify">
                <p>
                 <?php echo $isi;?>
               </p>
            </div>
                
           
           <?php if($rate->num_rows()>0):?>

           <?php else:?>
            <div class="alert alert-success">
              <strong>Apakah pendapat Anda tentang artikel ini?</strong><br/><br/>
              <a class="btn btn-sm" href="<?php echo base_url().'berita/good/'.$b['tulisan_slug'];?>" title="Good"><i class="bi bi-star"></i></a>
              <a class="btn btn-sm" href="<?php echo base_url().'berita/like/'.$b['tulisan_slug'];?>" title="Like"><i class="bi bi-star"></i></a>
              <a class="btn btn-sm" href="<?php echo base_url().'berita/love/'.$b['tulisan_slug'];?>" title="Love"><i class="bi bi-star"></i></a>
              <a class="btn btn-sm" href="<?php echo base_url().'berita/verygood/'.$b['tulisan_slug'];?>" title="Very Good"><i class="bi bi-star"></i></a>
              <a class="btn btn-sm" href="<?php echo base_url().'berita/genius/'.$b['tulisan_slug'];?>" title="Genius"><i class="bi bi-star"></i></a>
            </div>
          <?php endif;?>
          <h4>Share:</h4>
          <div>
            <a class="popup2 btn btn-danger btn-sm" href="https://api.whatsapp.com/send?text=<?php echo $url; ?>" title="Bagikan ke Whatsapp" target="_blank"><i class="bi bi-whatsapp"></i> Whatsaap</a>
            <a class="popup2 btn btn-danger btn-sm" target="_parent" href="https://www.facebook.com/dialog/share?app_id=966242223397117&display=popup&href=<?php echo $url;?>" title="Bagikan ke Facebook"><i class="bi bi-facebook"></i> Facebook</a>
            <a class="popup2 btn btn-danger btn-sm" href="http://twitter.com/share?source=sharethiscom&text=<?php echo $b['tulisan_judul'];?>&url=<?php echo $url; ?>&via=badoey" title="Bagikan ke Twitter"><i class="bi bi-twitter-x"></i> Twitter</a>
            <a class="popup2 btn btn-danger btn-sm" href="javascript:void((function()%7Bvar%20e=document.createElement(&apos;script&apos;);e.setAttribute(&apos;type&apos;,&apos;text/javascript&apos;);e.setAttribute(&apos;charset&apos;,&apos;UTF-8&apos;);e.setAttribute(&apos;src&apos;,&apos;http://assets.pinterest.com/js/pinmarklet.js?r=&apos;+Math.random()*99999999);document.body.appendChild(e)%7D)());" title="Bagikan ke Pinterest"><i class="bi bi-pinterest"></i> Pinterest</a>
          </div>
        </div>
      </article><!-- End berita entry -->
    </div><!-- End berita entries list -->




    <div class="col-lg-4">

      <div class="sidebar">

        <!-- sidebar search formn-->
        <h3 class="sidebar-title">Search</h3>
        <div class="sidebar-item search-form">
          <form class="search_form" action="<?php echo base_url().'berita/search'?>" method="post">
            <input type="text" name="xfilter" class="form-control" placeholder="Search" required>
            <button type="submit" id="btncari"><i class="bi bi-search"></i></button>
          </form>
        </div>
        <!-- End sidebar search formn-->

        <!-- sidebar categories-->
        <h3 class="sidebar-title">Kategori</h3>
        <div class="sidebar-item categories">
          <ul>
            <?php foreach($kat->result() as $i):?>
              <li><a href="<?php echo base_url().'berita/kategori/'.$i->kategori_id;?>"> <span><?php echo $i->kategori_nama.' ('.$i->jml.')';?></span></a></li>
            <?php endforeach;?>
          </ul>
        </div>
        <!-- End sidebar categories-->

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

        <!-- sidebar posts terbaru-->
        <h3 class="sidebar-title">Post Terbaru</h3>
        <div class="sidebar-item recent-posts">
          <?php foreach ($terbaru->result() as $row) : ?>
            <div class="post-item clearfix">
              <img src="<?php echo base_url().'assets/images/'.$row->tulisan_gambar;?>" alt="">
              <h4><a href="<?php echo base_url().'artikel/'.$row->tulisan_slug;?>"><?php echo $row->tulisan_judul;?></a></h4>
              <time datetime="2020-01-01"><i>by: <?php echo $row->tulisan_author;?> | <?php echo $row->tanggal;?></i></time>
            </div>
          <?php endforeach;?>
        </div>
        <!-- End sidebar new posts-->

      </div><!-- End sidebar -->

    </div><!-- End Berita sidebar -->

  </div>
</div>
</section><!-- End Berita Section -->
