<!--Counter Inbox-->
<?php
$query = $this->db->query("SELECT * FROM tbl_inbox WHERE inbox_status='1'");
$jum_pesan = $query->num_rows();
$query1 = $this->db->query("SELECT * FROM tbl_komentar WHERE komentar_status='0'");
$jum_komentar = $query1->num_rows();
?>
<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Panel Kejari Flotim | Pengumuman</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <link href="<?php echo base_url() . 'theme/admin/img/logo.png' ?>" rel="icon">
  <!-- Bootstrap 3.3.6 -->
  <link rel="stylesheet" href="<?php echo base_url() . 'assets/bootstrap/css/bootstrap.min.css' ?>">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="<?php echo base_url() . 'assets/font-awesome/css/font-awesome.min.css' ?>">
  <!-- DataTables -->
  <link rel="stylesheet" href="<?php echo base_url() . 'assets/plugins/datatables/dataTables.bootstrap.css' ?>">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?php echo base_url() . 'assets/dist/css/AdminLTE.min.css' ?>">
  <!-- AdminLTE Skins. Choose a skin from the css/skins
   folder instead of downloading all of them to reduce the load. -->
  <link rel="stylesheet" href="<?php echo base_url() . 'assets/dist/css/skins/_all-skins.min.css' ?>">
  <link rel="stylesheet" type="text/css" href="<?php echo base_url() . 'assets/plugins/toast/jquery.toast.min.css' ?>" />

  <?php
  function limit_words($string, $word_limit)
  {
    $words = explode(" ", $string);
    return implode(" ", array_splice($words, 0, $word_limit));
  }

  ?>

</head>

