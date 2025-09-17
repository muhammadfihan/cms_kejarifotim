<?php
// function get_CURL($url)
// {
//   $curl = curl_init();
//   curl_setopt($curl, CURLOPT_URL, $url);
//   curl_setopt($curl, CURLOPT_RETURNTRANSFER, 2);
//   $result = curl_exec($curl);
//   curl_close($curl);

//   return json_decode($result, true);
// }
// $result = get_CURL('https://www.googleapis.com/youtube/v3/channels?part=snippet,contentDetails,statistics&id=UC7x5qsM6Ce_-QOp7cpOg1-g&key=AIzaSyBhHERxr4iId5Bphiw3U5C8Qr3SMZ0k5PY');

// $youtubeProfilePic = $result['items'][0]['snippet']['thumbnails']['medium']['url'];
// $channelName = $result['items'][0]['snippet']['title'];
// $subscriber = $result['items'][0]['statistics']['subscriberCount'];

// // latest Video
// $urlLatesVideo = 'https://www.googleapis.com/youtube/v3/search?key=AIzaSyBhHERxr4iId5Bphiw3U5C8Qr3SMZ0k5PY&channelId=UC7x5qsM6Ce_-QOp7cpOg1-g&maxResults=2&order=date&part=snippet';
// $result = get_CURL($urlLatesVideo);
// $latesVideoId = $result['items'][0]['id']['videoId'];
// Instagram
?>



<?php
$query = $this->db->query("SELECT * FROM tbl_inbox WHERE inbox_status='1'");
$jum_pesan = $query->num_rows();
$query1 = $this->db->query("SELECT * FROM tbl_komentar WHERE komentar_status='0'");
$jum_komentar = $query1->num_rows();
?>
<?php
error_reporting(0);
function limit_words($string, $word_limit)
{
  $words = explode(" ", $string);
  return implode(" ", array_splice($words, 0, $word_limit));
}
?>
<!--CSS Style BG-->
<style type="text/css">
  body {
    background-image: url(theme/user/assets/img/bg2.jpg);
  }

  .ig-thumbnail {
    width: 100px;
    height: 100px;
    float: left;
    overflow: hidden;
  }

  .ig-thumbnail img {
    width: 100px;
  }
</style>
<!--end CSS Style BG-->
<!-- ======= Wallpaper Section ======= -->
<section id="hero" class="d-flex align-items-center" style="background: url('<?= !empty($hero->bghero)
                                                                                ? base_url('uploads/' . $hero->bghero)
                                                                                : base_url('theme/user/assets/img/default-bg.jpg'); ?>') 
      center center; background-size: cover;">
  <div class="container" data-aos="zoom-out" data-aos-delay="100">
    <div class="row">
      <div class="col-xl-2">
        <a class="logo" href="<?= base_url() ?>">
          <?php if (!empty($hero->logo)): ?>
            <img src="<?= base_url('uploads/' . $hero->logo); ?>" height="150" width="150" alt="Logo">
          <?php else: ?>
            <img src="<?= base_url('theme/user/assets/img/default.png'); ?>" height="150" width="150" alt="Default Logo">
          <?php endif; ?>
        </a>
        <br>
      </div>
      <div class="col-xl-10">
        <h1><?= !empty($hero->title) ? $hero->title : 'Default Title'; ?></h1>
        <h2><?= !empty($hero->subtitle) ? $hero->subtitle : ''; ?></h2>
        <br>
      </div>
    </div>
  </div>
</section>
<!-- Wallpaper Hero -->

