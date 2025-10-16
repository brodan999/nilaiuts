<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <title>Input Nilai Mahasiswa</title>
  <link href="<?= base_url('assets/vendor/fontawesome-free/css/all.min.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/css/sb-admin-2.min.css') ?>" rel="stylesheet">
  <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css" rel="stylesheet">
</head>

<body id="page-top">
  <!-- Page Wrapper -->
  <div id="wrapper">

    <!-- Sidebar -->
    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
      <a class="sidebar-brand d-flex align-items-center justify-content-center" href="#">
        <div class="sidebar-brand-icon">
          <img src="<?= base_url('assets/img/abcr.png') ?>" alt="Abc Logo" style="height: 45px;">
        </div>
        <div class="sidebar-brand-text ml-0">UNIVERSITAS ABC</div>
      </a>
      <hr class="sidebar-divider my-0">
      <li class="nav-item active">
        <a class="nav-link" href="<?= site_url('nilai') ?>">
          <i class="fas fa-fw fa-table"></i>
          <span>Data Nilai</span>
        </a>
      </li>
      <hr class="sidebar-divider d-none d-md-block">
    </ul>
    <!-- End of Sidebar -->

    <!-- Content Wrapper -->
    <div id="content-wrapper" class="d-flex flex-column">
      <!-- Main Content -->
      <div id="content">
        <!-- Topbar -->
        <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
          <h5 class="text-primary font-weight-bold">Sistem Input Nilai Mahasiswa</h5>
          <div class="ml-auto"></div>
          <ul class="navbar-nav">
            <li class="nav-item dropdown no-arrow">
              <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown">
                <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                  <?= $this->session->userdata('nama_lengkap') ?: 'User'; ?>
                </span>
                <img class="img-profile rounded-circle" src="<?= base_url('assets/img/Profile.png') ?>" width="32">
              </a>
              <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                <a class="dropdown-item" href="#"><i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i> Profile</a>
                <a class="dropdown-item" href="#"><i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i> Settings</a>
                <a class="dropdown-item" href="#"><i class="fas fa-list fa-sm fa-fw mr-2 text-gray-400"></i> Activity Log</a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="<?= site_url('auth/logout') ?>">
                  <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i> Logout
                </a>
              </div>
            </li>
          </ul>
        </nav>

        <!-- Begin Page Content -->
        <div class="container-fluid">

          <!-- Alert Flashdata -->
          <?php if ($this->session->flashdata('success')) : ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
              <strong><i class="fas fa-check-circle"></i> Sukses!</strong>
              <?= $this->session->flashdata('success'); ?>
              <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
          <?php endif; ?>

          <h1 class="h3 mb-4 text-gray-800">Data Nilai Mahasiswa</h1>

          <!-- FORM -->
          <div class="card shadow mb-4">
            <div class="card-header">
              <h6 class="m-0 font-weight-bold text-primary">Input Nilai UTS</h6>
            </div>
            <div class="card-body">
              <form method="post" action="<?= site_url('nilai/insert') ?>">
                <div class="form-group">
                  <label>ID Nilai</label>
                  <input type="text" name="id_nilai" class="form-control" required>
                </div>
                <div class="form-group">
                  <label>NIM Mahasiswa</label>
                  <select name="id_mhs" class="form-control" required>
                    <?php foreach ($mahasiswa as $m) : ?>
                      <option value="<?= $m->nim ?>"><?= $m->nim ?> - <?= $m->nama ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="form-group">
                  <label>ID Mata Kuliah</label>
                  <select name="id_matkul" class="form-control" required>
                    <?php foreach ($matkul as $mk) : ?>
                      <option value="<?= $mk->id_matkul ?>"><?= $mk->id_matkul ?> - <?= $mk->nama_matkul ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="form-group">
                  <label>Nama Dosen</label>
                  <select name="id_dosen" class="form-control" required>
                    <?php foreach ($dosen as $d) : ?>
                      <option value="<?= $d->id_dosen ?>"><?= $d->id_dosen ?> - <?= $d->nama_dosen ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="form-group">
                  <label>Kelas</label>
                  <select name="id_kelas" class="form-control" required>
                    <?php foreach ($kelas as $k) : ?>
                      <option value="<?= $k->id_kelas ?>"><?= $k->id_kelas ?> - <?= $k->nama_kelas ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="form-group">
                  <label>Semester</label>
                  <input type="text" name="semester" class="form-control" required>
                </div>
                <div class="form-group">
                  <label>Nilai</label>
                  <input type="text" name="nilai" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>
              </form>
            </div>
          </div>

          <!-- FILTER -->
          <div class="mb-3">
            <a href="<?= site_url('nilai/filter/semua') ?>" class="btn btn-secondary btn-sm">Semua</a>
            <a href="<?= site_url('nilai/filter/lebih') ?>" class="btn btn-success btn-sm">Nilai > 75</a>
            <a href="<?= site_url('nilai/filter/kurang') ?>" class="btn btn-danger btn-sm">Nilai ≤ 75</a>
          </div>

          <!-- TABEL -->
          <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
              <h6 class="m-0 font-weight-bold text-primary">Daftar Nilai Mahasiswa</h6>
              <div class="text-muted small text-end">
                <span class="me-3"><i class="fas fa-users"></i> <strong>Total Mahasiswa:</strong> <?= $count_semua ?></span>
                <span class="me-3"><i class="fas fa-arrow-up text-success"></i> <strong>> 75 : </strong> <?= $count_lebih ?></span>
                <span><i class="fas fa-arrow-down text-danger"></i> <strong>≤ 75 : </strong> <?= $count_kurang ?></span>
              </div>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table id="nilaiTable" class="table table-bordered table-striped" width="100%" cellspacing="0">
                  <thead class="thead-light">
                    <tr>
                      <th>NIM</th>
                      <th>Nama</th>
                      <th>Mata Kuliah</th>
                      <th>Nilai</th>
                      <th>Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php if (count($nilai) > 0) : ?>
                      <?php foreach ($nilai as $n) : ?>
                        <tr>
                          <td><?= $n->nim ?></td>
                          <td><?= $n->nama ?></td>
                          <td><?= $n->nama_matkul ?></td>
                          <td class="text-center"><?= $n->nilai ?></td>
                          <td class="text-center">
                            <a href="<?= site_url('nilai/edit/' . $n->id_nilai) ?>" class="btn btn-warning btn-sm">
                              <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="<?= site_url('nilai/delete/' . $n->id_nilai) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin hapus?')">
                              <i class="fas fa-trash-alt"></i> Hapus
                            </a>
                          </td>
                        </tr>
                      <?php endforeach; ?>
                    <?php else : ?>
                      <tr>
                        <td colspan="5" class="text-center text-muted">Belum ada data nilai yang tersedia.</td>
                      </tr>
                    <?php endif; ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
        <!-- End of Container Fluid -->
      </div>
      <!-- End of Main Content -->
    </div>
    <!-- End of Content Wrapper -->
  </div>
  <!-- End of Page Wrapper -->

  <!-- Scripts -->
  <script src="<?= base_url('assets/vendor/jquery/jquery.min.js') ?>"></script>
  <script src="<?= base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
  <script src="<?= base_url('assets/js/sb-admin-2.min.js') ?>"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

  <script>
    $('#nilaiTable').DataTable({
      responsive: true,
      pageLength: 10,
      lengthMenu: [[5, 10, 25, -1], [5, 10, 25, "All"]],
      columnDefs: [
        { orderable: false, targets: [4] }
      ]
    });
  </script>
</body>

</html>
