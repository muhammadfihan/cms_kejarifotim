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
  <title>Panel Kejari Flotim | Kategori</title>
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
  <link rel="stylesheet" type="text/css"
    href="<?php echo base_url() . 'assets/plugins/toast/jquery.toast.min.css' ?>" />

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
              <li><a href="<?php echo base_url() . 'admin/tulisan/add_tulisan' ?>"><i class="fa fa-thumb-tack"></i> Add
                  New</a></li>
              <li><a href="<?php echo base_url() . 'admin/tulisan' ?>"><i class="fa fa-list"></i> Post
                  Lists</a></li>
              <li class=""><a href="<?php echo base_url() . 'admin/kategori' ?>"><i class="fa fa-wrench"></i>
                  Kategori</a>
              </li>
            </ul>
          </li>
          <li class="treeview active">
            <a href="#">
              <i class="fa fa-file-text"></i>
              <span>Content Management</span>
              <span class="pull-right-container">
                <i class="fa fa-angle-left pull-right"></i>
              </span>
            </a>
            <ul class="treeview-menu">
              <li class="active"><a href="<?php echo base_url() . 'admin/landingpage' ?>"><i class="fa fa-desktop"></i> Landing Page</a></li>
              <li><a href="<?php echo base_url() . 'admin/cmspidum' ?>"><i class="fa fa-gavel"></i> Pidum</a></li>
              <li><a href="<?php echo base_url() . 'admin/cmspidsus' ?>"><i class="fa fa-balance-scale"></i> Pidsus</a></li>
              <li><a href="<?php echo base_url() . 'admin/cmsdatun' ?>"><i class="fa fa-file-text"></i> Datun</a></li>
              <li><a href="<?php echo base_url() . 'admin/cmspembinaan' ?>"><i class="fa fa-users"></i> Pembinaan</a></li>
              <li><a href="<?php echo base_url() . 'admin/cmsintelijen' ?>"><i class="fa fa-search"></i> Intelijen</a></li>
              <li><a href="<?php echo base_url() . 'admin/cmspapbb' ?>"><i class="fa fa-archive"></i> PAPBB</a></li>
            </ul>
          </li>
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
              <li><a href="<?php echo base_url() . 'admin/album' ?>"><i class="fa fa-clone"></i> Album</a>
              </li>
              <li><a href="<?php echo base_url() . 'admin/galeri' ?>"><i class="fa fa-picture-o"></i>
                  Photos</a></li>
            </ul>
          </li>

          <li>
            <a href="<?php echo base_url() . 'admin/agenda' ?>">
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
          Content Management Landing Page
          <small></small>
        </h1>
        <ol class="breadcrumb">
          <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
          <li><a href="#">Post</a></li>
          <li class="active">Landing Page</li>
        </ol>
        <div class="box box-primary">
          <form action="<?= base_url('admin/landingpage/update'); ?>" method="post" enctype="multipart/form-data">
            <div class="box-header with-border">
              <div class="row">
                <div class="col-md-6">
                  <h3 class="box-title">Header Logo Section</h3>
                </div>
                <div class="col-md-6">
                  <div class="row">
                    <div class="col-sm-12 text-right">
                      <?php if (!empty($tbl_header) && isset($tbl_header->id)): ?>
                        <a class="btn-delete" href="<?= base_url('admin/landingpage/delete_header/' . $tbl_header->id); ?>">
                          <button class="btn btn-danger btn-flat ">
                            <span class="fa fa-trash"></span> Delete
                          </button>
                        </a>
                      <?php else: ?>
                        <button class="btn btn-danger btn-flat" disabled>
                          <span class="fa fa-trash"></span> Delete
                        </button>
                      <?php endif; ?>
                      <button type="submit" class="btn btn-primary btn-flat "><span class="fa fa-pencil"></span>
                        Publish</button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <div class="row">
                <div class="col-md-4">
                  <label for="logoheaderUpload" class="control-label">Upload Logo Header</label>
                  <input type="file" id="logoheaderInput" name="logo" class="form-control" accept="image/*">

                  <!-- Preview Logo -->
                  <div id="logoheaderPreviewWrapper" class="logoheader-preview-wrapper" style="margin-top:10px;">
                    <?php if (!empty($tbl_header->logo)): ?>
                      <img src="<?= base_url('uploads/' . $tbl_header->logo); ?>"
                        id="logoheaderPreview"
                        class="img-responsive logoheader-preview"
                        alt="Logo Instansi"
                        style="max-height:100px;">
                    <?php else: ?>
                      <p><i>Belum ada logo yang diupload</i></p>
                    <?php endif; ?>
                  </div>
                </div>
                <div class="col-md-8">
                  <label for="nama_instansi" class=" control-label">Nama Instansi</label>
                  <input type="text" id="nama_instansi" name="nama_instansi"
                    value="<?= !empty($tbl_header) && !empty($tbl_header->nama_instansi) ? $tbl_header->nama_instansi : ''; ?>"
                    class="form-control"
                    placeholder="Example : Kejaksaan Negeri Flores Timur"
                    required />
                </div>
                <!-- /.col -->
                <!-- /.box-body -->
              </div>
            </div>
          </form>
          <!-- /.box -->
          <div class="row">
            <div class="col-md-12">
              <form action="<?= base_url('admin/landingpage/update_hero'); ?>" method="post" enctype="multipart/form-data">
                <div class="box box-danger">
                  <div class="box-header with-border">
                    <div class="row">
                      <div class="col-md-6">
                        <h3 class="box-title">Hero Section</h3>
                      </div>
                      <div class="col-md-6">
                        <div class="row">
                          <div class="col-sm-12 text-right">
                            <?php if (!empty($tbl_hero) && isset($tbl_hero->id)): ?>
                              <a class="btn-delete" href="<?= base_url('admin/landingpage/delete_hero/' . $tbl_hero->id); ?>">
                                <button class="btn btn-danger btn-flat ">
                                  <span class="fa fa-trash"></span> Delete
                                </button>
                              </a>
                            <?php else: ?>
                              <button class="btn btn-danger btn-flat" disabled>
                                <span class="fa fa-trash"></span> Delete
                              </button>
                            <?php endif; ?>
                            <button type="submit" class="btn btn-primary btn-flat "><span class="fa fa-pencil"></span>
                              Publish</button>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <!-- /.box-body -->
                </div>
                <!-- /.box-body -->
                <div class="box-body">
                  <div class="row">
                    <div class="col-md-4">
                      <label for="logoUpload" class="control-label">Upload Logo Utama</label>
                      <input type="file" id="logoInput" name="logo" class="form-control" accept="image/*">
                      <div id="logoPreviewWrapper" class="logo-preview-wrapper" style="margin-top:10px;">
                        <?php if (!empty($tbl_hero->logo)): ?>
                          <img src="<?= base_url('uploads/' . $tbl_hero->logo); ?>"
                            id="logoPreview"
                            class="img-responsive logo-preview"
                            alt="Logo Instansi"
                            style="max-height:100px;">
                        <?php else: ?>
                          <p><i>Belum ada logo yang diupload</i></p>
                        <?php endif; ?>
                      </div>
                    </div>
                    <div class="col-md-8">
                      <label for="namaInstansi" class=" control-label">Title</label>
                      <input type="text" id="title" name="title"
                        value="<?= !empty($tbl_hero) && !empty($tbl_hero->title) ? $tbl_hero->title : ''; ?>"
                        class="form-control"
                        placeholder="Example : Selamat Datang..."
                        required />
                    </div>
                    <!-- /.col -->
                    <!-- /.box-body -->
                  </div>
                </div>
                <div class="box-body">
                  <div class="row">
                    <div class="col-md-12">
                      <label for="namaInstansi" class=" control-label">Description</label>
                      <textarea name="subtitle" class="form-control" id="ckeditor">
