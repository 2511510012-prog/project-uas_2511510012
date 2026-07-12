<?php
// Halaman ini di-include dari index.php, jadi $koneksi sudah tersedia.

if (isset($_GET['hapus'])) {
    $id_nilai = (int) $_GET['hapus'];

    // Hapus detail nilai dulu (child), baru nilai (parent)
    mysqli_query($koneksi, "DELETE FROM detail_nilai_2511510012 WHERE Id_nilai = '$id_nilai'");
    $hapus = mysqli_query($koneksi, "DELETE FROM nilai_2511510012 WHERE Id_nilai = '$id_nilai'");

    if ($hapus) {
        echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>
        <strong>Berhasil!</strong> Data nilai telah dihapus.
        <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
        <span aria-hidden='true'>&times;</span>
        </button>
        </div>";
    } else {
        echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
        <strong>Gagal!</strong> Tidak dapat menghapus data.
        <button type='button' class='close' data-dismiss='alert' aria-label='Close'>
        <span aria-hidden='true'>&times;</span>
        </button>
        </div>";
    }
}
?>

<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0 text-dark">Data Nilai</h1>
      </div>
    </div>
  </div>
</div>
<div class="content">
  <div class="container-fluid">
    <div class="card">
      <div class="card-body">
        <a href="index.php?page=tambah_nilai" class="btn btn-primary btn-sm">
          <i class="fas fa-plus"></i> Tambah Nilai
        </a>

        <table class="table table-bordered table-hover mt-3">
          <thead>
            <tr>
              <th>No</th>
              <th>Nama Kelas</th>
              <th>Nama Guru</th>
              <th>Nama Mapel</th>
              <th>Semester</th>
              <th>Tahun Ajaran</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $query = mysqli_query($koneksi, "
                SELECT n.Id_nilai, d.Kelas, g.nm_guru, m.nm_mapel, n.Semester, n.Thn_ajaran
                FROM nilai_2511510012 n
                JOIN detailjadwal d ON n.Id_jadwal = d.kd_detail
                JOIN jadwal j ON d.kd_jadwal = j.kd_jadwal
                JOIN guru g ON j.kd_guru = g.kd_guru
                JOIN mapel m ON d.kd_mapel = m.kd_mapel
                ORDER BY n.Id_nilai DESC
            ");
            $no = 1;
            if (mysqli_num_rows($query) == 0) {
              echo "<tr><td colspan='7' class='text-center'>Belum ada data nilai</td></tr>";
            }
            while ($row = mysqli_fetch_assoc($query)) {
              echo "<tr>
              <td>{$no}</td>
              <td>{$row['Kelas']}</td>
              <td>{$row['nm_guru']}</td>
              <td>{$row['nm_mapel']}</td>
              <td>{$row['Semester']}</td>
              <td>{$row['Thn_ajaran']}</td>
              <td>
              <a href='index.php?page=detail_nilai&id={$row['Id_nilai']}' class='btn btn-info btn-sm'>Detail Nilai</a>
              <a href='index.php?page=nilai&hapus={$row['Id_nilai']}'
                 onclick=\"return confirm('Yakin ingin menghapus data ini beserta seluruh nilai siswanya?')\"
                 class='btn btn-danger btn-sm'>Hapus</a>
              </td>
              </tr>";
              $no++;
            }
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
