<?php
$id_nilai = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$qHeader = mysqli_query($koneksi, "
    SELECT n.Id_nilai, n.Semester, n.Thn_ajaran, d.Kelas, g.nm_guru, m.nm_mapel
    FROM nilai_2511510012 n
    JOIN detailjadwal d ON n.Id_jadwal = d.kd_detail
    JOIN jadwal j ON d.kd_jadwal = j.kd_jadwal
    JOIN guru g ON j.kd_guru = g.kd_guru
    JOIN mapel m ON d.kd_mapel = m.kd_mapel
    WHERE n.Id_nilai = '$id_nilai'
");
$header = mysqli_fetch_assoc($qHeader);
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

        <?php if (!$header) { ?>
          <div class="alert alert-warning">Data nilai tidak ditemukan.</div>
        <?php } else { ?>

        <a href="index.php?page=nilai" class="btn btn-secondary btn-sm mb-3">Kembali</a>

        <p><strong>Nama Kelas</strong> : <?= $header['Kelas'] ?></p>
        <p><strong>Nama Guru</strong> : <?= $header['nm_guru'] ?></p>
        <p><strong>Nama Mapel</strong> : <?= $header['nm_mapel'] ?></p>
        <p><strong>Semester</strong> : <?= $header['Semester'] ?></p>
        <p><strong>Tahun Ajaran</strong> : <?= $header['Thn_ajaran'] ?></p>

        <h5 class="mt-4">Nilai Siswa</h5>
        <table class="table table-bordered table-hover">
          <thead>
            <tr>
              <th>No</th>
              <th>NIS</th>
              <th>Nama Siswa</th>
              <th>Tugas</th>
              <th>UTS</th>
              <th>UAS</th>
              <th>Nilai Akhir</th>
              <th>Grade</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $qDetail = mysqli_query($koneksi, "
                SELECT dn.*, s.nm_siswa
                FROM detail_nilai_2511510012 dn
                JOIN siswa s ON dn.Nis = s.kd_siswa
                WHERE dn.Id_nilai = '$id_nilai'
                ORDER BY s.nm_siswa
            ");
            $no = 1;
            if (mysqli_num_rows($qDetail) == 0) {
              echo "<tr><td colspan='8' class='text-center'>Belum ada nilai siswa</td></tr>";
            }
            while ($d = mysqli_fetch_assoc($qDetail)) {
              echo "<tr>
                <td>{$no}</td>
                <td>{$d['Nis']}</td>
                <td>{$d['nm_siswa']}</td>
                <td>{$d['Tugas']}</td>
                <td>{$d['Uts']}</td>
                <td>{$d['Uas']}</td>
                <td>{$d['Nilai_akhir']}</td>
                <td>{$d['Grade']}</td>
              </tr>";
              $no++;
            }
            ?>
          </tbody>
        </table>

        <?php } ?>

      </div>
    </div>
  </div>
</div>
