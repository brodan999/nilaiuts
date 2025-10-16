<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Edit Nilai Mahasiswa</title>
  <link href="<?= base_url('assets/vendor/fontawesome-free/css/all.min.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/css/sb-admin-2.min.css') ?>" rel="stylesheet">
</head>
<body id="page-top">
<div class="container-fluid mt-4">

  <h1 class="h3 mb-4 text-gray-800">Edit Nilai Mahasiswa</h1>

  <?php if (!isset($nilai)): ?>
    <div class="alert alert-danger">Data tidak ditemukan.</div>
  <?php else: ?>

  <div class="card shadow mb-4">
    <div class="card-body">
      <form method="post" action="<?= site_url('nilai/update/' . $nilai->id_nilai) ?>">

        <div class="form-group">
          <label>ID Nilai</label>
          <input type="text" name="id_nilai" class="form-control" value="<?= $nilai->id_nilai ?>">
        </div>

        <div class="form-group">
          <label>NIM Mahasiswa</label>
          <select name="id_mhs" class="form-control" required>
            <?php foreach ($mahasiswa as $m): ?>
              <option value="<?= $m->nim ?>" <?= $m->nim == $nilai->id_mhs ? 'selected' : '' ?>>
                <?= $m->nim ?> - <?= $m->nama ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group">
          <label>ID Mata Kuliah</label>
          <select name="id_matkul" class="form-control" required>
            <?php foreach ($matkul as $mk): ?>
              <option value="<?= $mk->id_matkul ?>" <?= $mk->id_matkul == $nilai->id_matkul ? 'selected' : '' ?>>
                <?= $mk->id_matkul ?> - <?= $mk->nama_matkul ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group">
          <label>Nama Dosen</label>
          <select name="id_dosen" class="form-control" required>
            <?php foreach ($dosen as $d): ?>
              <option value="<?= $d->id_dosen ?>" <?= $d->id_dosen == $nilai->id_dosen ? 'selected' : '' ?>>
                <?= $d->id_dosen ?> - <?= $d->nama_dosen ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group">
          <label>Kelas</label>
          <select name="id_kelas" class="form-control" required>
            <?php foreach ($kelas as $k): ?>
              <option value="<?= $k->id_kelas ?>" <?= $k->id_kelas == $nilai->id_kelas ? 'selected' : '' ?>>
                <?= $k->id_kelas ?> - <?= $k->nama_kelas ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group">
          <label>Semester</label>
          <input type="text" name="semester" class="form-control" value="<?= $nilai->semester ?>" required>
        </div>

        <div class="form-group">
          <label>Nilai</label>
          <input type="text" name="nilai" class="form-control" value="<?= $nilai->nilai ?>" required>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="<?= site_url('nilai') ?>" class="btn btn-secondary">Kembali</a>

      </form>
    </div>
  </div>
  <?php endif; ?>
</div>

<script src="<?= base_url('assets/vendor/jquery/jquery.min.js') ?>"></script>
<script src="<?= base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/js/sb-admin-2.min.js') ?>"></script>
</body>
</html>