<main id="main">
  <!-- ======= Pelayanan Publik Section ======= -->
  <section id="clients" class="clients">
    <div class="container" data-aos="zoom-in">
      <div class="clients-slider swiper">
        <div class="swiper-wrapper align-items-center text-center" style="margin-bottom:30px">
          <?php if (!empty($layanan)): ?>
            <?php foreach ($layanan as $item): ?>
              <div class="swiper-slide">
                <a href="<?= $item->link; ?>" target="_blank">
                  <img src="<?= base_url('uploads/' . $item->icon); ?>"
                    class="img-fluid"
                    alt="<?= $item->jenis_layanan; ?>">
                </a>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <div class="swiper-slide text-center">
              <!-- <p><i>Belum ada data layanan publik</i></p> -->
            </div>
          <?php endif; ?>
        </div>
        <div class="swiper-pagination"></div>
      </div>
    </div>

    <div class="container" data-aos="fade-up">
      <div class="section-title">
        <h2>Peningkatan Kualitas Pelayanan Publik</h2>
        <p>Peningkatan Kualitas Pelayanan Publik bertujuan untuk meningkatkan kualitas dan inovasi pelayanan public pada Kejaksaan Negeri Flores Timur secara berkala sesuai kebutuhan dan harapan Masyarakat</p>
      </div>
    </div>
  </section>
  <!-- End Pelayanan Publik Section -->

  <!-- ======= Tabs Tri Krama Section ======= -->
  <section id="tabs" class="tabs" style="background-color: white;">
    <div class="container" data-aos="fade-up">
      <ul class="nav nav-tabs row d-flex">
        <li class="nav-item col-3">
          <a href="https://pelayanan.kejaksaan.go.id/layanan/permohonan/jadwalsidang" class="nav-link active show" target="_blank">
            <i class="ri-scales-3-line"></i>
            <h4 class="d-none d-lg-block">Layanan Info Jadwal Sidang</h4>
          </a>
        </li>
        <li class="nav-item col-3">
          <a href="https://pelayanan.kejaksaan.go.id/layanan/permohonan/perkara-pidum" class="nav-link" target="_blank">
            <i class="ri-book-2-fill"></i>
            <h4 class="d-none d-lg-block">Layanan Info Perkara Pidum</h4>
          </a>
        </li>
        <li class="nav-item col-3">
          <a href="https://pelayanan.kejaksaan.go.id/layanan/permohonan/perkara-pidsus" class="nav-link" target="_blank">
            <i class="ri-bank-line"></i>
            <h4 class="d-none d-lg-block">Layanan Info Perkara Pidsus</h4>
          </a>
        </li>
        <li class="nav-item col-3">
          <a href="https://pelayanan.kejaksaan.go.id/layanan/permohonan/system?idLayanan=17&uuid=" class="nav-link" target="_blank">
            <i class="ri-file-user-line"></i>
            <h4 class="d-none d-lg-block">Layanan Info Kepegawaian</h4>
          </a>
        </li>
      </ul>
      <div class="tab-content">
        <div class="tab-pane active show" id="tab-1">
          <div class="row">
            <div class="col-lg-6 order-2 order-lg-1 mt-3 mt-lg-0" data-aos="fade-up" data-aos-delay="100">
              <h3>Doktrin Kejaksaan</h3>
              <p class="fst-italic">
                TRI KRAMA ADHYAKSA
              </p>
              <ul>
                <li><i class="ri-check-double-line"></i>Satya</li>
                <p>Kesetiaan yang bersumber pada rasa jujur,baik terhadap Tuhan yang Maha Esa,diri Pribadi dan Keluarga maupun kepada sesama Manusia</p>
                <li><i class="ri-check-double-line"></i>Adhi</li>
                <p>Kesempurnaan dalam bertugas dan yang berunsur utama Pemilikan rasa tanggung jawab terhadap Tuhan yang Maha Esa, Keluarga dan sesama Manusia</p>
                <li><i class="ri-check-double-line"></i>Wicaksana</li>
                <p>Bijaksana dalam tutur kata dan tingkah laku, khususnya dalam pengetrapan tugas dan kewenangannya</p>
              </ul>
            </div>
            <div class="col-lg-6 order-1 order-lg-2 text-center" data-aos="fade-up" data-aos-delay="200">
              <a class="logo" href="<?= base_url() ?>">
                <?php if (!empty($main->gambar_kajari)): ?>
                  <img src="<?= base_url('uploads/' . $main->gambar_kajari); ?>" height="400" width="540" alt="Logo">
                <?php else: ?>
                  <img src="<?= base_url('theme/user/assets/img/default.png'); ?>" height="550" width="550" alt="Default Logo">
                <?php endif; ?>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- End Tri Krama Section -->

  <!-- ======= Berita Section ======= -->
  <section id="testimonials" class="testimonials">
    <div class="container" data-aos="fade-up">
      <div class="section-title">
        <h2>Berita Kejaksaan Negeri Flores Timur</h2>
        <p>Update Mengenai berita tentang Kejaksaan Negeri Flores Timur</p>
      </div>
      <div class="testimonials-slider swiper" data-aos="fade-up" data-aos-delay="100">
        <div class="swiper-wrapper">
          <?php
          foreach ($post->result_array() as $j) :
            $post_id = $j['tulisan_id'];
            $post_judul = $j['tulisan_judul'];
            $post_isi = $j['tulisan_isi'];
            $post_author = $j['tulisan_author'];
            $post_image = $j['tulisan_gambar'];
            $post_tglpost = $j['tanggal'];
            $post_slug = $j['tulisan_slug'];
          ?>
            <div class="swiper-slide">
              <div class="testimonial-wrap">
                <div class="testimonial-item">
                  <img src="<?php echo base_url() . 'assets/images/' . $post_image; ?>" class="testimonial-img" alt="">
                  <h3><?php echo $post_judul; ?></h3>
                  <h4><?php echo $post_tglpost . ' | ' . $post_author; ?></h4>
                  <p>
                    <i class="bx bxs-quote-alt-left quote-icon-left"></i>
                    <?php echo limit_words($post_isi, 15) . '...'; ?>
                    <i class="bx bxs-quote-alt-right quote-icon-right"></i>
                  </p>
                  <a href="<?php echo base_url() . 'artikel/' . $post_slug; ?>" class="readmore stretched-link"><span>Baca Berita</span>&nbsp;<i class="bi bi-arrow-right"></i></a>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="swiper-pagination"></div>
        <div class="col-md-12 text-center">
          <p><a href="<?php echo base_url() . 'berita' ?>" class="btn btn-danger btn-outline with-arrow">View More <i class="icon-arrow-right"></i></a></p>
        </div>
      </div>
    </div>
  </section>
  <!-- End Berita Section -->

  <!-- ======= Team Section ======= -->
  <section id="team" class="team section-bg">
    <div class="container" data-aos="fade-up">
      <div class="section-title">
        <h2>Struktur Organisasi Kejaksaan Negeri Flores Timur</h2>
        <p>Pejabat Struktural yang bertanggungjawab atas pelaksanaan program serta Tugas Pokok dari masing-masing jabatannya</p>
      </div>
      <div class="row justify-content-center">
        <?php
        $data_array = $data->result_array();

        // Menampilkan item pertama (index 0)
        if (isset($data_array[0])) {
          $i = $data_array[0];
          $pegawai_id = $i['pegawai_id'];
          $pegawai_judul = $i['pegawai_judul'];
          $pegawai_isi = $i['pegawai_deskripsi'];
          $pegawai_tanggal = $i['tanggal'];
          $pegawai_author = $i['pegawai_author'];
          $pegawai_gambar = $i['pegawai_image'];
        ?>
          <div class="col-sm-2 d-flex align-items-stretch">
            <div class="member" data-aos="fade-up" data-aos-delay="100">
              <div class="member-img">
                <img src="<?php echo base_url() . 'assets/images/' . $pegawai_gambar; ?>" class="img-fluid" alt="">
              </div>
              <div class="member-info" align="Center">
                <h4><?php echo $pegawai_judul; ?></h4>
                <span><?php echo $pegawai_isi; ?></span>
              </div>
            </div>
          </div>
        <?php
        }
        ?>
      </div>
      <div class="row">
        <?php
        // Menampilkan item-item berikutnya (index 1 dan seterusnya)
        for ($j = 1; $j < count($data_array); $j++) {
          $i = $data_array[$j];
          $pegawai_id = $i['pegawai_id'];
          $pegawai_judul = $i['pegawai_judul'];
          $pegawai_isi = $i['pegawai_deskripsi'];
          $pegawai_tanggal = $i['tanggal'];
          $pegawai_author = $i['pegawai_author'];
          $pegawai_gambar = $i['pegawai_image'];
        ?>
          <div class="col-sm-2 d-flex align-items-stretch">
            <div class="member" data-aos="fade-up" data-aos-delay="100">
              <div class="member-img">
                <img src="<?php echo base_url() . 'assets/images/' . $pegawai_gambar; ?>" class="img-fluid" alt="">
              </div>
              <div class="member-info" align="Center">
                <h4><?php echo $pegawai_judul; ?></h4>
                <span><?php echo $pegawai_isi; ?></span>
              </div>
            </div>
          </div>
        <?php
        }
        ?>
      </div>
    </div>
  </section>

  <!-- End Team Section -->

  <!-- ======= Frequently Asked Questions Section ======= -->
  <section id="faq" class="faq">
    <div class="container" data-aos="fade-up">
      <div class="section-title">
        <h2>Pengumuman</h2>
      </div>
      <ul class="faq-list accordion" data-aos="fade-up">
        <?php
        foreach ($pengumuman->result_array() as $i) :
          $pengumuman_id = $i['pengumuman_id'];
          $pengumuman_nama = $i['pengumuman_nama'];
          $pengumuman_tanggal = $i['tanggal'];
          $pengumuman_deskripsi = $i['pengumuman_deskripsi'];
          $pengumuman_tempat = $i['pengumuman_tempat'];
          $pengumuman_waktu = $i['pengumuman_waktu'];
          $pengumuman_keterangan = $i['pengumuman_keterangan'];
          $pengumuman_author = $i['pengumuman_author'];
        ?>
          <li>
            <a data-bs-toggle="collapse" class="collapsed" data-bs-target="#faq1"><?php echo $pengumuman_nama; ?><i class="bx bx-chevron-down icon-show"></i><i class="bx bx-x icon-close"></i></a>
            <div id="faq1" class="collapse" data-bs-parent=".faq-list">
              <table class="table">
                <thead>
                  <tr>
                    <th scope="col">Deskripsi</th>
                    <th scope="col">Tempat</th>
                    <th scope="col">Waktu</th>
                    <th scope="col">Keterangan</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <th><?php echo $pengumuman_deskripsi; ?></th>
                    <td><?php echo $pengumuman_tempat; ?></td>
                    <td><?php echo $pengumuman_waktu; ?></td>
                    <td><?php echo $pengumuman_keterangan; ?></td>
                  </tr>
                </tbody>
              </table>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>
  <!-- End Frequently Asked Questions Section -->

  <!-- ======= Frequently Asked Questions Section ======= -->
  <section id="sosial" class="sosial" style="background-color: white;">
    <div class="container" data-aos="fade-up">


      <div class="row justify-content-center">
        <div class="col-md-4">
          <div class="row">
            <?php if (!empty($end->gambar1)): ?>
              <img src="<?= base_url('uploads/' . $end->gambar1); ?>">
            <?php else: ?>
              <img src="<?= base_url('theme/user/assets/img/default.png'); ?>" alt="Default Images">
            <?php endif; ?>
          </div>
        </div>
        <div class="col-md-4">
          <div class="row">
            <div class="col-md-2">
              <img src="<?= $youtubeProfilePic; ?>" width="50" class="rounded-circle img-thumbnail">
            </div>
            <div class="col-md-10">
              <h6><?= $channelName; ?></h6>
              <p><?= $subscriber; ?> Subscriber.</p>
              <div class="g-ytsubscribe" data-channelid="UC7x5qsM6Ce_-QOp7cpOg1-g" data-layout="default" data-count="default"></div>
            </div>
          </div>
          <div class="row">
            <div class="embed-responsive embed-responsive-16by9">
              <iframe class="embed-responsive-item" src="https://www.youtube.com/embed/<?= $latesVideoId ?>?rel=0" allowfullscreen></iframe>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="row">
            <?php if (!empty($end->gambar2)): ?>
              <img src="<?= base_url('uploads/' . $end->gambar2); ?>">
            <?php else: ?>
              <img src="<?= base_url('theme/user/assets/img/default.png'); ?>" alt="Default Images">
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
    </div>
    </div>
  </section>
  <!-- End Frequently Asked Questions Section -->
</main>
<script src="https://apis.google.com/js/platform.js"></script>