<?= !empty($tbl_hero) && !empty($tbl_hero->subtitle) ? $tbl_hero->subtitle : ''; ?>
</textarea>
                    </div>
                    <!-- /.col -->
                    <!-- /.box-body -->
                  </div>
                </div>

                <div class="box-body">
                  <div class="row">
                    <div class="col-md-12">
                      <label for="heroUpload" class="control-label">Upload Background Hero</label>
                      <input type="file" id="heroInput" name="bghero" class="form-control" accept="image/*">
                      <!-- Preview Logo -->
                      <div id="heroPreviewWrapper" class="hero-preview-wrapper" style="margin-top:10px;">
                        <?php if (!empty($tbl_hero->bghero)): ?>
                          <img src="<?= base_url('uploads/' . $tbl_hero->bghero); ?>"
                            id="heroPreview"
                            class="img-responsive hero-preview"
                            alt="Logo Instansi"
                            style="max-height:800px;">
                        <?php else: ?>
                          <p><i>Belum ada background yang diupload</i></p>
                        <?php endif; ?>
                      </div>
                      <!-- /.col -->
                      <!-- /.box-body -->
                    </div>
                  </div>
              </form>
            </div>
            <!-- /.box -->
          </div>
          <!-- /.box -->
          <!-- /.box -->
        </div>

        <div class="row">
          <div class="col-md-12">
            <div class="box box-primary">
              <form action="<?= base_url('admin/landingpage/update_main'); ?>" method="post" enctype="multipart/form-data">
                <div class="box-header">
                  <div class="row">
                    <div class="col-md-6">
                      <h3 class="box-title">Main Section</h3>
                    </div>
                    <div class="col-md-6">
                      <div class="row">
                        <div class="col-sm-12 text-right">
                          <?php if (!empty($tbl_main) && isset($tbl_main->id)): ?>
                            <a class="btn-delete" href="<?= base_url('admin/landingpage/delete_main/' . $tbl_main->id); ?>">
                              <button class="btn btn-danger btn-flat ">
                                <span class="fa fa-trash"></span> Delete
                              </button>
                            </a>
                          <?php else: ?>
                            <button class="btn btn-danger btn-flat" disabled>
                              <span class="fa fa-trash"></span> Delete
                            </button>
                          <?php endif; ?>
                          <button type="submit" class="btn btn-primary btn-flat "><span class="fa fa-pencil"></span>
                            Publish</button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- /.box-body -->
                <div class="box-body">
                  <div class="row">
                    <div class="col-md-6">
                      <label for="kajariUpload" class="control-label">Upload Foto Kajari</label>
                      <input type="file" id="kajariInput" name="gambar_kajari" class="form-control" accept="image/*">
                      <!-- Preview Logo -->
                      <div id="kajariPreviewWrapper" class="kajari-preview-wrapper" style="margin-top:10px;">
                        <?php if (!empty($tbl_main->gambar_kajari)): ?>
                          <img src="<?= base_url('uploads/' . $tbl_main->gambar_kajari); ?>"
                            id="kajariPreview"
                            class="img-responsive kajari-preview"
                            alt="Foto Kajari">
                        <?php else: ?>
                          <p><i>Belum ada gambar yang diupload</i></p>
                        <?php endif; ?>
                      </div>
                      <!-- /.col -->
                      <!-- /.box-body -->
                    </div>
                  </div>
                </div>
              </form>
            </div>
            <!-- /.box -->

          </div>
          <!-- /.box -->
          <!-- /.box -->
        </div>
        <div class="row">
          <div class="col-md-12">
            <form action="<?= base_url('admin/landingpage/update_end'); ?>" method="post" enctype="multipart/form-data">
              <div class="box box-danger">
                <div class="box-header with-border">
                  <div class="row">
                    <div class="col-md-6">
                      <h3 class="box-title">End Section</h3>
                    </div>
                    <div class="col-md-6">
                      <div class="row">
                        <div class="col-sm-12 text-right">
                          <?php if (!empty($tbl_end) && isset($tbl_end->id)): ?>
                            <a class="btn-delete" href="<?= base_url('admin/landingpage/delete_end/' . $tbl_end->id); ?>">
                              <button class="btn btn-danger btn-flat ">
                                <span class="fa fa-trash"></span> Delete
                              </button>
                            </a>
                          <?php else: ?>
                            <button class="btn btn-danger btn-flat" disabled>
                              <span class="fa fa-trash"></span> Delete
                            </button>
                          <?php endif; ?>
                          <button type="submit" class="btn btn-primary btn-flat "><span class="fa fa-pencil"></span>
                            Publish</button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- /.box-body -->
              </div>
              <!-- /.box-body -->
              <div class="box-body">
                <div class="row">
                  <div class="col-md-6">
                    <label for="gambar1Upload" class="control-label">Gambar 1</label>
                    <input type="file" id="gambar1Input" name="gambar1" class="form-control" accept="image/*">
                    <!-- Preview Logo -->
                    <div id="gambar1PreviewWrapper" class="gambar1-preview-wrapper" style="margin-top:10px;">
                      <?php if (!empty($tbl_end->gambar1)): ?>
                        <img src="<?= base_url('uploads/' . $tbl_end->gambar1); ?>"
                          id="gambar1Preview"
                          class="img-responsive gambar1-preview"
                          alt="Gambar">
                      <?php else: ?>
                        <p><i>Belum ada gambar yang diupload</i></p>
                      <?php endif; ?>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <label for="gambar2Upload" class="control-label">Gambar 2</label>
                    <input type="file" id="gambar2Input" name="gambar2" class="form-control" accept="image/*">
                    <!-- Preview Logo -->
                    <div id="gambar2PreviewWrapper" class="gambar2-preview-wrapper" style="margin-top:10px;">
                      <?php if (!empty($tbl_end->gambar2)): ?>
                        <img src="<?= base_url('uploads/' . $tbl_end->gambar2); ?>"
                          id="gambar2Preview"
                          class="img-responsive gambar2-preview"
                          alt="Gambar">
                      <?php else: ?>
                        <p><i>Belum ada gambar yang diupload</i></p>
                      <?php endif; ?>
                    </div>
                  </div>
                  <!-- /.col -->
                  <!-- /.box-body -->
                </div>
              </div>
            </form>
          </div>
          <!-- /.box -->
        </div>
        <div class="row">
          <div class="col-md-12">
            <div class="box box-primary">
              <div class="box-header with-border">
                <div class="row">
                  <div class="col-md-6">
                    <h3 class="box-title">Layanan Publik</h3>
                  </div>
                  <div class="col-md-12">
                    <div class="row">
                      <div class="col-md-12 text-right">
                        <button data-toggle="modal" data-target="#createModal" class="btn btn-primary btn-flat "><span class="fa fa-pencil"></span>
                          Tambah Layanan</button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <!-- /.box-body -->
            </div>
            <!-- /.box-body -->
            <div class="box-body">
              <div class="table-responsive">
                <table class="table table-bordered table-striped">
                  <thead class="thead-dark">
                    <tr>
                      <th style="width: 60px;">#</th>
                      <th style="width: 100px;">Icon</th>
                      <th>Jenis Layanan</th>
                      <th>Link</th>
                      <th style="width: 150px;">Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php if (!empty($layanan)): ?>
                      <?php $no = 1;
                      foreach ($layanan as $row): ?>
                        <tr>
                          <td><?= $no++; ?></td>
                          <td>
                            <?php if (!empty($row->icon)): ?>
                              <img src="<?= base_url('uploads/' . $row->icon); ?>"
                                alt="icon" class="img-thumbnail" style="max-width:60px;">
                            <?php else: ?>
                              <span class="text-muted">Belum ada icon</span>
                            <?php endif; ?>
                          </td>
                          <td><?= $row->jenis_layanan; ?></td>
                          <td>
                            <a href="<?= $row->link; ?>" target="_blank">
                              <?= $row->link; ?>
                            </a>
                          </td>
                          <td>
                            <button class="btn btn-sm btn-warning"
                              data-toggle="modal"
                              data-target="#editModal<?= $row->id; ?>">
                              Edit
                            </button>
                            <a href="<?= base_url('admin/layanan/delete/' . $row->id); ?>"
                              class="btn btn-sm btn-danger btn-delete">Hapus</a>
                          </td>
                        </tr>
                        <div class="modal fade" id="editModal<?= $row->id; ?>" tabindex="-1" role="dialog">
                          <div class="modal-dialog" role="document">
                            <div class="modal-content">
                              <form action="<?= base_url('admin/layanan/update/' . $row->id); ?>"
                                method="post" enctype="multipart/form-data">
                                <div class="modal-header">
                                  <h5 class="modal-title">Edit Layanan</h5>
                                  <button type="button" class="close" data-dismiss="modal">&times;</button>
                                </div>
                                <div class="modal-body">
                                  <div class="form-group">
                                    <label>Jenis Layanan</label>
                                    <input type="text" name="jenis_layanan" class="form-control"
                                      value="<?= $row->jenis_layanan; ?>" required>
                                  </div>
                                  <div class="form-group">
                                    <label>Link</label>
                                    <input type="text" name="link" class="form-control"
                                      value="<?= $row->link; ?>" required>
                                  </div>
                                  <div class="form-group">
                                    <label>Icon Saat Ini</label><br>
                                    <?php if ($row->icon): ?>
                                      <img src="<?= base_url('uploads/' . $row->icon); ?>" width="80">
                                    <?php endif; ?>
                                  </div>
                                  <div class="form-group">
                                    <label>Ganti Icon</label>
                                    <input type="file" name="icon" class="form-control" accept="image/*">
                                  </div>
                                </div>
                                <div class="modal-footer">
                                  <button type="submit" class="btn btn-primary">Update</button>
                                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                </div>
                              </form>
                            </div>
                          </div>
                        </div>
                      <?php endforeach; ?>
                    <?php else: ?>
                      <tr>
                        <td colspan="5" class="text-center">
                          <i>Belum ada data layanan</i>
                        </td>
                      </tr>
                    <?php endif; ?>
                  </tbody>
                </table>
              </div>
            </div>

          </div>
          <!-- /.box -->
        </div>
      </section>

      <!-- Main content -->
      <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->
    <footer class="main-footer">
      <div class="pull-right hidden-xs">
        <b>Version</b> 1.0
      </div>
      <strong>Copyright &copy; 2024 <a href="https://www.instagram.com/masudjr_11?igsh=c2I3M2FzZDh3eDB6"
          target="_blank">Mas'ud Wahab</a>.</strong> All rights reserved.
    </footer>


    <div class="control-sidebar-bg"></div>
  </div>
  <!-- ./wrapper -->
  <!-- ./MODAL CREATE -->
  <div class="modal fade" id="createModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <form action="<?= base_url('admin/layanan/store'); ?>" method="post" enctype="multipart/form-data">
          <div class="modal-header">
            <h5 class="modal-title">Tambah Layanan</h5>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
          </div>
          <div class="modal-body">
            <div class="form-group">
              <label>Jenis Layanan</label>
              <input type="text" name="jenis_layanan" class="form-control" required>
            </div>
            <div class="form-group">
              <label>Link</label>
              <input type="text" name="link" class="form-control" required>
            </div>
            <div class="form-group">
              <label>Icon</label>
              <input type="file" name="icon" class="form-control" accept="image/*">
            </div>
          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-success">Simpan</button>
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- ./MODAL EDIT -->


  <style>
    /* Wrapper: hanya muncul kalau ada gambar */
    .logoheader-preview-wrapper {
      margin-top: 15px;
      border: 1px solid #ddd;
      padding: 5px;
      background: #f9f9f9;
      text-align: center;
    }

    /* Gambar responsif, tinggi menyesuaikan */
    .logoheader-preview {
      width: 100%;
      max-width: 100px;
      /* bisa kamu ubah sesuai layout */
      height: auto;
      /* biar ikut tinggi asli gambar */
      object-fit: contain;
      /* gambar penuh, tidak terpotong */
    }

    .hero-preview-wrapper {
      margin-top: 15px;
      border: 1px solid #ddd;
      padding: 5px;
      background: #f9f9f9;
      text-align: center;
    }

    /* Gambar responsif, tinggi menyesuaikan */
    .hero-preview {
      width: 100%;
      max-width: 1000px;
      /* bisa kamu ubah sesuai layout */
      height: auto;
      /* biar ikut tinggi asli gambar */
      object-fit: contain;
      /* gambar penuh, tidak terpotong */
    }

    .kajari-preview-wrapper {
      margin-top: 15px;
      border: 1px solid #ddd;
      padding: 5px;
      background: #f9f9f9;
      text-align: center;
    }

    /* Gambar responsif, tinggi menyesuaikan */
    .kajari-preview {
      width: 100%;
      max-width: 1000px;
      /* bisa kamu ubah sesuai layout */
      height: auto;
      /* biar ikut tinggi asli gambar */
      object-fit: contain;
      /* gambar penuh, tidak terpotong */
    }

    .logo-preview-wrapper {
      margin-top: 15px;
      border: 1px solid #ddd;
      padding: 5px;
      background: #f9f9f9;
      text-align: center;
    }

    /* Gambar responsif, tinggi menyesuaikan */
    .logo-preview {
      width: 100%;
      max-width: 100px;
      /* bisa kamu ubah sesuai layout */
      height: auto;
      /* biar ikut tinggi asli gambar */
      object-fit: contain;
      /* gambar penuh, tidak terpotong */
    }

    .gambar1-preview-wrapper {
      margin-top: 15px;
      border: 1px solid #ddd;
      padding: 5px;
      background: #f9f9f9;
      text-align: center;
    }

    /* Gambar responsif, tinggi menyesuaikan */
    .gambar1-preview {
      width: 100%;
      max-width: 500px;
      /* bisa kamu ubah sesuai layout */
      height: auto;
      /* biar ikut tinggi asli gambar */
      object-fit: contain;
      /* gambar penuh, tidak terpotong */
    }

    .gambar2-preview-wrapper {
      margin-top: 15px;
      border: 1px solid #ddd;
      padding: 5px;
      background: #f9f9f9;
      text-align: center;
    }

    /* Gambar responsif, tinggi menyesuaikan */
    .gambar2-preview {
      width: 100%;
      max-width: 500px;
      /* bisa kamu ubah sesuai layout */
      height: auto;
      /* biar ikut tinggi asli gambar */
      object-fit: contain;
      /* gambar penuh, tidak terpotong */
    }
  </style>

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="<?php echo base_url() . 'assets/ckeditor/ckeditor.js' ?>"></script>
  <script>
    $(function() {
      // Replace the <textarea id="editor1"> with a CKEditor
      // instance, using default configuration.

      CKEDITOR.replace('ckeditor');


    });
  </script>
  <script>
    $("#logoheaderInput").change(function() {
      if (this.files && this.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
          $('#logoheaderPreview').attr('src', e.target.result);
          $('#logoheaderPreviewWrapper').show(); // tampilkan kotak kalau ada gambar
        }
        reader.readAsDataURL(this.files[0]);
      } else {
        $('#logoheaderPreviewWrapper').hide(); // sembunyikan kalau kosong
      }
    });

    $("#heroInput").change(function() {
      if (this.files && this.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
          $('#heroPreview').attr('src', e.target.result);
          $('#heroPreviewWrapper').show(); // tampilkan kotak kalau ada gambar
        }
        reader.readAsDataURL(this.files[0]);
      } else {
        $('#heroPreviewWrapper').hide(); // sembunyikan kalau kosong
      }
    });

    $("#kajariInput").change(function() {
      if (this.files && this.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
          $('#kajariPreview').attr('src', e.target.result);
          $('#kajariPreviewWrapper').show(); // tampilkan kotak kalau ada gambar
        }
        reader.readAsDataURL(this.files[0]);
      } else {
        $('#kajariPreviewWrapper').hide(); // sembunyikan kalau kosong
      }
    });
    $("#logoInput").change(function() {
      if (this.files && this.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
          $('#logoPreview').attr('src', e.target.result);
          $('#logoPreviewWrapper').show(); // tampilkan kotak kalau ada gambar
        }
        reader.readAsDataURL(this.files[0]);
      } else {
        $('#logoPreviewWrapper').hide(); // sembunyikan kalau kosong
      }
    });

    $("#gambar1Input").change(function() {
      if (this.files && this.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
          $('#gambar1Preview').attr('src', e.target.result);
          $('#gambar1PreviewWrapper').show(); // tampilkan kotak kalau ada gambar
        }
        reader.readAsDataURL(this.files[0]);
      } else {
        $('#gambar1PreviewWrapper').hide(); // sembunyikan kalau kosong
      }
    });
    $("#gambar2Input").change(function() {
      if (this.files && this.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
          $('#gambar2Preview').attr('src', e.target.result);
          $('#gambar2PreviewWrapper').show(); // tampilkan kotak kalau ada gambar
        }
        reader.readAsDataURL(this.files[0]);
      } else {
        $('#gambar2PreviewWrapper').hide(); // sembunyikan kalau kosong
      }
    });

    document.addEventListener("DOMContentLoaded", function() {
      document.querySelectorAll('.btn-delete').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
          e.preventDefault();
          let url = this.getAttribute('href');

          Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Data yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus',
            cancelButtonText: 'Batal'
          }).then((result) => {
            if (result.isConfirmed) {
              window.location.href = url;
            }
          });
        });
      });
    });
  </script>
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

  <?php if ($this->session->flashdata('msg') == 'success'): ?>
    <script type="text/javascript">
      $.toast({
        heading: 'Success',
        text: "Pegawai Berhasil disimpan ke database.",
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
        text: "Pegawai berhasil di update",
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
        text: "Pegawai Berhasil dihapus.",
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