<body class="hold-transition skin-blue sidebar-mini">
  <div class="wrapper">

    <?php
    $this->load->view('admin/v_header');
    ?>
    <!-- Left side column. contains the logo and sidebar -->
    <aside class="main-sidebar">
      <!-- sidebar: style can be found in sidebar.less -->
      <section class="sidebar">

        <!-- /.search form -->
        <!-- sidebar menu: : style can be found in sidebar.less -->
        <ul class="sidebar-menu">
          <li class="header">Menu Utama</li>
          <li>
            <a href="<?php echo base_url() . 'admin/dashboard' ?>">
              <i class="fa fa-home"></i> <span>Dashboard</span>
              <span class="pull-right-container">
                <small class="label pull-right"></small>
              </span>
            </a>
          </li>
          <li class="treeview">
            <a href="#">
              <i class="fa fa-newspaper-o"></i>
              <span>Post</span>
              <span class="pull-right-container">
                <i class="fa fa-angle-left pull-right"></i>
              </span>
            </a>
            <ul class="treeview-menu">
              <li><a href="<?php echo base_url() . 'admin/tulisan/add_tulisan' ?>"><i class="fa fa-thumb-tack"></i> Add New</a></li>
              <li><a href="<?php echo base_url() . 'admin/tulisan' ?>"><i class="fa fa-list"></i> Post Lists</a></li>
              <li><a href="<?php echo base_url() . 'admin/kategori' ?>"><i class="fa fa-wrench"></i> Kategori</a></li>
            </ul>
          </li>
          <li class="treeview">
            <a href="#">
              <i class="fa fa-file-text"></i>
              <span>Content Management</span>
              <span class="pull-right-container">
                <i class="fa fa-angle-left pull-right"></i>
              </span>
            </a>
            <ul class="treeview-menu">
              <li><a href="<?php echo base_url() . 'admin/landingpage' ?>"><i class="fa fa-desktop"></i> Landing Page</a></li>
              <li><a href="<?php echo base_url() . 'admin/cmspidum' ?>"><i class="fa fa-gavel"></i> Pidum</a></li>
              <li><a href="<?php echo base_url() . 'admin/cmspidsus' ?>"><i class="fa fa-balance-scale"></i> Pidsus</a></li>
              <li><a href="<?php echo base_url() . 'admin/cmsdatun' ?>"><i class="fa fa-file-text"></i> Datun</a></li>
              <li><a href="<?php echo base_url() . 'admin/cmspembinaan' ?>"><i class="fa fa-users"></i> Pembinaan</a></li>
              <li><a href="<?php echo base_url() . 'admin/cmsintelijen' ?>"><i class="fa fa-search"></i> Intelijen</a></li>
              <li><a href="<?php echo base_url() . 'admin/cmspapbb' ?>"><i class="fa fa-archive"></i> PAPBB</a></li>
            </ul>
          </li>
          <li>
          <li>
            <a href="<?php echo base_url() . 'admin/pegawai' ?>">
              <i class="fa fa-user"></i> <span>Pegawai</span>
              <span class="pull-right-container">
                <small class="label pull-right"></small>
              </span>
            </a>
          </li>

          <li>
            <a href="<?php echo base_url() . 'admin/pengguna' ?>">
              <i class="fa fa-users"></i> <span>Pengguna</span>
              <span class="pull-right-container">
                <small class="label pull-right"></small>
              </span>
            </a>
          </li>

          <li class="treeview">
            <a href="#">
              <i class="fa fa-camera"></i>
              <span>Gallery</span>
              <span class="pull-right-container">
                <i class="fa fa-angle-left pull-right"></i>
              </span>
            </a>
            <ul class="treeview-menu">
              <li><a href="<?php echo base_url() . 'admin/album' ?>"><i class="fa fa-clone"></i> Album</a></li>
              <li><a href="<?php echo base_url() . 'admin/galeri' ?>"><i class="fa fa-picture-o"></i> Photos</a></li>
            </ul>
          </li>

          <li>
            <a href="<?php echo base_url() . 'admin/pengumuman' ?>">
              <i class="fa fa-comment"></i> <span>Pengumuman</span>
              <span class="pull-right-container">
                <small class="label pull-right bg-green"></small>
              </span>
            </a>
          </li>

          <li>
            <a href="<?php echo base_url() . 'admin/inbox' ?>">
              <i class="fa fa-envelope"></i> <span>Inbox</span>
              <span class="pull-right-container">
                <small class="label pull-right bg-green"><?php echo $jum_pesan; ?></small>
              </span>
            </a>
          </li>

          <li>
            <a href="<?php echo base_url() . 'administrator/logout' ?>">
              <i class="fa fa-sign-out"></i> <span>Sign Out</span>
              <span class="pull-right-container">
                <small class="label pull-right"></small>
              </span>
            </a>
          </li>


        </ul>
      </section>
      <!-- /.sidebar -->
    </aside>

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
      <!-- Content Header (Page header) -->
      <section class="content-header">
        <h1>
          Pengumuman
          <small></small>
        </h1>
        <ol class="breadcrumb">
          <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
          <li><a href="#">Pengumuman</a></li>
          <li class="active">List</li>
        </ol>
      </section>

      <!-- Main content -->
      <section class="content">
        <div class="row">
          <div class="col-xs-12">
            <div class="box">

              <div class="box">
                <div class="box-header">
                  <a class="btn btn-success btn-flat" data-toggle="modal" data-target="#myModal"><span class="fa fa-user-plus"></span> Add Pengumuman</a>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                  <table id="example1" class="table table-striped" style="font-size:13px;">
                    <thead>
                      <tr>
                        <th>Nama Pengumuman</th>
                        <th>Nama Deskripsi</th>
                        <th>Tempat</th>
                        <th>Waktu</th>
                        <th>Keterangan</th>
                        <th>Tanggal Post</th>
                        <th>Author</th>
                        <th style="text-align:right;">Aksi</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      $no = 0;
                      foreach ($pengumuman->result_array() as $i) :
                        $no++;
                        $pengumuman_id = $i['pengumuman_id'];
                        $pengumuman_nama = $i['pengumuman_nama'];
                        $pengumuman_tanggal = $i['tanggal'];
                        $pengumuman_deskripsi = $i['pengumuman_deskripsi'];
                        $pengumuman_tempat = $i['pengumuman_tempat'];
                        $pengumuman_waktu = $i['pengumuman_waktu'];
                        $pengumuman_keterangan = $i['pengumuman_keterangan'];
                        $pengumuman_author = $i['pengumuman_author'];
                      ?>
                        <tr>
                          <td><?php echo $pengumuman_nama; ?></td>
                          <td><?php echo $pengumuman_deskripsi; ?></td>
                          <td><?php echo $pengumuman_tempat; ?></td>
                          <td><?php echo $pengumuman_waktu; ?></td>
                          <td><?php echo $pengumuman_keterangan; ?></td>
                          <td><?php echo $pengumuman_tanggal; ?></td>
                          <td><?php echo $pengumuman_author; ?></td>

                          <td style="text-align:right;">
                            <a class="btn" data-toggle="modal" data-target="#ModalEdit<?php echo $pengumuman_id; ?>"><span class="fa fa-pencil"></span></a>
                            <a class="btn" data-toggle="modal" data-target="#ModalHapus<?php echo $pengumuman_id; ?>"><span class="fa fa-trash"></span></a>
                          </td>
                        </tr>
                      <?php endforeach; ?>
                    </tbody>
                  </table>
                </div>
                <!-- /.box-body -->
              </div>
              <!-- /.box -->
            </div>
            <!-- /.col -->
          </div>
          <!-- /.row -->
      </section>
      <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->
    <footer class="main-footer">
      <div class="pull-right hidden-xs">
        <b>Version</b> 1.0
      </div>
      <strong>Copyright &copy; 2024 <a href="https://www.instagram.com/masudjr_11?igsh=c2I3M2FzZDh3eDB6" target="_blank">Mas'ud Wahab</a>.</strong> All rights reserved.
    </footer>


    <div class="control-sidebar-bg"></div>
  </div>
  <!-- ./wrapper -->

  <!--Modal Add Pengguna-->
  <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true"><span class="fa fa-close"></span></span></button>
          <h4 class="modal-title" id="myModalLabel">Add Data Pengumuman</h4>
        </div>
        <form class="form-horizontal" action="<?php echo base_url() . 'admin/pengumuman/simpan_pengumuman' ?>" method="post" enctype="multipart/form-data">
          <div class="modal-body">

            <div class="form-group">
              <label class="col-sm-4 control-label">Nama Kegiatan</label>
              <div class="col-sm-7">
                <input type="text" name="xnama" class="form-control" placeholder="Nama Pengumuman" required />
              </div>
            </div>
            <div class="form-group">
              <label class="col-sm-4 control-label">Deskripsi</label>
              <div class="col-sm-7">
                <textarea id="ckeditor" name="xdeskripsi" required></textarea>
              </div>
            </div>
            <div class="form-group">
              <label class="col-sm-4 control-label">Tempat</label>
              <div class="col-sm-7">
                <input type="text" name="xtempat" class="form-control" placeholder="Tempat" required />
              </div>
            </div>
            <div class="form-group">
              <label class="col-sm-4 control-label">Waktu</label>
              <div class="col-sm-7">
                <input type="datetime-local" name="xwaktu" class="form-control" placeholder="Waktu" required />
              </div>
            </div>
            <div class="form-group">
              <label class="col-sm-4 control-label">Keterangan</label>
              <div class="col-sm-7">
                <input type="text" name="xketerangan" class="form-control" placeholder="Keterangan" required />
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default btn-flat" data-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary btn-flat" id="simpan">Publish</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!--Modal Edit Pengguna-->
  <?php foreach ($pengumuman->result_array() as $i) :
    $pengumuman_id = $i['pengumuman_id'];
    $pengumuman_nama = $i['pengumuman_nama'];
    $pengumuman_tanggal = $i['tanggal'];
    $pengumuman_deskripsi = $i['pengumuman_deskripsi'];
    $pengumuman_tempat = $i['pengumuman_tempat'];
    $pengumuman_waktu = $i['pengumuman_waktu'];
    $pengumuman_keterangan = $i['pengumuman_keterangan'];
    $pengumuman_author = $i['pengumuman_author'];
  ?>
    <div class="modal fade" id="ModalEdit<?php echo $pengumuman_id; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true"><span class="fa fa-close"></span></span></button>
            <h4 class="modal-title" id="myModalLabel">Edit Data Pengumuman</h4>
          </div>
          <form class="form-horizontal" action="<?php echo base_url() . 'admin/pengumuman/update_pengumuman' ?>" method="post" enctype="multipart/form-data">
            <div class="modal-body">

              <div class="form-group">
                <label for="inputUserName" class="col-sm-4 control-label">Nama Pengumuman</label>
                <div class="col-sm-7">
                  <input type="hidden" name="kode" value="<?php echo $pengumuman_id; ?>">
                  <input type="text" name="xnama" class="form-control" id="inputUserName" value="<?php echo $pengumuman_nama; ?>" placeholder="Username" required>
                </div>
              </div>
              <div class="form-group">
                <label for="inputUserName" class="col-sm-4 control-label">Deskripsi</label>
                <div class="col-sm-7">
                  <input type="text" name="xdeskripsi" class="form-control" value="<?php echo $pengumuman_deskripsi; ?>" id="inputUserName" placeholder="Username" required>
                </div>
              </div>
              <div class="form-group">
                <label for="inputUserName" class="col-sm-4 control-label">Tempat</label>
                <div class="col-sm-7">
                  <input type="text" name="xtempat" class="form-control" value="<?php echo $pengumuman_tempat; ?>" id="inputUserName" placeholder="Username" required>
                </div>
              </div>
              <div class="form-group">
                <label for="inputUserName" class="col-sm-4 control-label">Deskripsi</label>
                <div class="col-sm-7">
                  <input type="datetime-local" name="xwaktu" class="form-control" value="<?php echo $pengumuman_waktu; ?>" id="inputUserName" placeholder="Username" required>
                </div>
              </div>
              <div class="form-group">
                <label for="inputUserName" class="col-sm-4 control-label">Deskripsi</label>
                <div class="col-sm-7">
                  <input type="text" name="xketerangan" class="form-control" value="<?php echo $pengumuman_keterangan; ?>" id="inputUserName" placeholder="Username" required>
                </div>
              </div>


            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-default btn-flat" data-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-primary btn-flat" id="simpan">Update</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  <?php endforeach; ?>

  <?php foreach ($pengumuman->result_array() as $i) :
    $pengumuman_id = $i['pengumuman_id'];
    $pengumuman_nama = $i['pengumuman_nama'];
    $pengumuman_tanggal = $i['tanggal'];
    $pengumuman_deskripsi = $i['pengumuman_deskripsi'];
    $pengumuman_tempat = $i['pengumuman_tempat'];
    $pengumuman_waktu = $i['pengumuman_waktu'];
    $pengumuman_keterangan = $i['pengumuman_keterangan'];
    $pengumuman_author = $i['pengumuman_author'];
  ?>
    <!--Modal Hapus Pengguna-->
    <div class="modal fade" id="ModalHapus<?php echo $pengumuman_id; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true"><span class="fa fa-close"></span></span></button>
            <h4 class="modal-title" id="myModalLabel">Hapus Pengumuman</h4>
          </div>
          <form class="form-horizontal" action="<?php echo base_url() . 'admin/pengumuman/hapus_pengumuman' ?>" method="post" enctype="multipart/form-data">
            <div class="modal-body">
              <input type="hidden" name="kode" value="<?php echo $pengumuman_id; ?>" />
              <input type="hidden" value="<?php echo $pengumuman_keterangan; ?>" name="keterangan">
              <p>Apakah Anda yakin mau menghapus pengumuman <b><?php echo $pengumuman_nama; ?></b> ?</p>

            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-default btn-flat" data-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-primary btn-flat" id="simpan">Hapus</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  <?php endforeach; ?>




  <!-- jQuery 2.2.3 -->
  <script src="<?php echo base_url() . 'assets/plugins/jQuery/jquery-2.2.3.min.js' ?>"></script>
  <!-- Bootstrap 3.3.6 -->
  <script src="<?php echo base_url() . 'assets/bootstrap/js/bootstrap.min.js' ?>"></script>
  <!-- DataTables -->
  <script src="<?php echo base_url() . 'assets/plugins/datatables/jquery.dataTables.min.js' ?>"></script>
  <script src="<?php echo base_url() . 'assets/plugins/datatables/dataTables.bootstrap.min.js' ?>"></script>
  <!-- SlimScroll -->
  <script src="<?php echo base_url() . 'assets/plugins/slimScroll/jquery.slimscroll.min.js' ?>"></script>
  <!-- FastClick -->
  <script src="<?php echo base_url() . 'assets/plugins/fastclick/fastclick.js' ?>"></script>
  <!-- AdminLTE App -->
  <script src="<?php echo base_url() . 'assets/dist/js/app.min.js' ?>"></script>
  <!-- AdminLTE for demo purposes -->
  <script src="<?php echo base_url() . 'assets/dist/js/demo.js' ?>"></script>
  <script type="text/javascript" src="<?php echo base_url() . 'assets/plugins/toast/jquery.toast.min.js' ?>"></script>
  <!-- page script -->
  <script>
    $(function() {
      $("#example1").DataTable();
      $('#example2').DataTable({
        "paging": true,
        "lengthChange": false,
        "searching": false,
        "ordering": true,
        "info": true,
        "autoWidth": false
      });
    });
  </script>

  <?php if ($this->session->flashdata('msg') == 'success'): ?>
    <script type="text/javascript">
      $.toast({
        heading: 'Success',
        text: "Pengumuman Berhasil disimpan ke database.",
        showHideTransition: 'slide',
        icon: 'success',
        hideAfter: false,
        position: 'bottom-right',
        bgColor: '#7EC857'
      });
    </script>
  <?php elseif ($this->session->flashdata('msg') == 'info'): ?>
    <script type="text/javascript">
      $.toast({
        heading: 'Info',
        text: "Pengumuman berhasil di update",
        showHideTransition: 'slide',
        icon: 'info',
        hideAfter: false,
        position: 'bottom-right',
        bgColor: '#00C9E6'
      });
    </script>
  <?php elseif ($this->session->flashdata('msg') == 'success-hapus'): ?>
    <script type="text/javascript">
      $.toast({
        heading: 'Success',
        text: "Pengumuman Berhasil dihapus.",
        showHideTransition: 'slide',
        icon: 'success',
        hideAfter: false,
        position: 'bottom-right',
        bgColor: '#7EC857'
      });
    </script>
  <?php else: ?>

  <?php endif; ?>
</body>

</html>